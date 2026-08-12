<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Article extends BaseController
{
    protected ArticleModel $articleModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->articleModel  = new ArticleModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Manajemen Artikel',
            'article' => $this->articleModel->withCategory(false)->orderBy('articles.id', 'DESC')->paginate(10, 'article'),
            'pager'   => $this->articleModel->pager,
        ];

        return view('admin/article/index', $data);
    }

    public function create()
    {
        $data = [
            'title'    => 'Tambah Artikel',
            'category' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('admin/article/create', $data);
    }

    public function store()
    {
        $rules = [
            'title'            => 'required|min_length[10]|max_length[255]',
            'category_id'      => 'required|is_natural_no_zero',
            'posted_by_alias'  => 'required|min_length[3]|max_length[100]',
            'intro'            => 'permit_empty|min_length[20]',
            'content'          => 'required|min_length[20]',
            'publish'          => 'required|in_list[0,1]',
            'publish_time'     => 'required|valid_date',
            'cover'            => 'uploaded[cover]|max_size[cover,5120]|is_image[cover]|mime_in[cover,image/jpg,image/jpeg,image/png,image/webp]',
            'banner'           => 'permit_empty|max_size[banner,5120]|is_image[banner]|mime_in[banner,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        $messages = [
            'title' => [
                'required'   => 'Judul artikel wajib diisi.',
                'min_length' => 'Judul artikel minimal 10 karakter.',
            ],
            'category_id' => [
                'required'           => 'Kategori wajib dipilih.',
                'is_natural_no_zero' => 'Kategori yang dipilih tidak valid.',
            ],
            'posted_by_alias' => [
                'required'   => 'Nama penulis wajib diisi.',
                'min_length' => 'Nama penulis minimal 3 karakter.',
            ],
            'content' => [
                'required'   => 'Isi artikel wajib diisi.',
                'min_length' => 'Isi artikel terlalu pendek.',
            ],
            'publish_time' => [
                'required'   => 'Tanggal publikasi wajib diisi.',
                'valid_date' => 'Format tanggal publikasi tidak valid.',
            ],
            'cover' => [
                'uploaded' => 'Gambar cover wajib diunggah.',
                'max_size' => 'Ukuran cover maksimal 5MB.',
                'is_image' => 'File cover harus berupa gambar.',
                'mime_in'  => 'Format cover harus jpg, jpeg, png, atau webp.',
            ],
            'banner' => [
                'max_size' => 'Ukuran banner maksimal 5MB.',
                'is_image' => 'File banner harus berupa gambar.',
                'mime_in'  => 'Format banner harus jpg, jpeg, png, atau webp.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $coverFile = $this->request->getFile('cover');
        $coverName = $coverFile->getRandomName();
        $coverFile->move(FCPATH . 'uploads/article', $coverName);

        $bannerName = null;
        $bannerFile = $this->request->getFile('banner');
        if ($bannerFile && $bannerFile->isValid() && ! $bannerFile->hasMoved()) {
            $bannerName = $bannerFile->getRandomName();
            $bannerFile->move(FCPATH . 'uploads/article', $bannerName);
        }

        $title = $this->request->getPost('title');

        $this->articleModel->skipValidation(true)->insert([
            'title'            => $title,
            'slug'             => $this->buildUniqueSlug($title),
            'category_id'      => $this->request->getPost('category_id'),
            'intro'            => $this->request->getPost('intro'),
            'content'          => $this->request->getPost('content'),
            'posted_by_alias'  => $this->request->getPost('posted_by_alias'),
            'cover'            => $coverName,
            'banner'           => $bannerName,
            'publish'          => $this->request->getPost('publish'),
            'publish_time'     => $this->request->getPost('publish_time'),
        ]);

        return redirect()->to('/admin/article')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            throw new PageNotFoundException('Artikel tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Artikel',
            'article'  => $article,
            'category' => $this->categoryModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('admin/article/edit', $data);
    }

    public function update(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            throw new PageNotFoundException('Artikel tidak ditemukan.');
        }

        $rules = [
            'title'            => 'required|min_length[10]|max_length[255]',
            'category_id'      => 'required|is_natural_no_zero',
            'posted_by_alias'  => 'required|min_length[3]|max_length[100]',
            'intro'            => 'permit_empty|min_length[20]',
            'content'          => 'required|min_length[20]',
            'publish'          => 'required|in_list[0,1]',
            'publish_time'     => 'required|valid_date',
            'cover'            => 'permit_empty|max_size[cover,5120]|is_image[cover]|mime_in[cover,image/jpg,image/jpeg,image/png,image/webp]',
            'banner'           => 'permit_empty|max_size[banner,5120]|is_image[banner]|mime_in[banner,image/jpg,image/jpeg,image/png,image/webp]',
        ];

        $messages = [
            'title' => [
                'required'   => 'Judul artikel wajib diisi.',
                'min_length' => 'Judul artikel minimal 10 karakter.',
            ],
            'category_id' => [
                'required'           => 'Kategori wajib dipilih.',
                'is_natural_no_zero' => 'Kategori yang dipilih tidak valid.',
            ],
            'posted_by_alias' => [
                'required'   => 'Nama penulis wajib diisi.',
                'min_length' => 'Nama penulis minimal 3 karakter.',
            ],
            'content' => [
                'required' => 'Isi artikel wajib diisi.',
            ],
            'publish_time' => [
                'required' => 'Tanggal publikasi wajib diisi.',
            ],
            'cover' => [
                'max_size' => 'Ukuran cover maksimal 5MB.',
                'is_image' => 'File cover harus berupa gambar.',
                'mime_in'  => 'Format cover harus jpg, jpeg, png, atau webp.',
            ],
            'banner' => [
                'max_size' => 'Ukuran banner maksimal 5MB.',
                'is_image' => 'File banner harus berupa gambar.',
                'mime_in'  => 'Format banner harus jpg, jpeg, png, atau webp.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title = $this->request->getPost('title');
        $data  = [
            'title'            => $title,
            'category_id'      => $this->request->getPost('category_id'),
            'intro'            => $this->request->getPost('intro'),
            'content'          => $this->request->getPost('content'),
            'posted_by_alias'  => $this->request->getPost('posted_by_alias'),
            'publish'          => $this->request->getPost('publish'),
            'publish_time'     => $this->request->getPost('publish_time'),
        ];

        if ($title !== $article['title']) {
            $data['slug'] = $this->buildUniqueSlug($title, $id);
        }

        $coverFile = $this->request->getFile('cover');
        if ($coverFile && $coverFile->isValid() && ! $coverFile->hasMoved()) {
            $coverName = $coverFile->getRandomName();
            $coverFile->move(FCPATH . 'uploads/article', $coverName);
            $data['cover'] = $coverName;

            $oldCover = FCPATH . 'uploads/article/' . $article['cover'];
            if ($article['cover'] && is_file($oldCover)) {
                unlink($oldCover);
            }
        }

        $bannerFile = $this->request->getFile('banner');
        if ($bannerFile && $bannerFile->isValid() && ! $bannerFile->hasMoved()) {
            $bannerName = $bannerFile->getRandomName();
            $bannerFile->move(FCPATH . 'uploads/article', $bannerName);
            $data['banner'] = $bannerName;

            $oldBanner = FCPATH . 'uploads/article/' . $article['banner'];
            if ($article['banner'] && is_file($oldBanner)) {
                unlink($oldBanner);
            }
        }

        $this->articleModel->skipValidation(true)->update($id, $data);

        return redirect()->to('/admin/article')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $article = $this->articleModel->find($id);

        if (!$article) {
            throw new PageNotFoundException('Artikel tidak ditemukan.');
        }

        $cover = FCPATH . 'uploads/article/' . $article['cover'];
        if ($article['cover'] && is_file($cover)) {
            unlink($cover);
        }

        $banner = FCPATH . 'uploads/article/' . $article['banner'];
        if ($article['banner'] && is_file($banner)) {
            unlink($banner);
        }

        $this->articleModel->delete($id);

        return redirect()->to('/admin/article')->with('success', 'Artikel berhasil dihapus.');
    }

    private function buildUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = url_title($title, '-', true);
        $slug     = $baseSlug;
        $counter  = 1;

        while (true) {
            $builder = $this->articleModel->where('slug', $slug);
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
