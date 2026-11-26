<?php

namespace App\Database\Seeds;

use App\Models\BukuModel;
use CodeIgniter\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $model = new BukuModel();

        $data = [
            ['judul' => 'Laskar Pelangi',   'penulis' => 'Andrea Hirata',        'tahun_terbit' => 2005, 'stok' => 4],
            ['judul' => 'Bumi Manusia',     'penulis' => 'Pramoedya Ananta Toer', 'tahun_terbit' => 1980, 'stok' => 3],
            ['judul' => 'Negeri 5 Menara',  'penulis' => 'Ahmad Fuadi',          'tahun_terbit' => 2009, 'stok' => 5],
            ['judul' => 'Filosofi Teras',   'penulis' => 'Henry Manampiring',    'tahun_terbit' => 2018, 'stok' => 2],
            ['judul' => 'Cantik Itu Luka',  'penulis' => 'Eka Kurniawan',        'tahun_terbit' => 2002, 'stok' => 1],
        ];

        foreach ($data as $row) {
            $model->insert($row);
        }
    }
}
