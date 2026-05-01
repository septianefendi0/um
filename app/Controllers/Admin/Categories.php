<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data['categories'] = $this->categoryModel->findAll();
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $rules = [
            'name' => 'required',
            'slug' => 'required|is_unique[categories.slug]',
            'image' => 'uploaded[image]|max_size[image,1024]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageFile = $this->request->getFile('image');
        $imageName = $imageFile->getRandomName();
        $imageFile->move('uploads/categories', $imageName);

        $this->categoryModel->save([
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug'),
            'icon' => $this->request->getPost('icon'),
            'image' => $imageName,
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['category'] = $this->categoryModel->find($id);
        if (empty($data['category'])) return redirect()->to('/admin/categories');
        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        
        $rules = [
            'name' => 'required',
            'slug' => "required|is_unique[categories.slug,id,$id]",
            'image' => 'max_size[image,1024]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'slug' => $this->request->getPost('slug'),
            'icon' => $this->request->getPost('icon'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0
        ];

        $imageFile = $this->request->getFile('image');
        if ($imageFile->isValid() && !$imageFile->hasMoved()) {
            // Delete old image
            if ($category['image'] && file_exists('uploads/categories/' . $category['image'])) {
                unlink('uploads/categories/' . $category['image']);
            }
            
            $imageName = $imageFile->getRandomName();
            $imageFile->move('uploads/categories', $imageName);
            $data['image'] = $imageName;
        }

        $this->categoryModel->update($id, $data);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function delete($id)
    {
        $category = $this->categoryModel->find($id);
        if ($category) {
            if ($category['image'] && file_exists('uploads/categories/' . $category['image'])) {
                unlink('uploads/categories/' . $category['image']);
            }
            $this->categoryModel->delete($id);
        }
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus');
    }
}
