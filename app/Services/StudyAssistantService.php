<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class StudyAssistantService
{
    public function isGeminiConfigured(): bool
    {
        return filled(config('services.gemini.key'));
    }

    /**
     * @param  Collection<int, \App\Models\AiMessage>  $history
     * @param  array{mime_type: string, data: string}|null  $imageData
     * @return array{reply: string, source: string}
     */
    public function generateReply(User $user, string $prompt, string $mode, Collection $history, ?array $imageData = null): array
    {
        if ($this->isGeminiConfigured()) {
            $geminiResult = $this->callGemini($user, $prompt, $mode, $history, $imageData);
            if ($geminiResult['ok']) {
                return [
                    'reply' => $geminiResult['text'],
                    'source' => 'gemini',
                ];
            }

            return [
                'reply' => "### Gagal Menghubungi Gemini AI\n\n"
                    . "Koneksi ke model Gemini belum berhasil.\n\n"
                    . "- **Penyebab:** {$geminiResult['error']}\n"
                    . "- **Saran:** Pastikan `GEMINI_API_KEY` dan `GEMINI_MODEL` di file `.env` sudah benar, lalu coba kirim ulang pertanyaanmu.",
                'source' => 'error',
            ];
        }

        if ($imageData !== null) {
            return [
                'reply' => "### Analisis Foto Soal Membutuhkan Gemini AI\n\n"
                    . "Gambar soalmu sudah diterima, tapi untuk membaca teks/rumus di dalam foto secara otomatis, isi `GEMINI_API_KEY` di file `.env` terlebih dahulu.",
                'source' => 'local',
            ];
        }

        return [
            'reply' => $this->localStudyResponse($user, $prompt, $mode),
            'source' => 'local',
        ];
    }

    /**
     * @param  Collection<int, \App\Models\AiMessage>  $history
     * @param  array{mime_type: string, data: string}|null  $imageData
     * @return array{ok: bool, text?: string, error?: string}
     */
    protected function callGemini(User $user, string $prompt, string $mode, Collection $history, ?array $imageData = null): array
    {
        $apiKey = (string) config('services.gemini.key');
        $model = (string) config('services.gemini.model', 'gemini-3.5-flash-lite');

        $modeInstruction = match ($mode) {
            'explain' => 'Fokus menjelaskan konsep dengan bahasa sederhana, analogi sehari-hari, dan langkah demi langkah untuk siswa ' . $user->school_level . '.',
            'summary' => 'Fokus membuat rangkuman terstruktur dalam poin-poin inti, istilah penting, dan kesimpulan singkat.',
            'quiz' => 'Fokus membuat 3-5 soal latihan pilihan ganda/esai singkat lengkap dengan kunci jawaban dan pembahasan ringkas di bagian akhir.',
            default => 'Bantu siswa belajar dengan jelas, ramah, terstruktur, dan mudah dipahami.',
        };

        $imageInstruction = $imageData !== null
            ? 'Jika ada gambar soal atau catatan yang dilampirkan, baca teks, angka, dan rumusnya dengan sangat teliti, jelaskan langkah penyelesaiannya satu per satu, lalu tulis jawaban akhirnya dengan jelas. '
            : '';

        $systemText = "Kamu adalah AI Study Assistant di aplikasi My Daily untuk siswa {$user->school_level} ({$user->school_name}) bernama {$user->first_name}. "
            . 'Selalu jawab dalam Bahasa Indonesia yang rapi, ramah, suportif, dan mudah dipelajari. '
            . 'Aturan penulisan agar sangat rapi dibaca: '
            . 'gunakan judul bagian singkat dengan ###, pisahkan antar paragraf dengan baris kosong, '
            . 'gunakan bullet list (-) atau penomoran (1., 2., 3.) untuk langkah/poin penting, '
            . 'tebalkan istilah kunci (**tebal**), gunakan backtick untuk rumus singkat/kode (`a² + b² = c²`), '
            . 'dan gunakan blok kode (```) jika menampilkan kode pemrograman. Hindari paragraf panjang yang menumpuk. '
            . $imageInstruction
            . $modeInstruction;

        $contents = [];
        foreach ($history->take(-10) as $message) {
            $historyText = $message->image_path
                ? "[Siswa melampirkan gambar sebelumnya]\n" . $message->content
                : $message->content;

            $contents[] = [
                'role' => $message->role === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $historyText]],
            ];
        }

        $userParts = [];
        if ($imageData !== null) {
            $userParts[] = [
                'inline_data' => [
                    'mime_type' => $imageData['mime_type'],
                    'data' => $imageData['data'],
                ],
            ];
        }
        $userParts[] = ['text' => $prompt];

        $contents[] = [
            'role' => 'user',
            'parts' => $userParts,
        ];

        try {
            $response = Http::timeout(40)
                ->withHeaders([
                    'x-goog-api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
                    [
                        'system_instruction' => [
                            'parts' => [['text' => $systemText]],
                        ],
                        'contents' => $contents,
                        'generationConfig' => [
                            'temperature' => 0.7,
                            'maxOutputTokens' => 2500,
                        ],
                    ]
                );

            if (! $response->successful()) {
                $errMessage = (string) (data_get($response->json(), 'error.message') ?: ('HTTP ' . $response->status()));
                Log::warning('Gemini API returned non-success status', [
                    'status' => $response->status(),
                    'body' => Str::limit($response->body(), 500),
                ]);

                return [
                    'ok' => false,
                    'error' => Str::limit($errMessage, 240),
                ];
            }

            $parts = data_get($response->json(), 'candidates.0.content.parts', []);
            $text = collect($parts)
                ->pluck('text')
                ->filter()
                ->implode("\n");

            if (filled($text)) {
                return [
                    'ok' => true,
                    'text' => trim($text),
                ];
            }

            return [
                'ok' => false,
                'error' => 'Gemini mengembalikan respons kosong.',
            ];
        } catch (\Throwable $e) {
            Log::warning('Gemini API call failed: ' . $e->getMessage());

            return [
                'ok' => false,
                'error' => 'Tidak dapat terhubung ke server Google Gemini (periksa koneksi internet).',
            ];
        }
    }

    protected function localStudyResponse(User $user, string $prompt, string $mode): string
    {
        $lower = Str::lower(trim($prompt));
        $topic = $this->extractTopic($prompt);

        if ($mode === 'summary' || Str::contains($lower, ['rangkum', 'ringkas', 'kesimpulan', 'poin penting'])) {
            return $this->buildSummaryReply($prompt, $topic);
        }

        if ($mode === 'quiz' || Str::contains($lower, ['latihan', 'soal', 'kuis', 'quiz', 'ujian', 'try out'])) {
            return $this->buildQuizReply($topic, $lower, $user->school_level);
        }

        if (Str::contains($lower, ['jadwal', 'atur waktu', 'tips belajar', 'fokus', 'malas', 'prokrastinasi', 'cara belajar'])) {
            return "Halo {$user->first_name}! Ini strategi belajar praktis yang bisa langsung kamu coba hari ini:\n\n"
                . "1. **Aturan 25-5 (Fokus Pendek):** Belajar fokus 25 menit tanpa cek HP, lalu istirahat 5 menit.\n"
                . "2. **Prioritaskan 1 Tugas Utama:** Pilih satu tugas paling penting atau deadline terdekat dari menu **Task & Planner**.\n"
                . "3. **Teknik Feynman:** Coba jelaskan ulang materi yang baru dibaca dengan bahasa kamu sendiri seolah mengajar teman.\n"
                . "4. **Catat Poin Kunci:** Simpan rangkuman singkatnya di **My Workspace** supaya gampang dibaca ulang sebelum ulangan.\n"
                . "5. **Review Malam 10 Menit:** Baca ulang catatan sebelum tidur agar daya ingat jauh lebih kuat.\n\n"
                . 'Kalau kamu mau, tulis mata pelajaran dan deadline ujianmu — saya bisa bantu susun rencana belajarnya!';
        }

        if (Str::contains($lower, ['fotosintesis'])) {
            return "**Penjelasan Konsep: Fotosintesis**\n\n"
                . "Fotosintesis adalah proses tumbuhan hijau membuat makanan (glukosa) sendiri dengan bantuan cahaya matahari.\n\n"
                . "**Bahan yang dibutuhkan:**\n"
                . "- Air (`H2O`) dari akar\n"
                . "- Karbon dioksida (`CO2`) dari udara melalui stomata\n"
                . "- Cahaya matahari & klorofil di daun\n\n"
                . "**Hasil utama:**\n"
                . "- Glukosa (`C6H12O6`) sebagai energi tumbuhan\n"
                . "- Oksigen (`O2`) yang dilepas ke udara\n\n"
                . "**Analogi mudah:** Bayangkan daun seperti dapur mini, cahaya matahari sebagai kompornya, air dan `CO2` sebagai bahan masaknya.\n\n"
                . 'Mau saya buatkan **3 soal latihan** tentang fotosintesis?';
        }

        if (Str::contains($lower, ['pythagoras', 'pitagoras'])) {
            return "**Penjelasan Konsep: Teorema Pythagoras**\n\n"
                . "Berlaku pada **segitiga siku-siku**: kuadrat sisi miring (`c`) sama dengan jumlah kuadrat kedua sisi siku-sikunya (`a` dan `b`).\n\n"
                . "**Rumus:** `a² + b² = c²`\n\n"
                . "**Contoh cepat:**\n"
                . "Jika `a = 6 cm` dan `b = 8 cm`, berapa sisi miring `c`?\n"
                . "- `c² = 6² + 8² = 36 + 64 = 100`\n"
                . "- `c = √100 = 10 cm`\n\n"
                . "**Tripel Pythagoras yang sering keluar di ujian:** `(3, 4, 5)`, `(5, 12, 13)`, `(6, 8, 10)`, `(8, 15, 17)`.\n\n"
                . 'Kirim angka soalmu kalau mau dibahas bareng langkah demi langkah!';
        }

        if (Str::contains($lower, ['newton', 'gaya', 'hukum gerak'])) {
            return "**Ringkasan Hukum Newton**\n\n"
                . "1. **Hukum I (Kelembaman):** Benda cenderung diam atau terus bergerak lurus beraturan jika resultan gaya = 0 (`ΣF = 0`). Contoh: penumpang terdorong ke depan saat bus direm mendadak.\n"
                . "2. **Hukum II (Percepatan):** Percepatan sebanding dengan gaya dan berbanding terbalik dengan massa (`F = m × a`).\n"
                . "3. **Hukum III (Aksi-Reaksi):** Setiap aksi menimbulkan reaksi yang sama besar dan berlawanan arah (`F aksi = -F reaksi`). Contoh: roket meluncur ke atas saat gas menyembur ke bawah.\n\n"
                . 'Ingin saya buat contoh soal hitungan `F = m × a`?';
        }

        if (Str::contains($lower, ['laravel', 'php', 'html', 'css', 'javascript', 'coding', 'pemrograman', 'basis data', 'sql', 'jaringan', 'tkj', 'rpl'])) {
            return "**Panduan Belajar Pemrograman / IT — {$topic}**\n\n"
                . "Untuk cepat paham materi kejuruan/IT, ikuti alur 4 langkah ini:\n"
                . "1. **Pahami Tujuan:** Ketahui dulu masalah apa yang diselesaikan oleh konsep **{$topic}**.\n"
                . "2. **Pelajari Struktur Dasar:** Fokus ke sintaks/konsep inti dulu, jangan langsung menghafal semuanya.\n"
                . "3. **Praktik Mini (15 menit):** Buat contoh kecil lalu ubah satu bagian untuk melihat pengaruhnya.\n"
                . "4. **Catat Error yang Sering Muncul:** Simpan solusi error tersebut di **My Workspace** agar jadi contekan pribadi.\n\n"
                . 'Tulis kode atau istilah spesifik yang bikin bingung, nanti kita bedah pelan-pelan!'
                . $this->geminiTip();
        }

        if (Str::contains($lower, ['bahasa inggris', 'tenses', 'grammar', 'present tense', 'past tense'])) {
            return "**Panduan Cepat Tenses Bahasa Inggris**\n\n"
                . "1. **Simple Present** (kebiasaan/fakta): `S + V1(s/es)` — *I study every evening.*\n"
                . "2. **Present Continuous** (sedang terjadi): `S + is/am/are + V-ing` — *She is reading a note.*\n"
                . "3. **Simple Past** (sudah lewat): `S + V2` — *We finished the project yesterday.*\n"
                . "4. **Simple Future** (akan datang): `S + will + V1` — *They will take the exam tomorrow.*\n\n"
                . "**Tips:** Perhatikan kata keterangan waktu (*every day, now, yesterday, tomorrow*) karena itu petunjuk paling cepat di soal ujian!";
        }

        return "**Bahas Materi: {$topic}**\n\n"
            . "Hai {$user->first_name}, ini cara mudah memahami **{$topic}** secara bertahap:\n\n"
            . "1. **Definisi Inti:** Tuliskan 1 kalimat sederhana yang menjelaskan *apa itu {$topic}*.\n"
            . "2. **Poin / Konsep Utama:** Pecah materi menjadi 3–5 bagian kecil supaya tidak terasa menumpuk.\n"
            . "3. **Contoh Nyata:** Cari 1 contoh penerapannya dalam kehidupan sehari-hari atau proyek sekolah.\n"
            . "4. **Uji Pemahaman:** Tutup catatanmu lalu coba jawab: *\"Apa fungsi utama {$topic} dan bagaimana cara kerjanya?\"*\n\n"
            . "Kamu bisa klik tombol **Buat Rangkuman** lalu tempel paragraf catatanmu, atau klik **Latihan Soal** untuk langsung berlatih."
            . $this->geminiTip();
    }

    protected function buildSummaryReply(string $prompt, string $topic): string
    {
        $clean = trim(preg_replace('/^(tolong\s+)?(rangkum|ringkas|buat rangkuman)\s*(materi|teks|catatan)?[:\-]?\s*/iu', '', $prompt) ?? $prompt);

        if (mb_strlen($clean) >= 90) {
            $sentences = preg_split('/(?<=[.!?])\s+/u', $clean) ?: [];
            $sentences = array_values(array_filter(array_map('trim', $sentences)));
            $picked = array_slice($sentences, 0, min(4, count($sentences)));

            $bullets = collect($picked)
                ->map(fn (string $line) => '- ' . Str::limit($line, 180))
                ->implode("\n");

            return "**Rangkuman Cepat**\n\n"
                . "**Poin-poin inti dari catatanmu:**\n"
                . ($bullets ?: '- ' . Str::limit($clean, 220))
                . "\n\n**Langkah belajar lanjutan:**\n"
                . "- Tandai 3 kata kunci paling penting dari poin di atas.\n"
                . "- Simpan hasil rangkuman ini ke menu **My Workspace** agar mudah di-review saat ujian."
                . $this->geminiTip();
        }

        return "**Template Rangkuman: {$topic}**\n\n"
            . "Supaya rangkumanmu rapi dan langsung siap dipelajari:\n"
            . "- **Pengertian:** Ringkas definisi {$topic} dalam 1–2 kalimat.\n"
            . "- **Konsep Penting:** Tulis 3–5 poin utama atau rumus penting.\n"
            . "- **Contoh Kasus:** Sertakan 1 contoh soal/penerapan.\n"
            . "- **Catatan Rawan Keliru:** Tulis bagian yang paling sering kamu lupa.\n\n"
            . "Tips: Tempel langsung teks materi panjangmu di chat ini (minimal 2–3 kalimat), nanti saya ambilkan poin-poin intinya!"
            . $this->geminiTip();
    }

    protected function buildQuizReply(string $topic, string $lower, string $level): string
    {
        if (Str::contains($lower, ['matematika', 'aljabar', 'persamaan', 'fungsi'])) {
            return "**Latihan Soal Matematika ({$level})**\n\n"
                . "1. Jika `2x + 6 = 18`, nilai `x` adalah...\n   A. 4   B. 5   C. 6   D. 7\n"
                . "2. Hasil dari `3² + 4 × 5` adalah...\n   A. 29   B. 35   C. 49   D. 65\n"
                . "3. Sebuah segitiga siku-siku memiliki alas `9 cm` dan tinggi `12 cm`. Berapa panjang sisi miringnya?\n\n"
                . "**Kunci & Pembahasan Singkat:**\n"
                . "- No. 1: **C (6)** → `2x = 12`, jadi `x = 6`.\n"
                . "- No. 2: **A (29)** → `9 + 20 = 29` (dahulukan pangkat & perkalian).\n"
                . "- No. 3: **15 cm** → `√(9² + 12²) = √(81 + 144) = √225 = 15`.";
        }

        if (Str::contains($lower, ['inggris', 'english', 'grammar', 'tenses'])) {
            return "**Latihan Soal Bahasa Inggris ({$level})**\n\n"
                . "1. She ___ to school by bus every morning.\n   A. go   B. goes   C. going   D. went\n"
                . "2. Yesterday, we ___ our group presentation.\n   A. finish   B. finishes   C. finished   D. will finish\n"
                . "3. Artinya kata *\"deadline\"* dalam kegiatan belajar adalah...\n\n"
                . "**Kunci & Pembahasan Singkat:**\n"
                . "- No. 1: **B (goes)** → subjek *she* + *every morning* (Simple Present).\n"
                . "- No. 2: **C (finished)** → penanda waktu *yesterday* (Simple Past).\n"
                . "- No. 3: **Batas waktu pengumpulan / penyelesaian tugas.**";
        }

        return "**Latihan Soal Mandiri: {$topic} ({$level})**\n\n"
            . "1. Jelaskan dengan bahasamu sendiri apa pengertian dari **{$topic}**!\n"
            . "2. Sebutkan minimal **2 ciri atau komponen utama** yang ada pada materi **{$topic}**.\n"
            . "3. Berikan **1 contoh penerapan nyata** materi **{$topic}** dalam kehidupan sehari-hari atau di sekolah.\n"
            . "4. Bagian mana dari **{$topic}** yang menurutmu paling menantang dan perlu diulang?\n\n"
            . "Kirim jawabanmu di sini supaya bisa kamu jadikan bahan review di **My Workspace**!"
            . $this->geminiTip();
    }

    protected function extractTopic(string $prompt): string
    {
        $clean = trim(preg_replace('/^(tolong\s+)?(jelaskan|jelasin|rangkum|ringkas|buat(kan)?\s+(rangkuman|latihan|soal)|apa\s+itu|bantu\s+pahami)\s*(tentang|mengenai|materi|konsep)?\s*/iu', '', $prompt) ?? $prompt);
        $clean = trim($clean, " \t\n\r\0\x0B?.!:");

        return $clean !== '' ? Str::limit($clean, 60) : 'Materi Belajar';
    }

    protected function geminiTip(): string
    {
        return "\n\n_Catatan: Saat ini berjalan di **Mode Cerdas Lokal**. Untuk jawaban AI penuh pada semua mata pelajaran, isi `GEMINI_API_KEY` di file `.env`._";
    }
}
