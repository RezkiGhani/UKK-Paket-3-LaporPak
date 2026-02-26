<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Login
$routes->get('/', 'auth\LoginAuth::index');
$routes->post('/login', 'auth\LoginAuth::login');
$routes->post('/logout', 'auth\LoginAuth::logout');

// Admin (wajib login + role admin)
$routes->group('admin', ['filter' => ['auth', 'role:admin']], function ($routes) {
    // Dashboard Admin
    $routes->get('dashboard', 'admin\DashboardAdmin::index');
    $routes->get('dashboard/detail/(:num)', 'admin\DetailLaporanAdmin::index/$1'); // Dashboard detail
    $routes->post('dashboard/detail/(:num)', 'admin\DetailLaporanAdmin::update/$1');
    $routes->post('dashboard/delete/(:num)', 'admin\DashboardAdmin::deleteLaporan/$1');

    // Kelola Kategori
    $routes->get('kelola/kategori/laporan', 'admin\KelolaLaporan::index');
    $routes->post('kelola/kategori/laporan/add', 'admin\KelolaLaporan::addKategoriLaporan');
    $routes->post('kelola/kategori/laporan/delete/(:num)', 'admin\KelolaLaporan::deleteKategoriLaporan/$1');

    $routes->get('kelola/kategori/lokasi', 'admin\KelolaLokasi::index');
    $routes->post('kelola/kategori/lokasi/add-lokasi', 'admin\KelolaLokasi::addLokasi'); // Proses tambah lokasi
    $routes->post('kelola/kategori/lokasi/delete/(:num)', 'admin\KelolaLokasi::deleteLokasi/$1');

    // Kelola Siswa dan Admin
    $routes->get('kelola/siswa', 'admin\KelolaSiswa::index');
    $routes->post('kelola/siswa/add-siswa', 'admin\KelolaSiswa::addSiswa');
    $routes->post('kelola/siswa/delete/(:num)', 'admin\KelolaSiswa::deleteSiswa/$1');
    $routes->post('kelola/siswa/reset-password/(:num)', 'admin\KelolaSiswa::resetPassword/$1');
    $routes->post('kelola/siswa/import', 'admin\KelolaSiswa::importSiswa');
    $routes->get('kelola/siswa/template', 'admin\KelolaSiswa::downloadTemplateImport');

    $routes->get('kelola/admin', 'admin\KelolaAdmin::index');
    $routes->post('kelola/admin/add-admin', 'admin\KelolaAdmin::addAdmin'); // Proses tambah admin
    $routes->post('kelola/admin/delete/(:num)', 'admin\KelolaAdmin::deleteAdmin/$1');
    $routes->post('kelola/admin/reset-password/(:num)', 'admin\KelolaAdmin::resetPassword/$1');

    // Profil Admin
    $routes->get('profil', 'admin\ProfilAdmin::index');
    $routes->post('profil/ganti-password', 'admin\ProfilAdmin::gantiPassword');
});

// Siswa (wajib login + role siswa)
$routes->group('siswa', ['filter' => ['auth', 'role:siswa']], function ($routes) {
    $routes->get('dashboard', 'siswa\DashboardSiswa::index');
    $routes->get('dashboard/detail/(:num)', 'siswa\DetailLaporanSiswa::index/$1');
    
    $routes->get('laporan/edit/(:num)', 'siswa\EditLaporanSiswa::index/$1');
    $routes->post('laporan/edit/(:num)', 'siswa\EditLaporanSiswa::update/$1');
    $routes->get('buat-laporan', 'siswa\BuatLaporan::index');
    $routes->post('buat-laporan', 'siswa\BuatLaporan::buatLaporan');
    $routes->get('riwayat', 'siswa\RiwayatSiswa::index');

    // Profil Siswa
    $routes->get('profil', 'siswa\ProfilSiswa::index');
    $routes->post('profil/ganti-password', 'siswa\ProfilSiswa::gantiPassword');
});


