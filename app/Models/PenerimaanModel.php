<?php

namespace App\Models;

use CodeIgniter\Model;

class PenerimaanModel extends Model
{
    protected $table         = 'penerimaan_barang';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['no_terima', 'po_id', 'tanggal_terima', 'status_qc', 'catatan_qc', 'petugas_id'];
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    public function getAll(): array
    {
        return $this->select('penerimaan_barang.*, purchase_orders.no_po, purchase_orders.supplier, users.nama as petugas')
            ->join('purchase_orders', 'purchase_orders.id = penerimaan_barang.po_id')
            ->join('users', 'users.id = penerimaan_barang.petugas_id')
            ->orderBy('penerimaan_barang.id', 'DESC')
            ->findAll();
    }

    public function getDetail(int $id): ?array
    {
        $data = $this->select('penerimaan_barang.*, purchase_orders.no_po, purchase_orders.supplier, users.nama as petugas')
            ->join('purchase_orders', 'purchase_orders.id = penerimaan_barang.po_id')
            ->join('users', 'users.id = penerimaan_barang.petugas_id')
            ->where('penerimaan_barang.id', $id)
            ->first();

        if (! $data) {
            return null;
        }

        $db = \Config\Database::connect();
        $data['items'] = $db->table('penerimaan_items')
            ->select('penerimaan_items.*, barang.kode_barang, barang.nama_barang')
            ->join('barang', 'barang.id = penerimaan_items.barang_id')
            ->where('penerimaan_id', $id)
            ->get()->getResultArray();

        return $data;
    }

    public function generateNoTerima(): string
    {
        $last = $this->orderBy('id', 'DESC')->first();
        $num  = $last ? ((int) substr($last['no_terima'], 4)) + 1 : 1;

        return 'INB-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    public function getForExport(): array
    {
        $db = \Config\Database::connect();

        return $db->table('penerimaan_items')
            ->select('penerimaan_barang.no_terima, purchase_orders.no_po, purchase_orders.supplier,
                penerimaan_barang.tanggal_terima, penerimaan_barang.status_qc, penerimaan_barang.catatan_qc,
                users.nama as petugas, barang.kode_barang, barang.nama_barang, barang.satuan,
                penerimaan_items.jumlah, penerimaan_items.kualitas, penerimaan_barang.created_at')
            ->join('penerimaan_barang', 'penerimaan_barang.id = penerimaan_items.penerimaan_id')
            ->join('purchase_orders', 'purchase_orders.id = penerimaan_barang.po_id')
            ->join('users', 'users.id = penerimaan_barang.petugas_id')
            ->join('barang', 'barang.id = penerimaan_items.barang_id')
            ->orderBy('penerimaan_barang.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
