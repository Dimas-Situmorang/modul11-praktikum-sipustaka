<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'demo@perpustakaan.test'],
            ['name' => 'Demo SiPustaka', 'password' => 'praktikum123'],
        );

        foreach ([['Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, 5], ['Pulang', 'Tere Liye', 'Republika Penerbit', 2015, 3], ['Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, 4]] as [$judul,$penulis,$penerbit,$tahun,$stok]) {
            Book::firstOrCreate(['judul' => $judul], ['penulis' => $penulis, 'penerbit' => $penerbit, 'tahun_terbit' => $tahun, 'stok' => $stok]);
        }
    }
}
