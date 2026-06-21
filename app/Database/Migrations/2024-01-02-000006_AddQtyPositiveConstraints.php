<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQtyPositiveConstraints extends Migration
{
    public function up()
    {
        $this->db->query('ALTER TABLE po_items ADD CONSTRAINT chk_po_items_qty_pesan CHECK (qty_pesan > 0)');
        $this->db->query('ALTER TABLE penerimaan_items ADD CONSTRAINT chk_penerimaan_items_jumlah CHECK (jumlah > 0)');
        $this->db->query('ALTER TABLE so_items ADD CONSTRAINT chk_so_items_qty_pesan CHECK (qty_pesan > 0)');
        $this->db->query('ALTER TABLE mutasi_barang ADD CONSTRAINT chk_mutasi_barang_jumlah CHECK (jumlah > 0)');
    }

    public function down()
    {
        $this->db->query('ALTER TABLE po_items DROP CHECK chk_po_items_qty_pesan');
        $this->db->query('ALTER TABLE penerimaan_items DROP CHECK chk_penerimaan_items_jumlah');
        $this->db->query('ALTER TABLE so_items DROP CHECK chk_so_items_qty_pesan');
        $this->db->query('ALTER TABLE mutasi_barang DROP CHECK chk_mutasi_barang_jumlah');
    }
}
