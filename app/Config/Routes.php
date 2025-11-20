<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false); // biar ora bisa di serang lewat url
$routes->get('activity-log', 'ActivityLog::index');

$routes->get('/', 'Home::index');
$routes->get('test-db', 'Home::testDb'); // test koneksi database

// Halaman login
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');

// Logout
$routes->get('logout', 'Auth::logout');

// Dashboard (nanti butuh filter auth)
$routes->get('dashboard', 'Dashboard::index');

$routes->get('produk', 'Produk::index');                 // list
$routes->get('produk/create', 'Produk::create');         // form tambah
$routes->post('produk/store', 'Produk::store');          // proses tambah
$routes->get('produk/edit/(:num)', 'Produk::edit/$1');   // form edit
$routes->post('produk/update/(:num)', 'Produk::update/$1'); // proses update
$routes->post('produk/delete/(:num)', 'Produk::delete/$1'); 

// Transaksi stok
$routes->get('transaksi', 'Transaksi::index');        // list
$routes->get('transaksi/create', 'Transaksi::create'); // form tambah
$routes->post('transaksi/store', 'Transaksi::store');  // proses simpan

// Laporan
$routes->get('laporan/harian', 'Laporan::harian');
$routes->get('laporan/harian/(:segment)', 'Laporan::harian/$1');
$routes->get('laporan/bulanan', 'Laporan::bulanan');       
$routes->get('laporan/prediksi-bulanan', 'Laporan::prediksiBulanan'); 

// Export Excel & PDF
$routes->get('laporan/harian-export-excel/(:segment)', 'Laporan::exportHarianExcel/$1');
$routes->get('laporan/harian-export-pdf/(:segment)',   'Laporan::exportHarianPdf/$1');
$routes->get('laporan/bulanan-export-excel', 'Laporan::exportBulananExcel');
$routes->get('laporan/bulanan-export-pdf',   'Laporan::exportBulananPdf');
