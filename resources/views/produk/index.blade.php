@extends('layouts.app')

@section('title', 'Halaman Data')

@section('content')
<h1>Data Produk</h1>

@if (session('success'))
    <div class="alert">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('produk.create') }}">Tambah Barang Baru</a>

<table>
    <tr>
        <th>Nama Barang</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>

    @forelse ($data as $item)
    <tr>
        <td>{{ $item->nama_barang }}</td>
        <td>{{ $item->jumlah }}</td>
        <td>
            <a href="{{ route('produk.edit', $item->id) }}">Edit</a>
            <a href="{{ route('produk.show', $item->id) }}">Detail</a>

            <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="3">Data tidak tersedia</td>
    </tr>
    @endforelse
</table>
@endsection
