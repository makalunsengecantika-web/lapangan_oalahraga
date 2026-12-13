@extends('layout')

@section('content')
<div class="container">
    <h1>Modul Lapangan &amp; Area</h1>
    <p class="sub">Master data lapangan olahraga sistem Venues</p>

    @if (session('success'))
        <div class="sukses">{{ session('success') }}</div>
    @endif

    <div class="toolbar">
        <form method="GET" action="{{ route('lapangan.index') }}">
            <input type="text" name="cari" placeholder="Cari nama / jenis olahraga..." value="{{ $cari }}">
            <button type="submit" class="btn">Cari</button>
        </form>
        <a href="{{ route('lapangan.create') }}" class="btn btn-hijau">+ Tambah Lapangan</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lapangan</th>
                <th>Olahraga</th>
                <th>Permukaan</th>
                <th>Ukuran (P x L)</th>
                <th>Luas</th>
                <th>Status Fisik</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($lapangans as $l)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $l->nama_lapangan }}</td>
                <td>{{ $l->jenis_olahraga }}</td>
                <td>{{ $l->jenis_permukaan }}</td>
                <td>{{ $l->panjang }} m x {{ $l->lebar }} m</td>
                <td>{{ $l->panjang * $l->lebar }} m²</td>
                <td>
                    <span class="badge {{ \Illuminate\Support\Str::slug($l->status_fisik) }}">{{ $l->status_fisik }}</span>
                </td>
                <td>
                    <a href="{{ route('lapangan.edit', $l) }}" class="btn btn-kuning">Edit</a>
                    <form action="{{ route('lapangan.destroy', $l) }}" method="POST" class="inline"
                          onsubmit="return confirm('Yakin hapus data ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-merah">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="kosong">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection