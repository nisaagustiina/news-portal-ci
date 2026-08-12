<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'title',
        'slug',
        'category_id',
        'intro',
        'content',
        'posted_by_alias',
        'cover',
        'banner',
        'publish',
        'publish_time',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'title'             => 'required|min_length[10]|max_length[255]',
        'slug'              => 'permit_empty|max_length[255]|is_unique[articles.slug,id,{id}]',
        'category_id'       => 'required|is_natural_no_zero',
        'posted_by_alias'   => 'required|min_length[3]|max_length[100]',
        'intro'             => 'permit_empty|min_length[20]',
        'content'           => 'required|min_length[20]',
        'publish'           => 'required|in_list[0,1]',
        'publish_time'      => 'required|valid_date',
    ];

    protected $validationMessages = [
        'title' => [
            'required'   => 'Judul artikel wajib diisi.',
            'min_length' => 'Judul artikel minimal 10 karakter.',
        ],
        'category_id' => [
            'required'            => 'Kategori wajib dipilih.',
            'is_natural_no_zero'  => 'Kategori yang dipilih tidak valid.',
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
    ];
    protected $skipValidation = false;

    public function getLatestArticle(?int $limit = null)
    {
        $builder = $this->select('articles.*, categories.name as category_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->where('publish', 1)
            ->orderBy('articles.publish_time', 'DESC')
            ->orderBy('articles.id', 'DESC');

        if ($limit !== null) {
            $builder = $builder->limit($limit);
        }

        return $builder->findAll();
    }

    public function getArticleBySlug(string $slug)
    {
        return $this->select('articles.*, categories.name as category_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->where('articles.slug', $slug)
            ->first();
    }

    public function getArticleById(int $id)
    {
        return $this->select('articles.*, categories.name as category_name')
            ->join('categories', 'categories.id = articles.category_id')
            ->where('articles.id', $id)
            ->first();
    }

    public function withCategory(bool $publishedOnly = true)
    {
        $builder = $this->select('articles.*, categories.name as category_name')
            ->join('categories', 'categories.id = articles.category_id');

        if ($publishedOnly) {
            $builder = $builder->where('publish', 1);
        }

        return $builder->orderBy('articles.publish_time', 'DESC')
            ->orderBy('articles.id', 'DESC');
    }

    public function searchArticle(string $keyword, $builder = null)
    {
        $builder = $builder ?? $this->withCategory();

        return $builder->groupStart()
            ->like('articles.title', $keyword)
            ->orLike('articles.intro', $keyword)
            ->orLike('articles.content', $keyword)
            ->groupEnd();
    }
}
