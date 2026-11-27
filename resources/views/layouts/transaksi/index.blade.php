@extends('layouts.laundry')

@section('title', 'Transaksi')
@section('kicker', 'Penerimaan dan pengerjaan')
@section('heading', 'Transaksi laundry')
@section('description', 'Catat pesanan, hitung biaya, dan perbarui status pengerjaan.')

@section('content')
    <div class="page-stack">
        <section class="panel">
            <header class="panel-heading"><div><h2 class="panel-title">Pesanan baru</h2><p class="panel-caption">Isi detail pelanggan dan cucian yang diterima.</p></div></header>
            <div class="panel-body">
                <form method="POST" action="{{ route('transaksi.store') }}" class="form-grid">
                    @csrf
                    <div class="field span-3"><label class="form-label" for="nama_pelanggan">Nama pelanggan</label><input class="form-control" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama lengkap" required></div>
                    <div class="field span-2"><label class="form-label" for="no_hp">Nomor telepon</label><input class="form-control" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xx" maxlength="20" required></div>
                    <div class="field span-3"><label class="form-label" for="layanan_id">Jenis layanan</label><select class="form-control" id="layanan_id" name="layanan_id" required><option value="">Pilih layanan</option>@foreach ($layanans as $layanan)<option value="{{ $layanan->id }}" @selected(old('layanan_id') == $layanan->id)>{{ $layanan->nama_layanan }} · Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/kg</option>@endforeach</select></div>
                    <div class="field span-2"><label class="form-label" for="berat">Berat cucian</label><input class="form-control" id="berat" name="berat" type="number" min="0.01" step="0.01" value="{{ old('berat') }}" placeholder="kg" required></div>
                    <div class="field span-2"><label class="form-label" for="tanggal_transaksi">Tanggal masuk</label><input class="form-control" id="tanggal_transaksi" name="tanggal_transaksi" type="date" value="{{ old('tanggal_transaksi', now()->toDateString()) }}" required></div>
                    <div class="field span-12 form-actions"><button class="btn btn-primary" type="submit">Simpan pesanan</button></div>
                </form>
            </div>
        </section>

        <section class="panel">
            <header class="panel-heading"><div><h2 class="panel-title">Daftar pesanan</h2><p class="panel-caption">{{ $transaksis->count() }} transaksi tercatat</p></div></header>
            <div class="panel-body flush table-wrap"><table>
                <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $transaksi->tanggal_transaksi->format('d.m.Y') }}</td>
                            <td class="table-primary">{{ $transaksi->nama_pelanggan }}<span class="table-secondary">{{ $transaksi->no_hp }}</span></td>
                            <td>{{ $transaksi->layanan->nama_layanan }}</td>
                            <td>{{ number_format((float) $transaksi->berat, 2, ',', '.') }} kg</td>
                            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $transaksi->status === 'Selesai' ? 'badge-success' : 'badge-warning' }}">{{ $transaksi->status }}</span></td>
                            <td><div class="table-actions">
                                <form method="POST" action="{{ route('transaksi.status', $transaksi) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $transaksi->status === 'Selesai' ? 'Proses' : 'Selesai' }}"><button class="btn btn-quiet" type="submit">{{ $transaksi->status === 'Selesai' ? 'Buka lagi' : 'Selesaikan' }}</button></form>
                                <form method="POST" action="{{ route('transaksi.destroy', $transaksi) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form>
                            </div></td>
                        </tr>
                    @empty
                        <tr><td class="table-empty" colspan="7">Belum ada pesanan yang tercatat.</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
