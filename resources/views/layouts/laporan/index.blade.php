@extends('layouts.laundry')

@section('title', 'Laporan')
@section('kicker', 'Catatan usaha')
@section('heading', 'Laporan transaksi')
@section('description', 'Tinjau pesanan dan pendapatan berdasarkan tanggal transaksi.')

@section('content')
    <div class="page-stack">
        <section class="panel">
            <header class="panel-heading"><div><h2 class="panel-title">Pilih periode</h2><p class="panel-caption">Kosongkan tanggal untuk melihat seluruh transaksi.</p></div></header>
            <div class="panel-body">
                <form method="GET" action="{{ route('laporan.index') }}" class="filter-form">
                    <div class="field"><label class="form-label" for="tanggal_mulai">Dari tanggal</label><input class="form-control" id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ $tanggalMulai }}"></div>
                    <div class="field"><label class="form-label" for="tanggal_selesai">Sampai tanggal</label><input class="form-control" id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ $tanggalSelesai }}"></div>
                    <div class="form-actions"><button class="btn btn-primary" type="submit">Terapkan</button><a class="btn btn-secondary" href="{{ route('laporan.index') }}">Reset</a></div>
                </form>
            </div>
        </section>

        <div class="summary-row">
            <article class="summary-box"><div class="summary-label">Jumlah transaksi</div><div class="summary-value">{{ $transaksis->count() }}</div></article>
            <article class="summary-box"><div class="summary-label">Pendapatan pesanan selesai</div><div class="summary-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div></article>
        </div>

        <section class="panel">
            <header class="panel-heading"><div><h2 class="panel-title">Rincian pesanan</h2><p class="panel-caption">Pendapatan hanya menghitung pesanan berstatus selesai.</p></div></header>
            <div class="panel-body flush table-wrap"><table>
                <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $transaksi->tanggal_transaksi->format('d.m.Y') }}</td>
                            <td class="table-primary">{{ $transaksi->nama_pelanggan }}<span class="table-secondary">{{ $transaksi->no_hp }}</span></td>
                            <td>{{ $transaksi->layanan->nama_layanan }}</td>
                            <td>{{ number_format((float) $transaksi->berat, 2, ',', '.') }} kg</td>
                            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $transaksi->status === 'Selesai' ? 'badge-success' : 'badge-warning' }}">{{ $transaksi->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td class="table-empty" colspan="6">Tidak ada transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
