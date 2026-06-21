<?php

namespace App\Models;

use CodeIgniter\Model;

class MutasiModel extends Model
{
    protected $table         = 'mutasi_barang';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'barang_id', 'jenis', 'jumlah', 'stok_sebelum', 'stok_sesudah',
        'referensi_tipe', 'referensi_id', 'petugas_id', 'keterangan',
    ];
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    public function catat(array $data): void
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->insert($data);
    }

    public function getLaporan(?string $dari = null, ?string $sampai = null): array
    {
        $builder = $this->select('mutasi_barang.*, barang.kode_barang, barang.nama_barang, users.nama as petugas')
            ->join('barang', 'barang.id = mutasi_barang.barang_id')
            ->join('users', 'users.id = mutasi_barang.petugas_id')
            ->orderBy('mutasi_barang.created_at', 'DESC');

        if ($dari) {
            $builder->where('DATE(mutasi_barang.created_at) >=', $dari);
        }
        if ($sampai) {
            $builder->where('DATE(mutasi_barang.created_at) <=', $sampai);
        }

        return $builder->findAll();
    }
}
