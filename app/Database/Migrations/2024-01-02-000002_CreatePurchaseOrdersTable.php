<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePurchaseOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'no_po'      => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'supplier'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'tanggal_po' => ['type' => 'DATE'],
            'status'     => ['type' => 'ENUM', 'constraint' => ['menunggu', 'sebagian', 'selesai'], 'default' => 'menunggu'],
            'catatan'    => ['type' => 'TEXT', 'null' => true],
            'created_by' => ['type' => 'INT', 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('purchase_orders');

        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'po_id'        => ['type' => 'INT', 'unsigned' => true],
            'barang_id'    => ['type' => 'INT', 'unsigned' => true],
            'qty_pesan'    => ['type' => 'INT', 'default' => 0],
            'qty_diterima' => ['type' => 'INT', 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('po_id', 'purchase_orders', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('barang_id', 'barang', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('po_items');
    }

    public function down()
    {
        $this->forge->dropTable('po_items');
        $this->forge->dropTable('purchase_orders');
    }
}
