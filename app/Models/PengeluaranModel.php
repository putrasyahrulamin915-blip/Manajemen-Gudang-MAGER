<?php

namespace App\Models;

use CodeIgniter\Model;

class PengeluaranModel extends Model
{
    protected $table         = 'pengeluaran_barang';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'no_keluar', 'so_id', 'tanggal_keluar', 'status_picking', 'status_packing',
        'kurir', 'no_resi', 'tanggal_kirim', 'petugas_id',
    ];
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    public function getAll(): array
    {
        return $this->select('pengeluaran_barang.*, sales_orders.no_so, sales_orders.customer, users.nama as petugas')
            ->join('sales_orders', 'sales_orders.id = pengeluaran_barang.so_id')
            ->join('users', 'users.id = pengeluaran_barang.petugas_id', 'left')
            ->orderBy('pengeluaran_barang.id', 'DESC')
            ->findAll();
    }

    public function generateNoKeluar(): string
    {
        $last = $this->orderBy('id', 'DESC')->first();
        $num  = $last ? ((int) substr($last['no_keluar'], 4)) + 1 : 1;

        return 'OUT-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    public function getForExport(): array
    {
        $db = \Config\Database::connect();

        return $db->table('so_items')
            ->select('pengeluaran_barang.no_keluar, sales_orders.no_so, sales_orders.customer,
                pengeluaran_barang.tanggal_keluar, pengeluaran_barang.status_picking,
                pengeluaran_barang.status_packing, pengeluaran_barang.kurir,
                pengeluaran_barang.no_resi, pengeluaran_barang.tanggal_kirim,
                users.nama as petugas, barang.kode_barang, barang.nama_barang, barang.satuan,
                so_items.qty_pesan, so_items.qty_dikeluarkan as jumlah, pengeluaran_barang.created_at')
            ->join('sales_orders', 'sales_orders.id = so_items.so_id')
            ->join('barang', 'barang.id = so_items.barang_id')
            ->join('pengeluaran_barang', 'pengeluaran_barang.so_id = sales_orders.id', 'left')
            ->join('users', 'users.id = pengeluaran_barang.petugas_id', 'left')
            ->where('so_items.qty_dikeluarkan >', 0)
            ->orderBy('pengeluaran_barang.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
