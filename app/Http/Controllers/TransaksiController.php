<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(): View
    {
        return view('layouts.transaksi.index', [
            'transaksis' => Transaksi::with('layanan')->latest('tanggal_transaksi')->latest('id')->get(),
            'layanans' => Layanan::orderBy('nama_layanan')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'layanan_id' => ['required', 'exists:layanan,id'],
            'berat' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'tanggal_transaksi' => ['required', 'date'],
        ]);

        $layanan = Layanan::findOrFail($validated['layanan_id']);
        $validated['total_harga'] = (int) round((float) $validated['berat'] * $layanan->harga_per_kg);
        $validated['status'] = 'Proses';

        Transaksi::create($validated);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Proses,Selesai'],
        ]);

        $transaksi->update($validated);

        return redirect()->route('transaksi.index')->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function laporan(Request $request): View
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalSelesai = $validated['tanggal_selesai'] ?? null;

        $query = Transaksi::with('layanan')->latest('tanggal_transaksi')->latest('id');

        if ($tanggalMulai) {
            $query->whereDate('tanggal_transaksi', '>=', $tanggalMulai);
        }

        if ($tanggalSelesai) {
            $query->whereDate('tanggal_transaksi', '<=', $tanggalSelesai);
        }

        $transaksis = $query->get();

        return view('layouts.laporan.index', [
            'transaksis' => $transaksis,
            'totalPendapatan' => $transaksis->where('status', 'Selesai')->sum('total_harga'),
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
        ]);
    }
}
