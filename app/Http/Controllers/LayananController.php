<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        return view('layouts.layanan.index', [
            'layanans' => Layanan::orderBy('nama_layanan')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255', 'unique:layanan,nama_layanan'],
            'harga_per_kg' => ['required', 'integer', 'min:1'],
            'estimasi' => ['required', 'string', 'max:100'],
        ]);

        Layanan::create($validated);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Layanan $layanan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255', 'unique:layanan,nama_layanan,'.$layanan->id],
            'harga_per_kg' => ['required', 'integer', 'min:1'],
            'estimasi' => ['required', 'string', 'max:100'],
        ]);

        $layanan->update($validated);

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        if ($layanan->transaksi()->exists()) {
            return redirect()->route('layanan.index')->with('error', 'Layanan yang sudah dipakai pada transaksi tidak dapat dihapus.');
        }

        $layanan->delete();

        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
