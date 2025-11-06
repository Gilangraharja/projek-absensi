<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login', 'AuthController::login');
$routes->post('auth/login', 'AuthController::loginProcess');
$routes->post('auth/loginProcess', 'AuthController::loginProcess');
$routes->get('admin/dashboard', 'Admin\\Dashboard::index');
$routes->post('absensi/process', 'AbsensiController::process');
$routes->get('absensi/rekap', 'AbsensiController::rekap');

$routes->post('camera/upload', 'CameraController::upload');

$routes->get('admin/pegawai', 'PegawaiController::index');
$routes->get('data-karyawan', 'PegawaiController::index');
$routes->get('data-karyawan/create', 'PegawaiController::create');
$routes->post('data-karyawan/store', 'PegawaiController::store');
$routes->get('data-karyawan/edit/(:num)', 'PegawaiController::edit/$1');
$routes->get('data-karyawan/delete/(:num)', 'PegawaiController::delete/$1');
$routes->get('data-karyawan/qr/(:num)', 'PegawaiController::qr/$1');
$routes->get('data-karyawan/qr-download/(:num)', 'PegawaiController::qrDownload/$1');
$routes->post('absensi/process', 'AbsensiController::process');
//lpaoran 
$routes->get('/laporan', 'Admin\\Laporan::index');
$routes->get('/laporan/pdfBulanan/(:num)/(:num)', 'Admin\\Laporan::pdfBulanan/$1/$2');
$routes->get('/laporan/pdfTahunan/(:num)', 'Admin\\Laporan::pdfTahunan/$1');

// Admin Absensi routes
$routes->get('admin/absensi', 'Admin\\Absensi::index');
$routes->get('admin/absensi/edit/(:num)', 'Admin\\Absensi::edit/$1');
$routes->get('admin/absensi/delete/(:num)', 'Admin\\Absensi::delete/$1');

