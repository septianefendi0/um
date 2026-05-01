<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        if (session()->get('role') == 'seller') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak');
        }
        $data['users'] = $this->userModel->orderBy('created_at', 'DESC')->findAll();
        return view('admin/users/index', $data);
    }

    public function create()
    {
        if (session()->get('role') == 'seller') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak');
        }
        $brandModel = new \App\Models\BrandModel();
        $data['brands'] = $brandModel->findAll();
        return view('admin/users/create', $data);
    }

    public function store()
    {
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => $password,
            'phone'    => $this->request->getPost('phone'),
            'address'  => $this->request->getPost('address'),
            'role'     => $this->request->getPost('role'),
            'brand_id' => $this->request->getPost('brand_id') ?: null,
        ];
        
        try {
            $this->userModel->insert($data);
            return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan pengguna (kemungkinan email ganda)');
        }
    }

    public function edit($id)
    {
        if (session()->get('role') == 'seller') {
            return redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak');
        }
        $data['user'] = $this->userModel->find($id);
        if (!$data['user']) {
            return redirect()->to('/admin/users')->with('error', 'Pengguna tidak ditemukan');
        }
        $brandModel = new \App\Models\BrandModel();
        $data['brands'] = $brandModel->findAll();
        return view('admin/users/edit', $data);
    }

    public function update($id)
    {
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'address'  => $this->request->getPost('address'),
            'role'     => $this->request->getPost('role'),
            'brand_id' => $this->request->getPost('brand_id') ?: null,
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        try {
            $this->userModel->update($id, $data);
            return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui pengguna (kemungkinan email ganda)');
        }
    }

    public function editRole($id)
    {
        $role = $this->request->getPost('role');
        $this->userModel->update($id, ['role' => $role]);
        return redirect()->to('/admin/users')->with('success', 'Role pengguna berhasil diperbarui');
    }

    public function delete($id)
    {
        if ($id == session()->get('id')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak dapat menghapus akun Anda sendiri');
        }

        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus');
    }
}
