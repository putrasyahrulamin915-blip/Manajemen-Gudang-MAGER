<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'kategori';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nama_kategori', 'deskripsi'];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getWithBarangCount(): array
    {
        return $this->select('kategori.*, COUNT(barang.id) as jumlah_barang')
            ->join('barang', 'barang.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->findAll();
    }
}
