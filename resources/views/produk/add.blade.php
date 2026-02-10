@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<h1>Tambah Barang Baru</h1>

<form action="{{ route('produk.store') }}" method="POST">
    @csrf

    <table>
        <tr>
            <td>Nama Barang</td>
            <td>
                <input type="text" name="nama_barang" value="{{ old('nama_barang') }}">
                @error('nama_barang')
                    <div class="error">{{ $message }}</div>
                @enderror
            </td>
        </tr>

        <tr>
            <td>Jumlah</td>
            <td>
                <input type="number" name="jumlah" value="{{ old('jumlah') }}">
                @error('jumlah')
                    <div class="error">{{ $message }}</div>
                @enderror
            </td>
        </tr>

        <tr>
            <td><a href="{{ route('produk.index') }}">Kembali</a></td>
            <td class="actions"><button type="submit">Simpan</button></td>
        </tr>
    </table>
</form>
@endsection
