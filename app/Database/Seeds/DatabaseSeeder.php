<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Mengisi data contoh Bagian 1 (Buku) dan Bagian 2 (Suku Cadang) sekaligus. */
    public function run()
    {
        $this->call('BukuSeeder');
        $this->call('SukuCadangSeeder');
    }
}
