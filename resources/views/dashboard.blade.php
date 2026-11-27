@extends('layouts.laundry')

@section('title', 'Ringkasan')
@section('kicker', 'Gambaran hari ini')
@section('heading', 'Ringkasan operasional')
@section('description', 'Pantau pekerjaan laundry dan aktivitas terbaru di toko.')

@section('content')
    <div class="stats-grid">
        <article class="stat-card"><div class="stat-top"><span>Layanan aktif</span><span class="stat-mark"></span></div><div class="stat-value">{{ $jumlahLayanan }}</div><div class="stat-footnote">Jenis layanan tersedia</div></article>
        <article class="stat-card"><div class="stat-top"><span>Total transaksi</span><span class="stat-mark"></span></div><div class="stat-value">{{ $jumlahTransaksi }}</div><div class="stat-footnote">Semua pesanan tercatat</div></article>
        <article class="stat-card"><div class="stat-top"><span>Sedang dikerjakan</span><span class="stat-mark is-pending"></span></div><div class="stat-value">{{ $transaksiProses }}</div><div class="stat-footnote">Perlu diselesaikan</div></article>
        <article class="stat-card"><div class="stat-top"><span>Selesai</span><span class="stat-mark"></span></div><div class="stat-value">{{ $transaksiSelesai }}</div><div class="stat-footnote">Siap diambil pelanggan</div></article>
    </div>

    <section class="panel">
        <header class="panel-heading"><div><h2 class="panel-title">Aktivitas terbaru</h2><p class="panel-caption">Lima transaksi terakhir yang masuk.</p></div><a class="btn btn-quiet" href="{{ route('transaksi.index') }}">Lihat transaksi <span aria-hidden="true">→</span></a></header>
        <div class="panel-body flush table-wrap"><table>
            <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($transaksiTerbaru as $transaksi)
                    <tr>
                        <td>{{ $transaksi->tanggal_transaksi->format('d.m.Y') }}</td>
                        <td class="table-primary">{{ $transaksi->nama_pelanggan }}<span class="table-secondary">{{ $transaksi->no_hp }}</span></td>
                        <td>{{ $transaksi->layanan->nama_layanan }}</td>
                        <td>{{ number_format((float) $transaksi->berat, 2, ',', '.') }} kg</td>
                        <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $transaksi->status === 'Selesai' ? 'badge-success' : 'badge-warning' }}">{{ $transaksi->status }}</span></td>
                    </tr>
                @empty
                    <tr><td class="table-empty" colspan="6">Belum ada transaksi. Pesanan baru akan muncul di sini.</td></tr>
                @endforelse
            </tbody>
        </table></div>
    </section>
@endsection
