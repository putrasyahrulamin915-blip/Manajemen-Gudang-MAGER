<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSalesOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'no_so'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'customer'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'tanggal_so' => ['type' => 'DATE'],
            'status'     => ['type' => 'ENUM', 'constraint' => ['menunggu', 'picking', 'packing', 'dikirim', 'selesai'], 'default' => 'menunggu'],
            'catatan'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('sales_orders');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'so_id'           => ['type' => 'INT', 'unsigned' => true],
            'barang_id'       => ['type' => 'INT', 'unsigned' => true],
            'qty_pesan'       => ['type' => 'INT', 'default' => 0],
            'qty_dikeluarkan' => ['type' => 'INT', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('so_id', 'sales_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('so_items');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'no_keluar'       => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'so_id'           => ['type' => 'INT', 'unsigned' => true],
            'tanggal_keluar'  => ['type' => 'DATE'],
            'status_picking'  => ['type' => 'ENUM', 'constraint' => ['menunggu', 'proses', 'selesai'], 'default' => 'menunggu'],
            'status_packing'  => ['type' => 'ENUM', 'constraint' => ['menunggu', 'proses', 'selesai'], 'default' => 'menunggu'],
            'kurir'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'no_resi'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'tanggal_kirim'   => ['type' => 'DATE', 'null' => true],
            'petugas_id'      => ['type' => 'INT', 'unsigned' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('so_id', 'sales_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('petugas_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pengeluaran_barang');
    }

    public function down()
    {
        $this->forge->dropTable('pengeluaran_barang');
        $this->forge->dropTable('so_items');
        $this->forge->dropTable('sales_orders');
    }
}
