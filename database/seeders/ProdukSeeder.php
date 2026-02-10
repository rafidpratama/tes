<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produks')->insert([
            [
                'nama_barang' => 'Pensil',
                'jumlah' => 100,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'Buku Tulis',
                'jumlah' => 50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_barang' => 'Penghapus',
                'jumlah' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
