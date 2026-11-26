<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSukuCadang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kategori_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_part'   => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_part'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'harga'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'stok'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_part');
        $this->forge->addForeignKey('kategori_id', 'kategori_part', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('suku_cadang');
    }

    public function down()
    {
        $this->forge->dropTable('suku_cadang');
    }
}
