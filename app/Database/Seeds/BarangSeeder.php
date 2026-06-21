<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['kode_barang' => 'BRG-001', 'nama_barang' => 'Mouse Wireless', 'kategori_id' => 1, 'jumlah_stok' => 45, 'satuan' => 'pcs', 'harga_beli' => 75000, 'harga_jual' => 95000, 'lokasi_rak' => 'A-01', 'minimum_stok' => 10, 'keterangan' => 'Mouse wireless 2.4GHz', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-002', 'nama_barang' => 'Keyboard Mekanik', 'kategori_id' => 1, 'jumlah_stok' => 20, 'satuan' => 'pcs', 'harga_beli' => 350000, 'harga_jual' => 450000, 'lokasi_rak' => 'A-02', 'minimum_stok' => 5, 'keterangan' => 'Keyboard mekanik RGB', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-003', 'nama_barang' => 'Pulpen Pilot', 'kategori_id' => 2, 'jumlah_stok' => 200, 'satuan' => 'pcs', 'harga_beli' => 3000, 'harga_jual' => 5000, 'lokasi_rak' => 'B-01', 'minimum_stok' => 50, 'keterangan' => 'Pulpen tinta hitam', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-004', 'nama_barang' => 'Buku Tulis 58 Lembar', 'kategori_id' => 2, 'jumlah_stok' => 150, 'satuan' => 'pcs', 'harga_beli' => 4000, 'harga_jual' => 6000, 'lokasi_rak' => 'B-02', 'minimum_stok' => 30, 'keterangan' => 'Buku tulis spiral', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-005', 'nama_barang' => 'Air Mineral 600ml', 'kategori_id' => 3, 'jumlah_stok' => 3, 'satuan' => 'dus', 'harga_beli' => 35000, 'harga_jual' => 42000, 'lokasi_rak' => 'C-01', 'minimum_stok' => 5, 'keterangan' => '1 dus isi 24 botol', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-006', 'nama_barang' => 'Indomie Goreng', 'kategori_id' => 3, 'jumlah_stok' => 80, 'satuan' => 'dus', 'harga_beli' => 110000, 'harga_jual' => 125000, 'lokasi_rak' => 'C-02', 'minimum_stok' => 10, 'keterangan' => '1 dus isi 40 bungkus', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-007', 'nama_barang' => 'Panci Stainless', 'kategori_id' => 4, 'jumlah_stok' => 15, 'satuan' => 'pcs', 'harga_beli' => 120000, 'harga_jual' => 155000, 'lokasi_rak' => 'D-01', 'minimum_stok' => 5, 'keterangan' => 'Panci stainless 24cm', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-008', 'nama_barang' => 'Kaos Polos L', 'kategori_id' => 5, 'jumlah_stok' => 2, 'satuan' => 'pcs', 'harga_beli' => 45000, 'harga_jual' => 65000, 'lokasi_rak' => 'E-01', 'minimum_stok' => 10, 'keterangan' => 'Kaos cotton combed', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-009', 'nama_barang' => 'USB Flashdisk 32GB', 'kategori_id' => 1, 'jumlah_stok' => 35, 'satuan' => 'pcs', 'harga_beli' => 55000, 'harga_jual' => 75000, 'lokasi_rak' => 'A-03', 'minimum_stok' => 10, 'keterangan' => 'Flashdisk USB 3.0', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ['kode_barang' => 'BRG-010', 'nama_barang' => 'Stapler Besar', 'kategori_id' => 2, 'jumlah_stok' => 25, 'satuan' => 'pcs', 'harga_beli' => 15000, 'harga_jual' => 22000, 'lokasi_rak' => 'B-03', 'minimum_stok' => 5, 'keterangan' => 'Stapler kapasitas 50 lembar', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('barang')->insertBatch($data);
    }
}
