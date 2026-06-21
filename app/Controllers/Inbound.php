<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\MutasiModel;
use App\Models\PenerimaanModel;
use App\Models\PurchaseOrderModel;

class Inbound extends BaseController
{
    protected PurchaseOrderModel $poModel;
    protected PenerimaanModel $penerimaanModel;
    protected BarangModel $barangModel;
    protected MutasiModel $mutasiModel;

    public function __construct()
    {
        $this->poModel          = new PurchaseOrderModel();
        $this->penerimaanModel  = new PenerimaanModel();
        $this->barangModel      = new BarangModel();
        $this->mutasiModel      = new MutasiModel();
    }

    public function index()
    {
        return view('inbound/index', [
            'title'      => 'Barang Masuk (Inbound)',
            'po_list'    => $this->poModel->getWithDetails(),
            'penerimaan' => $this->penerimaanModel->getAll(),
        ]);
    }

    public function poCreate()
    {
        if (! is_admin()) {
            return redirect()->to('/inbound')->with('error', 'Hanya Admin yang dapat membuat PO.');
        }

        return view('inbound/po_form', [
            'title'  => 'Buat Purchase Order',
            'no_po'  => $this->poModel->generateNoPo(),
            'barang' => $this->barangModel->getWithKategori(),
        ]);
    }

    public function poStore()
    {
        if (! is_admin()) {
            return redirect()->to('/inbound')->with('error', 'Akses ditolak.');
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

        $poId = $this->poModel->insert([
            'no_po'      => $this->request->getPost('no_po'),
            'supplier'   => $this->request->getPost('supplier'),
            'tanggal_po' => $this->request->getPost('tanggal_po'),
            'status'     => 'menunggu',
            'catatan'    => $this->request->getPost('catatan'),
            'created_by' => session()->get('user_id'),
        ]);

        foreach ($barangIds as $i => $barangId) {
            if ($barangId) {
                $db->table('po_items')->insert([
                    'po_id'        => $poId,
                    'barang_id'    => $barangId,
                    'qty_pesan'    => (int) $qtyPesan[$i],
                    'qty_diterima' => 0,
                ]);
            }
        }

        $db->transComplete();

        return redirect()->to('/inbound')->with('success', 'Purchase Order berhasil dibuat!');
    }

    public function poDetail(int $id)
    {
        $po = $this->poModel->getDetail($id);
        if (! $po) {
            return redirect()->to('/inbound')->with('error', 'PO tidak ditemukan.');
        }

        return view('inbound/po_detail', ['title' => 'Detail PO', 'po' => $po]);
    }

    public function terimaForm(int $poId)
    {
        $po = $this->poModel->getDetail($poId);
        if (! $po) {
            return redirect()->to('/inbound')->with('error', 'PO tidak ditemukan.');
        }

        return view('inbound/terima_form', [
            'title'     => 'Penerimaan Barang',
            'po'        => $po,
            'no_terima' => $this->penerimaanModel->generateNoTerima(),
        ]);
    }

    public function terimaStore()
    {
        $barangIds = $this->request->getPost('barang_id') ?? [];
        $jumlah    = $this->request->getPost('jumlah') ?? [];
        $kualitas  = $this->request->getPost('kualitas') ?? [];

        $qtyToValidate = [];
        foreach ($barangIds as $i => $barangId) {
            if ($barangId) {
                $qtyToValidate[] = $jumlah[$i] ?? '';
            }
        }

        if ($qtyError = $this->validateQtyValues($qtyToValidate)) {
            return redirect()->back()->withInput()->with('error', $qtyError);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $poId = $this->request->getPost('po_id');
        $penerimaanId = $this->penerimaanModel->insert([
            'no_terima'      => $this->request->getPost('no_terima'),
            'po_id'          => $poId,
            'tanggal_terima' => $this->request->getPost('tanggal_terima'),
            'status_qc'      => $this->request->getPost('status_qc'),
            'catatan_qc'     => $this->request->getPost('catatan_qc'),
            'petugas_id'     => session()->get('user_id'),
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        foreach ($barangIds as $i => $barangId) {
            $qty = (int) ($jumlah[$i] ?? 0);
            if ($barangId) {
                $db->table('penerimaan_items')->insert([
                    'penerimaan_id' => $penerimaanId,
                    'barang_id'     => $barangId,
                    'jumlah'        => $qty,
                    'kualitas'      => $kualitas[$i] ?? 'baik',
                ]);

                if (($kualitas[$i] ?? 'baik') === 'baik') {
                    $barang = $this->barangModel->find($barangId);
                    $stokSebelum = $barang['jumlah_stok'];
                    $stokSesudah = $stokSebelum + $qty;

                    $this->barangModel->update($barangId, ['jumlah_stok' => $stokSesudah]);

                    $poItem = $db->table('po_items')
                        ->where('po_id', $poId)
                        ->where('barang_id', $barangId)
                        ->get()->getRowArray();

                    if ($poItem) {
                        $db->table('po_items')
                            ->where('id', $poItem['id'])
                            ->update(['qty_diterima' => $poItem['qty_diterima'] + $qty]);
                    }

                    $this->mutasiModel->catat([
                        'barang_id'      => $barangId,
                        'jenis'          => 'masuk',
                        'jumlah'         => $qty,
                        'stok_sebelum'   => $stokSebelum,
                        'stok_sesudah'   => $stokSesudah,
                        'referensi_tipe' => 'penerimaan',
                        'referensi_id'   => $penerimaanId,
                        'petugas_id'     => session()->get('user_id'),
                        'keterangan'     => 'Penerimaan barang dari supplier - ' . $this->request->getPost('no_terima'),
                    ]);
                }
            }
        }

        $this->poModel->updateStatus((int) $poId);
        $db->transComplete();

        return redirect()->to('/inbound')->with('success', 'Penerimaan barang berhasil dicatat!');
    }
}
