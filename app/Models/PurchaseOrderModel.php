<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table         = 'purchase_orders';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['no_po', 'supplier', 'tanggal_po', 'status', 'catatan', 'created_by'];
    protected $useTimestamps = true;

    public function getWithDetails(): array
    {
        return $this->select('purchase_orders.*, users.nama as petugas')
            ->join('users', 'users.id = purchase_orders.created_by')
            ->orderBy('purchase_orders.id', 'DESC')
            ->findAll();
    }

    public function getDetail(int $id): ?array
    {
        $po = $this->select('purchase_orders.*, users.nama as petugas')
            ->join('users', 'users.id = purchase_orders.created_by')
            ->where('purchase_orders.id', $id)
            ->first();

        if (! $po) {
            return null;
        }

        $db = \Config\Database::connect();
        $po['items'] = $db->table('po_items')
            ->select('po_items.*, barang.kode_barang, barang.nama_barang, barang.satuan')
            ->join('barang', 'barang.id = po_items.barang_id')
            ->where('po_id', $id)
            ->get()->getResultArray();

        return $po;
    }

    public function generateNoPo(): string
    {
        $last = $this->orderBy('id', 'DESC')->first();
        $num  = $last ? ((int) substr($last['no_po'], 3)) + 1 : 1;

        return 'PO-' . date('Y') . '-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    public function updateStatus(int $poId): void
    {
        $db    = \Config\Database::connect();
        $items = $db->table('po_items')->where('po_id', $poId)->get()->getResultArray();

        if (empty($items)) {
            return;
        }

        $totalPesan   = 0;
        $totalTerima  = 0;
        foreach ($items as $item) {
            $totalPesan  += $item['qty_pesan'];
            $totalTerima += $item['qty_diterima'];
        }

        $status = 'menunggu';
        if ($totalTerima > 0 && $totalTerima < $totalPesan) {
            $status = 'sebagian';
        } elseif ($totalTerima >= $totalPesan) {
            $status = 'selesai';
        }

        $this->update($poId, ['status' => $status]);
    }
}
