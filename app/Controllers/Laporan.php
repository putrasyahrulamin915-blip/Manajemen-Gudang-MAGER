<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\MutasiModel;

class Laporan extends BaseController
{
    public function index()
    {
        return view('laporan/index', ['title' => 'Laporan']);
    }

    public function mutasi()
    {
        if (! is_admin()) {
            return redirect()->to('/laporan')->with('error', 'Hanya Admin yang dapat melihat laporan mutasi.');
        }

        $dari   = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');
        $model  = new MutasiModel();

        return view('laporan/mutasi', [
            'title'  => 'Laporan Mutasi Barang',
            'data'   => $model->getLaporan($dari, $sampai),
            'dari'   => $dari,
            'sampai' => $sampai,
        ]);
    }

    public function stokKritis()
    {
        $barangModel = new BarangModel();

        return view('laporan/stok_kritis', [
            'title' => 'Laporan Stok Kritis',
            'data'  => $barangModel->getStokRendah(),
        ]);
    }
}
