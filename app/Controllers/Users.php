<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('users/index', [
            'title' => 'Manajemen Pengguna',
            'users' => $this->userModel->findAll(),
        ]);
    }

    public function create()
    {
        return view('users/form', ['title' => 'Tambah Pengguna']);
    }

    public function store()
    {
        $rules = [
            'nama'     => 'required|min_length[3]',
            'username' => 'required|is_unique[users.username]|min_length[3]',
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
            'role'     => 'required|in_list[admin,operator]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama'      => $this->request->getPost('nama'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $this->request->getPost('role'),
            'is_active' => 1,
        ]);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function edit(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('users/form', ['title' => 'Edit Pengguna', 'user' => $user]);
    }

    public function update(int $id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/users')->with('error', 'Pengguna tidak ditemukan.');
        }

        $rules = [
            'nama'     => 'required|min_length[3]',
            'username' => "required|is_unique[users.username,id,{$id}]",
            'email'    => 'required|valid_email',
            'role'     => 'required|in_list[admin,operator]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'role'     => $this->request->getPost('role'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil diperbarui!');
    }

    public function delete(int $id)
    {
        if ($id == session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $this->userModel->delete($id);

        return redirect()->to('/users')->with('success', 'Pengguna berhasil dihapus!');
    }
}
