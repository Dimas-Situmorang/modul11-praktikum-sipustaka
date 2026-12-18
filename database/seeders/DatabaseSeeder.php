<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 5], ['Pulang', 'Tere Liye', 'Republika Penerbit', 2015, 3], ['Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, 4]] as [$judul,$penulis,$penerbit,$tahun,$stok]) {
            Book::firstOrCreate(['judul' => $judul], ['penulis' => $penulis, 'penerbit' => $penerbit, 'tahun_terbit' => $tahun, 'stok' => $stok]);
        }
    }
}
