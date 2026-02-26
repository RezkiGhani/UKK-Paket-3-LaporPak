<?php

namespace App\Controllers\siswa;

use App\Controllers\BaseController;

class DetailLaporanSiswa extends BaseController
{
    public function index(int $id)
    {
        $db = \Config\Database::connect();
        $userId = (int) session()->get('user_id');

        $laporan = $db->table('laporan l')
            ->select('l.*, kategori_lokasi.nama_lokasi, kategori_laporan.nama_kategori, siswa_profiles.nama AS nama_siswa, siswa_profiles.kelas, jurusan.nama_jurusan')
            ->join('kategori_lokasi', 'kategori_lokasi.id = l.lokasi_id', 'left')
            ->join('kategori_laporan', 'kategori_laporan.id = l.kategori_id', 'left')
            ->join('siswa_profiles', 'siswa_profiles.user_id = l.user_id', 'left')
            ->join('jurusan', 'jurusan.id = siswa_profiles.jurusan_id', 'left')
            ->where('l.id', $id)
            ->where('l.user_id', $userId)
            ->get()
            ->getRowArray();

        if (! $laporan) {
            return redirect()->to('/siswa/dashboard')->with('error', 'Data laporan tidak ditemukan.');
        }

        $feedback = $db->table('feedback f')
            ->select('f.isi_feedback, f.created_at, admin_profiles.nama AS nama_admin')
            ->join('admin_profiles', 'admin_profiles.admin_id = f.admin_id', 'left')
            ->where('f.laporan_id', $id)
            ->orderBy('f.created_at', 'DESC')
            ->get()
            ->getRowArray();

        return view('siswa/dashboard/detail', [
            'laporan' => $laporan,
            'feedback' => $feedback,
        ]);
    }
}
