<?php

namespace App\Controllers;

use App\Models\ArticleModel;

class Home extends BaseController
{
    public function index(): string
    {
        $article = new ArticleModel();

        $data = [
            'title'         => 'Home',
            'latestArticle' => $article->getLatestArticle(6),
        ];

        return view('home/index', $data);
    }
    public function about()
    {
        return view('home/about', ['title' => 'About Us']);
    }
}
