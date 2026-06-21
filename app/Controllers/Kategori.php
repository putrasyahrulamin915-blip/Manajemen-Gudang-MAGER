<?php

namespace App\Controllers;

use App\Models\KategoriModel;

class Kategori extends BaseController
{
    protected KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Kategori Barang',
            'kategori' => $this->kategoriModel->getWithBarangCount(),
        ];

        return view('kategori/index', $data);
    }

    public function create()
    {
        return view('kategori/form', ['title' => 'Tambah Kategori']);
    }

    public function store()
    {
        $rules = [
            'nama_kategori' => 'required|min_length[2]|is_unique[kategori.nama_kategori]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->insert([
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (! $kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('kategori/form', [
            'title'    => 'Edit Kategori',
            'kategori' => $kategori,
        ]);
    }

    public function update(int $id)
    {
        $kategori = $this->kategoriModel->find($id);

        if (! $kategori) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $rules = [
            'nama_kategori' => "required|min_length[2]|is_unique[kategori.nama_kategori,id,{$id}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('nama_kategori'),
            'deskripsi'     => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        if (! $this->kategoriModel->find($id)) {
            return redirect()->to('/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        $this->kategoriModel->delete($id);

        return redirect()->to('/kategori')->with('success', 'Kategori berhasil dihapus!');
    }
}
