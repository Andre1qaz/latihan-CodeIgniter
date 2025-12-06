<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// ROUTE PUBLIK (Tidak perlu login)
// ==========================================
$routes->get('/', 'Home::index');

// Route untuk Auth (dengan login throttle)
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin', ['filter' => 'login_throttle']);
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::doRegister', ['filter' => 'login_throttle']);

// ==========================================
// ROUTE YANG MEMERLUKAN LOGIN
// Menggunakan filter 'auth'
// ==========================================
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/profile', 'User::profile');
    $routes->post('/profile/update', 'User::updateProfile');
    $routes->get('/logout', 'Auth::logout');
});

// ==========================================
// ROUTE KHUSUS ADMIN
// Menggunakan filter 'auth' dan 'role:admin'
// ==========================================
$routes->group('admin', ['filter' => 'auth', 'filter' => 'role:admin'], function($routes) {
    $routes->get('/', 'Admin::index');
    $routes->get('dashboard', 'Admin::dashboard');
    
    // User Management
    $routes->get('users', 'Admin::users');
    $routes->get('users/create', 'Admin::createUser');
    $routes->post('users/store', 'Admin::storeUser');
    $routes->get('users/edit/(:num)', 'Admin::editUser/$1');
    $routes->post('users/update/(:num)', 'Admin::updateUser/$1');
    $routes->post('users/delete/(:num)', 'Admin::deleteUser/$1');
    
    // Settings
    $routes->get('settings', 'Admin::settings');
    $routes->post('settings/update', 'Admin::updateSettings');
});

// ==========================================
// ROUTE UNTUK ADMIN DAN MODERATOR
// Menggunakan filter 'auth' dan 'role:admin,moderator'
// ==========================================
$routes->group('manage', ['filter' => 'auth', 'filter' => 'role:admin,moderator'], function($routes) {
    $routes->get('posts', 'Manage::posts');
    $routes->get('posts/pending', 'Manage::pendingPosts');
    $routes->post('posts/approve/(:num)', 'Manage::approvePost/$1');
    $routes->post('posts/reject/(:num)', 'Manage::rejectPost/$1');
    $routes->post('posts/delete/(:num)', 'Manage::deletePost/$1');
});

// ==========================================
// API ROUTES (dengan rate limiting)
// Menggunakan filter 'throttle'
// ==========================================
$routes->group('api', ['filter' => 'throttle'], function($routes) {
    // Public API
    $routes->get('products', 'API\ProductController::index');
    $routes->get('products/(:num)', 'API\ProductController::show/$1');
    $routes->get('categories', 'API\CategoryController::index');
    
    // Protected API (butuh auth)
    $routes->group('', ['filter' => 'auth'], function($routes) {
        $routes->post('products', 'API\ProductController::create');
        $routes->put('products/(:num)', 'API\ProductController::update/$1');
        $routes->delete('products/(:num)', 'API\ProductController::delete/$1');
    });
});