<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Category extends BaseController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Manajemen Kategori',
            'category' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('admin/category/index', $data);
    }

    public function create()
    {
        return view('admin/category/create', ['title' => 'Tambah Kategori']);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');

        $this->categoryModel->insert([
            'name' => $name,
            'slug' => $this->buildUniqueSlug($name),
        ]);

        return redirect()->to('/admin/category')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw new PageNotFoundException('Kategori tidak ditemukan.');
        }

        return view('admin/category/edit', ['title' => 'Edit Kategori', 'category' => $category]);
    }

    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw new PageNotFoundException('Kategori tidak ditemukan.');
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $data = ['name' => $name];

        if ($name !== $category['name']) {
            $data['slug'] = $this->buildUniqueSlug($name, $id);
        }

        $this->categoryModel->update($id, $data);

        return redirect()->to('/admin/category')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw new PageNotFoundException('Kategori tidak ditemukan.');
        }

        try {
            $this->categoryModel->delete($id);
        } catch (\CodeIgniter\Database\Exceptions\DatabaseException $e) {
            return redirect()->to('/admin/category')->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh artikel.');
        }

        return redirect()->to('/admin/category')->with('success', 'Kategori berhasil dihapus.');
    }

    private function buildUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = url_title($name, '-', true);
        $slug     = $baseSlug;
        $counter  = 1;

        while (true) {
            $builder = $this->categoryModel->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder = $builder->where('id !=', $ignoreId);
            }

            if (!$builder->first()) {
                break;
            }

            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
