<?php

namespace Database\Seeders;

use App\Models\Quote;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mydaily.sch.id'],
            [
                'name' => 'Admin My Daily',
                'phone' => '080000000000',
                'school_level' => 'SMK',
                'school_name' => 'Pengelola My Daily',
                'role' => 'admin',
                'is_active' => true,
                'password' => 'AdminMyDaily2027!',
                'theme_preference' => 'light',
            ]
        );

        if (Quote::count() === 0) {
            $defaults = [
                'Langkah kecil setiap hari akan membawa hasil besar saat waktunya tiba.',
                'Belajar bukan tentang seberapa cepat kamu selesai, tetapi seberapa konsisten kamu berjalan.',
                'Disiplin hari ini adalah hadiah terbaik untuk dirimu di masa depan.',
                'Jangan menunggu motivasi datang — mulai dulu 5 menit, fokus akan mengikuti.',
                'Setiap soal sulit yang kamu taklukkan hari ini membuatmu selangkah lebih siap besok.',
                'Rencana yang rapi membuat pikiran lebih tenang dan waktu belajar lebih efektif.',
                'Istirahat yang cukup juga bagian penting dari belajar yang cerdas.',
            ];

            foreach ($defaults as $text) {
                Quote::create([
                    'text' => $text,
                    'author' => 'My Daily',
                    'is_active' => true,
                ]);
            }
        }
    }
}
