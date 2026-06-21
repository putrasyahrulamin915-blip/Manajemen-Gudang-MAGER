<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth (public)
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('logout', 'Auth::logout');

// Protected routes
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    // Barang
    $routes->get('barang', 'Barang::index');
    $routes->group('barang', ['filter' => 'admin'], static function ($routes) {
        $routes->get('tambah', 'Barang::create');
        $routes->post('simpan', 'Barang::store');
        $routes->get('edit/(:num)', 'Barang::edit/$1');
        $routes->post('update/(:num)', 'Barang::update/$1');
        $routes->get('hapus/(:num)', 'Barang::delete/$1');
    });

    // Kategori (admin only)
    $routes->group('kategori', ['filter' => 'admin'], static function ($routes) {
        $routes->get('/', 'Kategori::index');
        $routes->get('tambah', 'Kategori::create');
        $routes->post('simpan', 'Kategori::store');
        $routes->get('edit/(:num)', 'Kategori::edit/$1');
        $routes->post('update/(:num)', 'Kategori::update/$1');
        $routes->get('hapus/(:num)', 'Kategori::delete/$1');
    });

    // Export (admin only)
    $routes->group('export', ['filter' => 'admin'], static function ($routes) {
        $routes->get('excel', 'Export::excel');
        $routes->get('excel/masuk', 'Export::excelMasuk');
        $routes->get('excel/keluar', 'Export::excelKeluar');
        $routes->get('pdf', 'Export::pdf');
        $routes->get('pdf/masuk', 'Export::pdfMasuk');
        $routes->get('pdf/keluar', 'Export::pdfKeluar');
    });

    // Inbound
    $routes->get('inbound', 'Inbound::index');
    $routes->get('inbound/po/(:num)', 'Inbound::poDetail/$1');
    $routes->get('inbound/terima/(:num)', 'Inbound::terimaForm/$1');
    $routes->post('inbound/terima', 'Inbound::terimaStore');
    $routes->group('inbound', ['filter' => 'admin'], static function ($routes) {
        $routes->get('po/tambah', 'Inbound::poCreate');
        $routes->post('po/simpan', 'Inbound::poStore');
    });

    // Outbound
    $routes->get('outbound', 'Outbound::index');
    $routes->get('outbound/so/(:num)', 'Outbound::soDetail/$1');
    $routes->get('outbound/proses/(:num)', 'Outbound::proses/$1');
    $routes->get('outbound/proses/(:num)/update/(:num)', 'Outbound::updateProses/$1/$2');
    $routes->post('outbound/proses/(:num)/update/(:num)', 'Outbound::saveProses/$1/$2');
    $routes->group('outbound', ['filter' => 'admin'], static function ($routes) {
        $routes->get('so/tambah', 'Outbound::soCreate');
        $routes->post('so/simpan', 'Outbound::soStore');
    });

    // Laporan
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/stok-kritis', 'Laporan::stokKritis');
    $routes->get('laporan/mutasi', 'Laporan::mutasi', ['filter' => 'admin']);

    // Users (admin only)
    $routes->group('users', ['filter' => 'admin'], static function ($routes) {
        $routes->get('/', 'Users::index');
        $routes->get('tambah', 'Users::create');
        $routes->post('simpan', 'Users::store');
        $routes->get('edit/(:num)', 'Users::edit/$1');
        $routes->post('update/(:num)', 'Users::update/$1');
        $routes->get('hapus/(:num)', 'Users::delete/$1');
    });
});
