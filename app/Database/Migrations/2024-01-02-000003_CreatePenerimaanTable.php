<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenerimaanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'no_terima'     => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'po_id'         => ['type' => 'INT', 'unsigned' => true],
            'tanggal_terima'=> ['type' => 'DATE'],
            'status_qc'     => ['type' => 'ENUM', 'constraint' => ['lolos', 'tolak', 'sebagian'], 'default' => 'lolos'],
            'catatan_qc'    => ['type' => 'TEXT', 'null' => true],
            'petugas_id'    => ['type' => 'INT', 'unsigned' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('po_id', 'purchase_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('petugas_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('penerimaan_barang');

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'penerimaan_id'  => ['type' => 'INT', 'unsigned' => true],
            'barang_id'      => ['type' => 'INT', 'unsigned' => true],
            'jumlah'         => ['type' => 'INT', 'default' => 0],
            'kualitas'       => ['type' => 'ENUM', 'constraint' => ['baik', 'rusak'], 'default' => 'baik'],
            'catatan'        => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('penerimaan_id', 'penerimaan_barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('penerimaan_items');
    }

    public function down()
    {
        $this->forge->dropTable('penerimaan_items');
        $this->forge->dropTable('penerimaan_barang');
    }
}
