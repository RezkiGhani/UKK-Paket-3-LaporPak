<?php

namespace App\Controllers\siswa;

use App\Controllers\BaseController;

class DashboardSiswa extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = (int) session()->get('user_id');

        $countDiajukan = $db->table('laporan')
            ->where('user_id', $userId)
            ->where('status', 'diajukan')
            ->countAllResults();

        $countDiproses = $db->table('laporan')
            ->where('user_id', $userId)
            ->where('status', 'diproses')
            ->countAllResults();

        $countSelesai = $db->table('laporan')
            ->where('user_id', $userId)
            ->where('status', 'selesai')
            ->countAllResults();

        $countDitolak = $db->table('laporan')
            ->where('user_id', $userId)
            ->where('status', 'ditolak')
            ->countAllResults();

        $laporanTerbaru = $db->table('laporan')
            ->select('laporan.id, laporan.judul, laporan.deskripsi, laporan.status, laporan.created_at, kategori_lokasi.nama_lokasi, kategori_laporan.nama_kategori')
            ->join('kategori_lokasi', 'kategori_lokasi.id = laporan.lokasi_id', 'left')
            ->join('kategori_laporan', 'kategori_laporan.id = laporan.kategori_id', 'left')
            ->where('laporan.user_id', $userId)
            ->orderBy('laporan.created_at', 'DESC')
            ->limit(3)
            ->get()
            ->getResultArray();

        return view('siswa/dashboard/dashboard-siswa', [
            'countDiajukan' => $countDiajukan,
            'countDiproses' => $countDiproses,
            'countSelesai' => $countSelesai,
            'countDitolak' => $countDitolak,
            'laporanTerbaru' => $laporanTerbaru,
        ]);
    }
}
