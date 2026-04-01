<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');

$routes->get('/login','Auth::login');
$routes->post('/login/process','Auth::process');

$routes->get('/register','Auth::register');
$routes->post('/register/process','Auth::registerProcess');

$routes->get('/logout','Auth::logout');

$routes->resource('pengguna');

$routes->get('profil', 'Profil::index');
$routes->post('profil/update', 'Profil::update');
$routes->post('profil/uploadfoto', 'Profil::uploadFoto');
$routes->post('profil/password', 'Profil::updatePassword');
$routes->post('profil/updatepassword', 'Profil::updatePassword');

$routes->get('/dashboard', 'Dashboard::index');
$routes->get('bagian', 'Bagian::index');
$routes->get('bagian/create', 'Bagian::create');
$routes->post('bagian/store', 'Bagian::store');
$routes->get('bagian/edit/(:num)', 'Bagian::edit/$1');
$routes->post('bagian/update/(:num)', 'Bagian::update/$1');
$routes->get('bagian/delete/(:num)', 'Bagian::delete/$1');
$routes->get('bagian/show/(:num)', 'Bagian::show/$1');

$routes->get('jabatan', 'Jabatan::index');
$routes->get('jabatan/create', 'Jabatan::create');
$routes->post('jabatan/store', 'Jabatan::store');
$routes->get('jabatan/edit/(:num)', 'Jabatan::edit/$1');
$routes->post('jabatan/update/(:num)', 'Jabatan::update/$1');
$routes->get('jabatan/delete/(:num)', 'Jabatan::delete/$1');
$routes->get('jabatan/show/(:num)', 'Jabatan::show/$1');

$routes->get('/karyawan', 'Karyawan::index');
$routes->get('/karyawan/create', 'Karyawan::create');
$routes->post('/karyawan/store', 'Karyawan::store');
$routes->get('/karyawan/edit/(:num)', 'Karyawan::edit/$1');
$routes->post('/karyawan/update/(:num)', 'Karyawan::update/$1');
$routes->get('/karyawan/delete/(:num)', 'Karyawan::delete/$1');
$routes->get('/karyawan/show/(:num)', 'Karyawan::show/$1');
$routes->get('karyawan/exportExcel', 'Karyawan::exportExcel');
$routes->get('karyawan/exportPdf', 'Karyawan::exportPdf');

$routes->get('nilai/edit/(:num)', 'Nilai::edit/$1');
$routes->post('nilai/update/(:num)', 'Nilai::update/$1');
$routes->get('nilai', 'Nilai::index');
$routes->get('nilai/create', 'Nilai::create');
$routes->post('nilai/simpan', 'Nilai::simpan');
$routes->get('ranking', 'Nilai::ranking');
$routes->get('nilai/exportExcel', 'Nilai::exportExcel');
$routes->get('nilai/exportPdf', 'Nilai::exportPdf');

$routes->get('/user', 'User::index');
$routes->get('/user/create', 'User::create');
$routes->post('/user/store', 'User::store');
$routes->get('/user/edit/(:num)', 'User::edit/$1');
$routes->post('/user/update/(:num)', 'User::update/$1');
$routes->get('/user/delete/(:num)', 'User::delete/$1');