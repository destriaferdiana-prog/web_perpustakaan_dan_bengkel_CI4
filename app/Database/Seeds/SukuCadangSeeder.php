<?php

namespace App\Database\Seeds;

use App\Models\KategoriPartModel;
use App\Models\SukuCadangModel;
use CodeIgniter\Database\Seeder;

class SukuCadangSeeder extends Seeder
{
    public function run()
    {
        $kategori = new KategoriPartModel();
        // id 3 = Rem, sesuai tampilan filter di video (?kategori=3)
        foreach (['Kelistrikan', 'Rantai & Gir', 'Rem', 'Ban & Velg', 'Oli & Cairan'] as $nama) {
            $kategori->insert(['nama_kategori' => $nama]);
        }

        // [kategori_id, kode, nama, harga, stok]
        // Urutan insert: yang terakhir = data terbaru (tampil paling atas).
        // Baris REM, BAN, OLI diambil dari video. Baris KEL dan RNT hanya
        // contoh pengisi agar total 22 data (tidak tampil di video).
        $rows = [
            [1, 'KEL-001', 'Busi standar', 20000, 40],
            [1, 'KEL-002', 'Bohlam depan 12V', 15000, 30],
            [1, 'KEL-003', 'Lampu sein set', 30000, 12],
            [1, 'KEL-004', 'Sekring set', 10000, 25],
            [1, 'KEL-005', 'Aki 12V 5Ah', 220000, 6],
            [2, 'RNT-001', 'Rantai set 428', 120000, 8],
            [2, 'RNT-002', 'Gir depan', 25000, 15],
            [2, 'RNT-003', 'Gir belakang', 45000, 14],
            [2, 'RNT-004', 'Karet rantai', 12000, 20],
            [2, 'RNT-005', 'Cover rantai', 35000, 9],
            [3, 'REM-001', 'Kampas rem depan', 40000, 25],
            [3, 'REM-002', 'Kampas rem belakang (tromol)', 35000, 20],
            [3, 'REM-003', 'Minyak rem DOT 3 100 ml', 18000, 0],
            [3, 'REM-004', 'Cakram rem depan', 150000, 4],
            [4, 'BAN-001', 'Ban luar 80/90-14', 190000, 10],
            [4, 'BAN-002', 'Ban dalam 14 inch', 35000, 22],
            [4, 'BAN-003', 'Pentil ban (isi 5)', 10000, 50],
            [4, 'BAN-004', 'Jari-jari velg set', 90000, 3],
            [5, 'OLI-001', 'Oli mesin 0,8 liter', 48000, 60],
            [5, 'OLI-002', 'Oli gardan 120 ml', 15000, 45],
            [5, 'OLI-003', 'Air radiator 1 liter', 25000, 16],
            [5, 'OLI-004', 'Filter oli', 25000, 9],
        ];

        $model = new SukuCadangModel();
        foreach ($rows as [$kat, $kode, $nama, $harga, $stok]) {
            $model->insert([
                'kategori_id' => $kat, 'kode_part' => $kode, 'nama_part' => $nama,
                'harga' => $harga, 'stok' => $stok,
            ]);
        }
    }
}
