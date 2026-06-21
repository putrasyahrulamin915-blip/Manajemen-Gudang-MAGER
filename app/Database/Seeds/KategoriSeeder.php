<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_kategori' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik dan aksesoris', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Alat Tulis', 'deskripsi' => 'Perlengkapan kantor dan sekolah', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Makanan & Minuman', 'deskripsi' => 'Produk makanan dan minuman kemasan', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Peralatan Rumah', 'deskripsi' => 'Peralatan dapur dan rumah tangga', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['nama_kategori' => 'Pakaian', 'deskripsi' => 'Pakaian dan aksesoris fashion', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('kategori')->insertBatch($data);
    }
}
