<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('article', 'Article::index');
$routes->get('article/(:segment)', 'Article::detail/$1');

// Auth
$routes->get('login', 'Auth::loginForm');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Backend
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminauth'], static function (RouteCollection $routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('dashboard', 'Dashboard::index');

    $routes->get('article', 'Article::index');
    $routes->get('article/add', 'Article::create');
    $routes->post('article', 'Article::store');
    $routes->get('article/(:num)/edit', 'Article::edit/$1');
    $routes->post('article/(:num)', 'Article::update/$1');
    $routes->post('article/(:num)/delete', 'Article::delete/$1');

    $routes->get('category', 'Category::index');
    $routes->get('category/add', 'Category::create');
    $routes->post('category', 'Category::store');
    $routes->get('category/(:num)/edit', 'Category::edit/$1');
    $routes->post('category/(:num)', 'Category::update/$1');
    $routes->post('category/(:num)/delete', 'Category::delete/$1');

    $routes->group('user', ['filter' => 'webdev'], static function (RouteCollection $routes) {
        $routes->get('/', 'User::index');
        $routes->get('add', 'User::create');
        $routes->post('/', 'User::store');
        $routes->get('(:num)/edit', 'User::edit/$1');
        $routes->post('(:num)', 'User::update/$1');
        $routes->post('(:num)/delete', 'User::delete/$1');
    });
});
