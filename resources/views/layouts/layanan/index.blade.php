@extends('layouts.laundry')

@section('title', 'Layanan')
@section('kicker', 'Katalog toko')
@section('heading', 'Daftar layanan')
@section('description', 'Atur jenis perawatan, harga, dan estimasi waktu pengerjaan.')

@section('content')
    <div class="page-stack">
        <section class="panel">
            <header class="panel-heading"><div><h2 class="panel-title">Tambah layanan</h2><p class="panel-caption">Layanan baru langsung tersedia saat membuat transaksi.</p></div></header>
            <div class="panel-body">
                <form method="POST" action="{{ route('layanan.store') }}" class="form-grid">
                    @csrf
                    <div class="field span-4"><label class="form-label" for="nama_layanan">Nama layanan</label><input class="form-control" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan') }}" placeholder="Contoh: Reguler" maxlength="255" required></div>
                    <div class="field span-4"><label class="form-label" for="harga_per_kg">Harga per kilogram</label><input class="form-control" id="harga_per_kg" name="harga_per_kg" type="number" min="1" value="{{ old('harga_per_kg') }}" placeholder="Rupiah" required></div>
                    <div class="field span-4"><label class="form-label" for="estimasi">Estimasi selesai</label><input class="form-control" id="estimasi" name="estimasi" value="{{ old('estimasi') }}" placeholder="Contoh: 2 hari" maxlength="100" required></div>
                    <div class="field span-12 form-actions"><button class="btn btn-primary" type="submit">Tambahkan layanan</button></div>
                </form>
            </div>
        </section>

        <section class="panel">
            <header class="panel-heading"><div><h2 class="panel-title">Layanan tersedia</h2><p class="panel-caption">{{ $layanans->count() }} jenis layanan</p></div></header>
            <div class="panel-body flush table-wrap"><table>
                <thead><tr><th>Nama layanan</th><th>Harga per kg</th><th>Estimasi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($layanans as $layanan)
                        <tr>
                            <td><form id="layanan-{{ $layanan->id }}" method="POST" action="{{ route('layanan.update', $layanan) }}">@csrf @method('PUT')</form><input class="form-control inline" form="layanan-{{ $layanan->id }}" name="nama_layanan" value="{{ $layanan->nama_layanan }}" aria-label="Nama layanan" required></td>
                            <td><input class="form-control inline" form="layanan-{{ $layanan->id }}" name="harga_per_kg" type="number" min="1" value="{{ $layanan->harga_per_kg }}" aria-label="Harga per kilogram" required></td>
                            <td><input class="form-control inline" form="layanan-{{ $layanan->id }}" name="estimasi" value="{{ $layanan->estimasi }}" aria-label="Estimasi selesai" required></td>
                            <td><div class="table-actions"><button class="btn btn-quiet" form="layanan-{{ $layanan->id }}" type="submit">Simpan</button><form method="POST" action="{{ route('layanan.destroy', $layanan) }}" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td class="table-empty" colspan="4">Belum ada layanan. Tambahkan layanan pertama di atas.</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
