<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'jumlahLayanan' => Layanan::count(),
            'jumlahTransaksi' => Transaksi::count(),
            'transaksiProses' => Transaksi::where('status', 'Proses')->count(),
            'transaksiSelesai' => Transaksi::where('status', 'Selesai')->count(),
            'transaksiTerbaru' => Transaksi::with('layanan')->latest('tanggal_transaksi')->latest('id')->limit(5)->get(),
        ]);
    }
}
