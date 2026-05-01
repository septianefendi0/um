<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PromotionModel;

class Promotions extends BaseController
{
    protected $promotionModel;

    public function __construct()
    {
        $this->promotionModel = new PromotionModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Promosi',
            'promotions' => $this->promotionModel->findAll()
        ];
        return view('admin/promotions/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Promosi',
        ];
        return view('admin/promotions/create', $data);
    }

    public function store()
    {
        $rules = [
            'title' => 'required',
            'end_date' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Judul dan Batas Waktu wajib diisi.');
        }

        $files = $this->request->getFileMultiple('images');
        
        if (!$files || count($files) == 0 || !$files[0]->isValid()) {
             return redirect()->back()->withInput()->with('error', 'Minimal satu gambar harus diunggah.');
        }

        $count = 0;
        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                // Validate individual file
                if ($file->getSize() > 2048 * 1024) continue;
                if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/jpg'])) continue;

                $imageName = $file->getRandomName();
                $file->move('uploads/promotions', $imageName);
                
                $this->promotionModel->save([
                    'title' => $this->request->getPost('title'),
                    'end_date' => $this->request->getPost('end_date'),
                    'image' => $imageName
                ]);
                $count++;
            }
        }

        if ($count == 0) {
            return redirect()->back()->withInput()->with('error', 'Tidak ada gambar valid yang diunggah.');
        }

        return redirect()->to(base_url('admin/promotions'))->with('success', $count . ' Data Promosi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Promosi',
            'promotion' => $this->promotionModel->find($id)
        ];
        return view('admin/promotions/edit', $data);
    }

    public function update($id)
    {
        $promotion = $this->promotionModel->find($id);
        
        $rules = [
            'title' => 'required',
            'end_date' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Judul dan Batas Waktu wajib diisi.');
        }

        $fileImage = $this->request->getFile('image');
        if ($fileImage->getError() == 4) {
            $imageName = $promotion['image'];
        } else {
            $imageName = $fileImage->getRandomName();
            // Delete old image
            if (file_exists('uploads/promotions/' . $promotion['image'])) {
                unlink('uploads/promotions/' . $promotion['image']);
            }
            $fileImage->move('uploads/promotions', $imageName);
        }

        $this->promotionModel->update($id, [
            'title' => $this->request->getPost('title'),
            'end_date' => $this->request->getPost('end_date'),
            'image' => $imageName
        ]);

        return redirect()->to(base_url('admin/promotions'))->with('success', 'Data Promosi berhasil diubah.');
    }

    public function delete($id)
    {
        $promotion = $this->promotionModel->find($id);
        
        // Delete image file
        if ($promotion['image'] && file_exists('uploads/promotions/' . $promotion['image'])) {
            unlink('uploads/promotions/' . $promotion['image']);
        }

        $this->promotionModel->delete($id);
        return redirect()->to(base_url('admin/promotions'))->with('success', 'Data Promosi berhasil dihapus.');
    }
}
