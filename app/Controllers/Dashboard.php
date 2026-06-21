<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $barangModel  = new BarangModel();
        $kategoriModel = new KategoriModel();

        $data = [
            'title'              => 'Dashboard',
            'stats'              => $barangModel->getDashboardStats(),
            'stok_rendah'        => $barangModel->getStokRendah(),
            'statistik_kategori' => $barangModel->getStatistikKategori(),
            'total_kategori'     => $kategoriModel->countAllResults(),
            'barang_terbaru'     => array_slice($barangModel->getWithKategori(), 0, 5),
        ];

        return view('dashboard/index', $data);
    }
}
