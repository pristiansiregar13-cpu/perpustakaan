<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@localhost.com'],
            ['name' => 'Admin', 'password' => Hash::make('@dmin#123')]
        );

        $buku = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 5],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 4],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 3],
        ];
        foreach ($buku as [$judul, $penulis, $penerbit, $tahun, $stok]) {
            Book::firstOrCreate(['judul' => $judul], compact('penulis', 'penerbit', 'tahun', 'stok'));
        }

        Member::firstOrCreate(['no_anggota' => 'A001'], ['nama' => 'Budi Santoso', 'telepon' => '081234567890']);
        Member::firstOrCreate(['no_anggota' => 'A002'], ['nama' => 'Siti Aminah', 'telepon' => '081298765432']);
    }
}