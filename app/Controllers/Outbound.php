<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\MutasiModel;
use App\Models\PengeluaranModel;
use App\Models\SalesOrderModel;

class Outbound extends BaseController
{
    protected SalesOrderModel $soModel;
    protected PengeluaranModel $pengeluaranModel;
    protected BarangModel $barangModel;
    protected MutasiModel $mutasiModel;

    public function __construct()
    {
        $this->soModel           = new SalesOrderModel();
        $this->pengeluaranModel  = new PengeluaranModel();
        $this->barangModel       = new BarangModel();
        $this->mutasiModel       = new MutasiModel();
    }

    public function index()
    {
        return view('outbound/index', [
            'title'       => 'Barang Keluar (Outbound)',
            'so_list'     => $this->soModel->getWithDetails(),
            'pengeluaran' => $this->pengeluaranModel->getAll(),
        ]);
    }

    public function soCreate()
    {
        if (! is_admin()) {
            return redirect()->to('/outbound')->with('error', 'Hanya Admin yang dapat membuat SO.');
        }

        return view('outbound/so_form', [
            'title'  => 'Buat Sales Order',
            'no_so'  => $this->soModel->generateNoSo(),
            'barang' => $this->barangModel->getWithKategori(),
        ]);
    }

    public function soStore()
    {
        if (! is_admin()) {
            return redirect()->to('/outbound')->with('error', 'Akses ditolak.');
        }

        $barangIds = $this->request->getPost('barang_id') ?? [];
        $qtyPesan  = $this->request->getPost('qty_pesan') ?? [];

        $qtyToValidate = [];
        foreach ($barangIds as $i => $barangId) {
            if ($barangId) {
                $qtyToValidate[] = $qtyPesan[$i] ?? '';
            }
        }

        if ($qtyError = $this->validateQtyValues($qtyToValidate)) {
            return redirect()->back()->withInput()->with('error', $qtyError);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $soId = $this->soModel->insert([
            'no_so'      => $this->request->getPost('no_so'),
            'customer'   => $this->request->getPost('customer'),
            'tanggal_so' => $this->request->getPost('tanggal_so'),
            'status'     => 'menunggu',
            'catatan'    => $this->request->getPost('catatan'),
        ]);

        foreach ($barangIds as $i => $barangId) {
            if ($barangId) {
                $db->table('so_items')->insert([
                    'so_id'           => $soId,
                    'barang_id'       => $barangId,
                    'qty_pesan'       => (int) $qtyPesan[$i],
                    'qty_dikeluarkan' => 0,
                ]);
            }
        }

        $db->transComplete();

        return redirect()->to('/outbound')->with('success', 'Sales Order berhasil dibuat!');
    }

    public function soDetail(int $id)
    {
        $so = $this->soModel->getDetail($id);
        if (! $so) {
            return redirect()->to('/outbound')->with('error', 'SO tidak ditemukan.');
        }

        return view('outbound/so_detail', ['title' => 'Detail SO', 'so' => $so]);
    }

    public function proses(int $soId)
    {
        $so = $this->soModel->find($soId);
        if (! $so) {
            return redirect()->to('/outbound')->with('error', 'SO tidak ditemukan.');
        }

        $existing = $this->pengeluaranModel->where('so_id', $soId)->first();
        if ($existing) {
            return redirect()->to('/outbound/proses/' . $soId . '/update/' . $existing['id']);
        }

        $pengeluaranId = $this->pengeluaranModel->insert([
            'no_keluar'      => $this->pengeluaranModel->generateNoKeluar(),
            'so_id'          => $soId,
            'tanggal_keluar' => date('Y-m-d'),
            'status_picking' => 'menunggu',
            'status_packing' => 'menunggu',
            'petugas_id'     => session()->get('user_id'),
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        $this->soModel->update($soId, ['status' => 'picking']);

        return redirect()->to('/outbound/proses/' . $soId . '/update/' . $pengeluaranId);
    }

    public function updateProses(int $soId, int $pengeluaranId)
    {
        $so = $this->soModel->getDetail($soId);
        $pengeluaran = $this->pengeluaranModel->find($pengeluaranId);

        if (! $so || ! $pengeluaran) {
            return redirect()->to('/outbound')->with('error', 'Data tidak ditemukan.');
        }

        return view('outbound/proses_form', [
            'title'       => 'Picking & Packing',
            'so'          => $so,
            'pengeluaran' => $pengeluaran,
        ]);
    }

    public function saveProses(int $soId, int $pengeluaranId)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $statusPicking = $this->request->getPost('status_picking');
        $statusPacking = $this->request->getPost('status_packing');

        $this->pengeluaranModel->update($pengeluaranId, [
            'status_picking' => $statusPicking,
            'status_packing' => $statusPacking,
            'kurir'          => $this->request->getPost('kurir'),
            'no_resi'        => $this->request->getPost('no_resi'),
            'tanggal_kirim'  => $this->request->getPost('tanggal_kirim') ?: null,
        ]);

        $soStatus = 'picking';
        if ($statusPacking === 'selesai' && $this->request->getPost('no_resi')) {
            $soStatus = 'dikirim';
        } elseif ($statusPacking === 'proses' || $statusPacking === 'selesai') {
            $soStatus = 'packing';
        } elseif ($statusPicking === 'proses' || $statusPicking === 'selesai') {
            $soStatus = 'picking';
        }

        if ($statusPicking === 'selesai' && $statusPacking === 'selesai' && $this->request->getPost('konfirmasi_keluar')) {
            $so = $this->soModel->getDetail($soId);
            foreach ($so['items'] as $item) {
                $qtyKeluar = $item['qty_pesan'] - $item['qty_dikeluarkan'];
                if ($qtyKeluar > 0) {
                    $barang = $this->barangModel->find($item['barang_id']);
                    if ($barang['jumlah_stok'] >= $qtyKeluar) {
                        $stokSebelum = $barang['jumlah_stok'];
                        $stokSesudah = $stokSebelum - $qtyKeluar;

                        $this->barangModel->update($item['barang_id'], ['jumlah_stok' => $stokSesudah]);
                        $db->table('so_items')->where('id', $item['id'])->update(['qty_dikeluarkan' => $item['qty_pesan']]);

                        $this->mutasiModel->catat([
                            'barang_id'      => $item['barang_id'],
                            'jenis'          => 'keluar',
                            'jumlah'         => $qtyKeluar,
                            'stok_sebelum'   => $stokSebelum,
                            'stok_sesudah'   => $stokSesudah,
                            'referensi_tipe' => 'pengeluaran',
                            'referensi_id'   => $pengeluaranId,
                            'petugas_id'     => session()->get('user_id'),
                            'keterangan'     => 'Pengeluaran barang - SO ' . $so['no_so'],
                        ]);
                    }
                }
            }
            $soStatus = 'selesai';
        }

        $this->soModel->update($soId, ['status' => $soStatus]);
        $db->transComplete();

        return redirect()->to('/outbound')->with('success', 'Status pengeluaran berhasil diperbarui!');
    }
}
