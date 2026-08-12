<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $articleModel  = new ArticleModel();
        $categoryModel = new CategoryModel();

        $data = [
            'title'          => 'Dashboard',
            'articleCount'   => $articleModel->countAll(),
            'categoryCount'  => $categoryModel->countAll(),
            'latestArticles' => $articleModel->withCategory()->orderBy('articles.id', 'DESC')->findAll(5),
        ];

        if (session()->get('role') === 'webdev') {
            $data['userCount'] = (new UserModel())->countAll();
        }

        return view('admin/dashboard', $data);
    }
}
