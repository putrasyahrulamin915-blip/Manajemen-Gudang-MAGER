<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesOrderModel extends Model
{
    protected $table         = 'sales_orders';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['no_so', 'customer', 'tanggal_so', 'status', 'catatan'];
    protected $useTimestamps = true;

    public function getWithDetails(): array
    {
        return $this->orderBy('id', 'DESC')->findAll();
    }

    public function getDetail(int $id): ?array
    {
        $so = $this->find($id);
        if (! $so) {
            return null;
        }

        $db = \Config\Database::connect();
        $so['items'] = $db->table('so_items')
            ->select('so_items.*, barang.kode_barang, barang.nama_barang, barang.satuan, barang.jumlah_stok, barang.lokasi_rak')
            ->join('barang', 'barang.id = so_items.barang_id')
            ->where('so_id', $id)
            ->get()->getResultArray();

        $so['pengeluaran'] = $db->table('pengeluaran_barang')
            ->select('pengeluaran_barang.*, users.nama as petugas')
            ->join('users', 'users.id = pengeluaran_barang.petugas_id', 'left')
            ->where('so_id', $id)
            ->get()->getRowArray();

        return $so;
    }

    public function generateNoSo(): string
    {
        $last = $this->orderBy('id', 'DESC')->first();
        $num  = $last ? ((int) substr($last['no_so'], 3)) + 1 : 1;

        return 'SO-' . date('Y') . '-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }
}
