<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::homeRedirect');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth:admin,kasir'], static function ($routes) {
    $routes->get('pos', 'Pos::index');
    $routes->get('riwayat-transaksi', 'Pos::history');
    $routes->post('pos/checkout', 'Pos::checkout');
    $routes->get('pos/receipt/(:num)', 'Pos::receipt/$1');
});

$routes->group('', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('report', 'Report::index');
    $routes->get('report/export', 'Report::exportCsv');

    $routes->get('produk', 'Produk::index');
    $routes->get('produk/new', 'Produk::new');
    $routes->post('produk', 'Produk::create');
    $routes->get('produk/(:num)/edit', 'Produk::edit/$1');
    $routes->put('produk/(:num)', 'Produk::update/$1');
    $routes->delete('produk/(:num)', 'Produk::delete/$1');

    $routes->get('kategori', 'Kategori::index');
    $routes->get('kategori/new', 'Kategori::new');
    $routes->post('kategori', 'Kategori::create');
    $routes->get('kategori/(:num)/edit', 'Kategori::edit/$1');
    $routes->put('kategori/(:num)', 'Kategori::update/$1');
    $routes->delete('kategori/(:num)', 'Kategori::delete/$1');

    $routes->get('kasir', 'Kasir::index');
    $routes->get('kasir/new', 'Kasir::new');
    $routes->post('kasir', 'Kasir::create');
    $routes->get('kasir/(:num)/edit', 'Kasir::edit/$1');
    $routes->put('kasir/(:num)', 'Kasir::update/$1');
    $routes->delete('kasir/(:num)', 'Kasir::delete/$1');

    $routes->get('promo', 'Promo::index');
    $routes->get('promo/new', 'Promo::new');
    $routes->post('promo', 'Promo::create');
    $routes->get('promo/(:num)/edit', 'Promo::edit/$1');
    $routes->put('promo/(:num)', 'Promo::update/$1');
    $routes->delete('promo/(:num)', 'Promo::delete/$1');

    $routes->get('metode-pembayaran', 'MetodePembayaran::index');
    $routes->get('metode-pembayaran/new', 'MetodePembayaran::new');
    $routes->post('metode-pembayaran', 'MetodePembayaran::create');
    $routes->get('metode-pembayaran/(:num)/edit', 'MetodePembayaran::edit/$1');
    $routes->put('metode-pembayaran/(:num)', 'MetodePembayaran::update/$1');
    $routes->delete('metode-pembayaran/(:num)', 'MetodePembayaran::delete/$1');

    // URL lama dari source awal diarahkan ke satu modul produk agar tidak ada duplikasi tabel.
    $routes->get('menu', static fn() => redirect()->to('/produk'));
});
