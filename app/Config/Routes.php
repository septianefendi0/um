<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Auth routes
$routes->get('/login', 'Auth::index');
$routes->post('/login/auth', 'Auth::login');
$routes->get('/logout', 'Auth::logout');

// Frontend — Product routes
$routes->get('products', 'Product::index');
$routes->get('product/(:segment)', 'Product::detail/$1');
$routes->get('promotions', 'Promotion::index');

// Frontend — Cart routes
$routes->get('cart', 'Cart::index');
$routes->post('cart/add', 'Cart::add');
$routes->post('cart/update_qty/(:num)', 'Cart::updateQty/$1');
$routes->post('cart/remove/(:num)', 'Cart::remove/$1');

// Admin routes
$routes->group('admin', ['filter' => 'admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    
    // Categories CRUD
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('categories/create', 'Admin\Categories::create');
    $routes->post('categories/store', 'Admin\Categories::store');
    $routes->get('categories/edit/(:num)', 'Admin\Categories::edit/$1');
    $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
    $routes->post('categories/delete/(:num)', 'Admin\Categories::delete/$1');

    // Brands CRUD
    $routes->get('brands', 'Admin\Brands::index');
    $routes->get('brands/create', 'Admin\Brands::create');
    $routes->post('brands/store', 'Admin\Brands::store');
    $routes->get('brands/edit/(:num)', 'Admin\Brands::edit/$1');
    $routes->post('brands/update/(:num)', 'Admin\Brands::update/$1');
    $routes->post('brands/delete/(:num)', 'Admin\Brands::delete/$1');

    // Products CRUD
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/create', 'Admin\Products::create');
    $routes->post('products/store', 'Admin\Products::store');
    $routes->get('products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Products::update/$1');
    $routes->post('products/delete/(:num)', 'Admin\Products::delete/$1');
    
    // Import/Export Products
    $routes->get('products/export_format', 'Admin\Products::export_format');
    $routes->get('products/export', 'Admin\Products::export');
    $routes->post('products/import', 'Admin\Products::import');

    // Orders Management
    $routes->get('orders', 'Admin\Orders::index');
    $routes->get('orders/detail/(:num)', 'Admin\Orders::detail/$1');
    $routes->post('orders/update_status/(:num)', 'Admin\Orders::updateStatus/$1');

    // Users Management
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users/store', 'Admin\Users::store');
    $routes->get('users/edit/(:num)', 'Admin\Users::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\Users::update/$1');
    $routes->post('users/edit_role/(:num)', 'Admin\Users::editRole/$1');
    $routes->post('users/delete/(:num)', 'Admin\Users::delete/$1');

    // Promotions Management
    $routes->get('promotions', 'Admin\Promotions::index');
    $routes->get('promotions/create', 'Admin\Promotions::create');
    $routes->post('promotions/store', 'Admin\Promotions::store');
    $routes->get('promotions/edit/(:num)', 'Admin\Promotions::edit/$1');
    $routes->post('promotions/update/(:num)', 'Admin\Promotions::update/$1');
    $routes->post('promotions/delete/(:num)', 'Admin\Promotions::delete/$1');
});
