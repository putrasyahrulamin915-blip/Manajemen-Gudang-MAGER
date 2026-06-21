<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMutasiBarangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'barang_id'      => ['type' => 'INT', 'unsigned' => true],
            'jenis'          => ['type' => 'ENUM', 'constraint' => ['masuk', 'keluar']],
            'jumlah'         => ['type' => 'INT', 'default' => 0],
            'stok_sebelum'   => ['type' => 'INT', 'default' => 0],
            'stok_sesudah'   => ['type' => 'INT', 'default' => 0],
            'referensi_tipe' => ['type' => 'VARCHAR', 'constraint' => 50],
            'referensi_id'   => ['type' => 'INT', 'unsigned' => true],
            'petugas_id'     => ['type' => 'INT', 'unsigned' => true],
            'keterangan'     => ['type' => 'TEXT', 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('petugas_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('mutasi_barang');
    }

    public function down()
    {
        $this->forge->dropTable('mutasi_barang');
    }
}
