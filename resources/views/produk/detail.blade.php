@extends('layouts.app')

@section('title', 'Halaman Data')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>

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
        }

        input {
            width: 100%;
            padding: 6px;
            border: 1px solid #ccc;
            background: #eee;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Detail Data (ID: {{ $produk->id }})</h1>

    <table>
        <tr>
            <td>Nama Barang</td>
            <td>
                <input type="text" value="{{ $produk->nama_barang }}" disabled>
            </td>
        </tr>

        <tr>
            <td>Jumlah</td>
            <td>
                <input type="number" value="{{ $produk->jumlah }}" disabled>
            </td>
        </tr>

        <tr>
            <td>
                <a href="{{ route('produk.index') }}">Kembali</a>
            </td>
            <td></td>
        </tr>
    </table>
</div>

</body>
</html>
@endsection