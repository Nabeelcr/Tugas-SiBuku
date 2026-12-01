<?php
namespace Database\Seeders;
use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::firstOrCreate(['kode' => 'BK001'], [
            'judul' => 'Dasar PHP OOP', 'penulis' => 'Tim Praktikum',
            'kategori' => 'Pemrograman', 'tahun' => 2025, 'stok' => 3,
        ]);
        Buku::firstOrCreate(['kode' => 'BK002'], [
            'judul' => 'Pengantar MySQL', 'penulis' => 'Tim Laboratorium',
            'kategori' => 'Basis Data', 'tahun' => 2025, 'stok' => 2,
        ]);
        Buku::firstOrCreate(['kode' => 'BK003'], [
            'judul' => 'How to be Black', 'penulis' => 'Tim Jawir',
            'kategori' => 'Penghitaman', 'tahun' => 2025, 'stok' => 4,
        ]);
    }
}