<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminQuoteController extends Controller
{
    public function index(): View
    {
        $quotes = Quote::latest()->get();

        return view('admin.quotes.index', compact('quotes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:120'],
        ], [
            'text.required' => 'Teks motivasi wajib diisi.',
        ]);

        Quote::create([
            'text' => $validated['text'],
            'author' => $validated['author'] ?: 'My Daily',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Motivasi harian berhasil ditambahkan.');
    }

    public function update(Request $request, Quote $quote): RedirectResponse
    {
        $validated = $request->validate([
            'text' => ['required', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:120'],
        ], [
            'text.required' => 'Teks motivasi wajib diisi.',
        ]);

        $quote->update([
            'text' => $validated['text'],
            'author' => $validated['author'] ?: 'My Daily',
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Motivasi harian berhasil diperbarui.');
    }

    public function toggle(Quote $quote): RedirectResponse
    {
        $quote->update(['is_active' => ! $quote->is_active]);

        return back()->with('success', 'Status motivasi berhasil diperbarui.');
    }

    public function destroy(Quote $quote): RedirectResponse
    {
        $quote->delete();

        return back()->with('success', 'Motivasi harian berhasil dihapus.');
    }
}
