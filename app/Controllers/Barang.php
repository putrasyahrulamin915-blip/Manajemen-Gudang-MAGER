<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\KategoriModel;

class Barang extends BaseController
{
    protected BarangModel $barangModel;
    protected KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->barangModel   = new BarangModel();
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('cari');

        $builder = $this->barangModel
            ->select('barang.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = barang.kategori_id');

        if ($keyword) {
            $builder->groupStart()
                ->like('barang.nama_barang', $keyword)
                ->orLike('barang.kode_barang', $keyword)
                ->orLike('kategori.nama_kategori', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'   => 'Data Barang',
            'barang'  => $builder->orderBy('barang.id', 'DESC')->findAll(),
            'keyword' => $keyword,
        ];

        return view('barang/index', $data);
    }

    public function create()
    {
        $data = [
            'title'    => 'Tambah Barang',
            'kategori' => $this->kategoriModel->findAll(),
            'kode'     => $this->barangModel->generateKodeBarang(),
        ];

        return view('barang/form', $data);
    }

    public function store()
    {
        if ($error = $this->rejectZeroNumericFields([
            'Stok'        => $this->request->getPost('jumlah_stok'),
            'Harga beli'  => $this->request->getPost('harga_beli'),
            'Harga jual'  => $this->request->getPost('harga_jual'),
        ])) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $rules = [
            'kode_barang' => 'required|is_unique[barang.kode_barang]',
            'nama_barang' => 'required|min_length[3]',
            'kategori_id' => 'required|integer',
            'jumlah_stok' => 'required|integer|greater_than[0]',
            'satuan'      => 'required',
            'harga_beli'  => 'required|decimal|greater_than[0]',
            'harga_jual'  => 'required|decimal|greater_than[0]',
        ];

        $messages = [
            'jumlah_stok' => [
                'required'     => 'Stok wajib diisi.',
                'greater_than' => 'Stok tidak boleh 0. Minimum stok adalah 1.',
            ],
            'harga_beli' => [
                'required'     => 'Harga beli wajib diisi.',
                'greater_than' => 'Harga beli tidak boleh 0. Silakan isi ulang.',
            ],
            'harga_jual' => [
                'required'     => 'Harga jual wajib diisi.',
                'greater_than' => 'Harga jual tidak boleh 0. Silakan isi ulang.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->insert([
            'kode_barang'  => $this->request->getPost('kode_barang'),
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'jumlah_stok'  => $this->request->getPost('jumlah_stok'),
            'satuan'       => $this->request->getPost('satuan'),
            'harga_beli'   => $this->request->getPost('harga_beli'),
            'harga_jual'   => $this->request->getPost('harga_jual'),
            'lokasi_rak'   => $this->request->getPost('lokasi_rak'),
            'minimum_stok' => $this->request->getPost('minimum_stok') ?: 5,
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/barang')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $barang = $this->barangModel->find($id);

        if (! $barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Barang',
            'barang'   => $barang,
            'kategori' => $this->kategoriModel->findAll(),
        ];

        return view('barang/form', $data);
    }

    public function update(int $id)
    {
        $barang = $this->barangModel->find($id);

        if (! $barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        if ($error = $this->rejectZeroNumericFields([
            'Stok'        => $this->request->getPost('jumlah_stok'),
            'Harga beli'  => $this->request->getPost('harga_beli'),
            'Harga jual'  => $this->request->getPost('harga_jual'),
        ])) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $rules = [
            'kode_barang' => "required|is_unique[barang.kode_barang,id,{$id}]",
            'nama_barang' => 'required|min_length[3]',
            'kategori_id' => 'required|integer',
            'jumlah_stok' => 'required|integer|greater_than[0]',
            'satuan'      => 'required',
            'harga_beli'  => 'required|decimal|greater_than[0]',
            'harga_jual'  => 'required|decimal|greater_than[0]',
        ];

        $messages = [
            'jumlah_stok' => [
                'required'     => 'Stok wajib diisi.',
                'greater_than' => 'Stok tidak boleh 0. Minimum stok adalah 1.',
            ],
            'harga_beli' => [
                'required'     => 'Harga beli wajib diisi.',
                'greater_than' => 'Harga beli tidak boleh 0. Silakan isi ulang.',
            ],
            'harga_jual' => [
                'required'     => 'Harga jual wajib diisi.',
                'greater_than' => 'Harga jual tidak boleh 0. Silakan isi ulang.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->barangModel->update($id, [
            'kode_barang'  => $this->request->getPost('kode_barang'),
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'kategori_id'  => $this->request->getPost('kategori_id'),
            'jumlah_stok'  => $this->request->getPost('jumlah_stok'),
            'satuan'       => $this->request->getPost('satuan'),
            'harga_beli'   => $this->request->getPost('harga_beli'),
            'harga_jual'   => $this->request->getPost('harga_jual'),
            'lokasi_rak'   => $this->request->getPost('lokasi_rak'),
            'minimum_stok' => $this->request->getPost('minimum_stok') ?: 5,
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/barang')->with('success', 'Barang berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        if (! $this->barangModel->find($id)) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan.');
        }

        $this->barangModel->delete($id);

        return redirect()->to('/barang')->with('success', 'Barang berhasil dihapus!');
    }
}
