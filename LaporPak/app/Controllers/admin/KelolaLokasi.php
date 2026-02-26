<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class KelolaLokasi extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $lokasi = $db->table('kategori_lokasi')
            ->select('id, nama_lokasi')
            ->orderBy('nama_lokasi', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/kelola/kategori/kelola-lokasi', [
            'lokasi' => $lokasi,
        ]);
    }

    public function addLokasi()
    {
        $rules = [
            'nama_lokasi' => 'required|min_length[3]|max_length[200]|is_unique[kategori_lokasi.nama_lokasi]',
        ];

        $messages = [
            'nama_lokasi' => [
                'required' => 'Nama lokasi wajib diisi.',
                'min_length' => 'Nama lokasi minimal 3 karakter.',
                'max_length' => 'Nama lokasi maksimal 200 karakter.',
                'is_unique' => 'Nama lokasi sudah ada. Silakan gunakan nama lain.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withinput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = \Config\Database::connect();

        $ok = $db->table('kategori_lokasi')->insert([
            'nama_lokasi' => trim((string) $this->request->getPost('nama_lokasi')),
        ]);

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan lokasi. Silakan coba lagi.');
        }

        return redirect()->to('/admin/kelola/kategori/lokasi')->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function deleteLokasi(int $id)
    {
        $db = \Config\Database::connect();

        $lokasi = $db->table('kategori_lokasi')
            ->select('id, nama_lokasi')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! $lokasi) {
            return redirect()->to('/admin/kelola/kategori/lokasi')->with('error', 'Lokasi tidak ditemukan.');
        }

        $dipakaiLaporan = $db->table('laporan')
            ->where('lokasi_id', $id)
            ->countAllResults() > 0;

        if ($dipakaiLaporan) {
            return redirect()->to('/admin/kelola/kategori/lokasi')
                ->with('error', 'Lokasi tidak bisa dihapus karena masih dipakai pada data laporan.');
        }

        $ok = $db->table('kategori_lokasi')->where('id', $id)->delete();

        if (! $ok) {
            return redirect()->to('/admin/kelola/kategori/lokasi')->with('error', 'Gagal menghapus lokasi.');
        }

        return redirect()->to('/admin/kelola/kategori/lokasi')->with('success', 'Lokasi berhasil dihapus.');
    }
}
