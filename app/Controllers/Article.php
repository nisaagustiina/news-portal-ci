<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Article extends BaseController
{
    protected ArticleModel $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
    }

    public function index()
    {
        $categoryId = $this->request->getGet('category');
        $keyword    = $this->request->getGet('keyword');

        $builder = $this->articleModel->withCategory();

        if (!empty($categoryId)) {
            $builder = $builder->where('articles.category_id', $categoryId);
        }

        if (!empty($keyword)) {
            $builder = $this->articleModel->searchArticle($keyword, $builder);
        }

        $article = $builder->paginate(6, 'article');

        $data = [
            'title'    => 'Article',
            'article'  => $article,
            'pager'    => $this->articleModel->pager,
            'category' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'keyword'  => $keyword,
        ];

        return view('article/index', $data);
    }

    public function detail(string $slug)
    {
        $article = $this->articleModel->getArticleBySlug($slug);

        if (!$article || !$article['publish']) {
            throw new PageNotFoundException('Article is not found.');
        }

        return view('article/detail', [
            'title'   => $article['title'],
            'article' => $article,
        ]);
    }
}
