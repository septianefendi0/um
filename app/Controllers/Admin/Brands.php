<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;

class Brands extends BaseController
{
    protected $brandModel;

    public function __construct()
    {
        $this->brandModel = new BrandModel();
    }

    public function index()
    {
        if (session()->get('role') == 'seller') {
            $brandId = session()->get('brand_id');
            $data['brands'] = $this->brandModel->where('id', $brandId)->findAll();
        } else {
            $data['brands'] = $this->brandModel->findAll();
        }
        $data['title'] = 'Manajemen Toko';
        return view('admin/brands/index', $data);
    }

    public function create()
    {
        if (session()->get('role') == 'seller') {
            return redirect()->to('/admin/brands')->with('error', 'Akses ditolak');
        }
        $data['title'] = 'Tambah Brand';
        return view('admin/brands/create', $data);
    }

    public function store()
    {
        if (session()->get('role') == 'seller') {
            return redirect()->to('/admin/brands')->with('error', 'Akses ditolak');
        }
        $rules = [
            'name' => 'required',
            'slug' => 'required|is_unique[brands.slug]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->brandModel->save([
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug')
        ]);

        return redirect()->to('/admin/brands')->with('success', 'Brand berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (session()->get('role') == 'seller' && $id != session()->get('brand_id')) {
            return redirect()->to('/admin/brands')->with('error', 'Akses ditolak');
        }
        $data['brand'] = $this->brandModel->find($id);
        if (empty($data['brand'])) return redirect()->to('/admin/brands');
        $data['title'] = 'Edit Brand';
        return view('admin/brands/edit', $data);
    }

    public function update($id)
    {
        if (session()->get('role') == 'seller' && $id != session()->get('brand_id')) {
            return redirect()->to('/admin/brands')->with('error', 'Akses ditolak');
        }
        $rules = [
            'name' => 'required',
            'slug' => "required|is_unique[brands.slug,id,$id]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->brandModel->update($id, [
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug')
        ]);

        return redirect()->to('/admin/brands')->with('success', 'Brand berhasil diperbarui');
    }

    public function delete($id)
    {
        if (session()->get('role') == 'seller') {
            return redirect()->to('/admin/brands')->with('error', 'Akses ditolak');
        }
        $this->brandModel->delete($id);
        return redirect()->to('/admin/brands')->with('success', 'Brand berhasil dihapus');
    }
}
