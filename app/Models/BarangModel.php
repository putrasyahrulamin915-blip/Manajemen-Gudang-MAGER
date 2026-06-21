<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table            = 'barang';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'kode_barang', 'nama_barang', 'kategori_id', 'jumlah_stok',
        'satuan', 'harga_beli', 'harga_jual', 'lokasi_rak',
        'minimum_stok', 'keterangan',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getWithKategori(): array
    {
        return $this->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->orderBy('barang.id', 'DESC')
            ->findAll();
    }

    public function getWithKategoriById(int $id): ?array
    {
        return $this->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->where('barang.id', $id)
            ->first();
    }

    public function getStokRendah(): array
    {
        return $this->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->where('barang.jumlah_stok <= barang.minimum_stok')
            ->orderBy('barang.jumlah_stok', 'ASC')
            ->findAll();
    }

    public function getStatistikKategori(): array
    {
        return $this->select('kategori.nama_kategori, COUNT(barang.id) as jumlah, SUM(barang.jumlah_stok) as total_stok')
            ->join('kategori', 'kategori.id = barang.kategori_id')
            ->groupBy('kategori.id')
            ->findAll();
    }

    public function getDashboardStats(): array
    {
        $db = \Config\Database::connect();

        $totalBarang = $db->table('barang')->countAllResults();
        $totalStok   = $db->table('barang')->selectSum('jumlah_stok')->get()->getRow()->jumlah_stok ?? 0;
        $stokRendah  = $db->table('barang')->where('jumlah_stok <= minimum_stok', null, false)->countAllResults();
        $nilaiRow    = $db->query('SELECT SUM(jumlah_stok * harga_beli) AS total FROM barang')->getRow();

        return [
            'total_barang'    => $totalBarang,
            'total_stok'      => (int) $totalStok,
            'stok_rendah'     => $stokRendah,
            'nilai_inventori' => (float) ($nilaiRow->total ?? 0),
        ];
    }

    public function generateKodeBarang(): string
    {
        $last = $this->orderBy('id', 'DESC')->first();
        $num  = $last ? ((int) substr($last['kode_barang'], 4)) + 1 : 1;

        return 'BRG-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
    }
}
