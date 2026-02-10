@extends('layouts.app')

@section('title', 'Halaman Data')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        h1 {
            margin-bottom: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 8px;
            vertical-align: top;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 6px;
            border: 1px solid #ccc;
        }

        .error {
            font-size: 12px;
            color: red;
        }

        .actions {
            text-align: right;
        }

        a {
            text-decoration: none;
        }

        button {
            padding: 6px 10px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Edit Data (ID: {{ $produk->id }})</h1>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST">
        @csrf
        @method('PUT')

        <table>
            <tr>
                <td>Nama Barang</td>
                <td>
                    <input type="text" name="nama_barang"
                           value="{{ old('nama_barang', $produk->nama_barang) }}">
                    @error('nama_barang')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Jumlah</td>
                <td>
                    <input type="number" name="jumlah"
                           value="{{ old('jumlah', $produk->jumlah) }}">
                    @error('jumlah')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </td>
            </tr>

            <tr>
                <td>
                    <a href="{{ route('produk.index') }}">Kembali</a>
                </td>
                <td class="actions">
                    <button type="submit">Update</button>
                </td>
            </tr>
        </table>
    </form>
</div>

</body>
</html>
@endsection