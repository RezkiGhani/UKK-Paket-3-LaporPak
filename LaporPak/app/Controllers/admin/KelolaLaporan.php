<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class KelolaLaporan extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $kategoriLaporan = $db->table('kategori_laporan')
            ->select('id, nama_kategori')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/kelola/kategori/kelola-laporan', [
            'kategoriLaporan' => $kategoriLaporan,
        ]);
    }

    public function addKategoriLaporan()
    {
        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[200]|is_unique[kategori_laporan.nama_kategori]',
        ];

        $messages = [
            'nama_kategori' => [
                'required' => 'Nama kategori laporan wajib diisi.',
                'min_length' => 'Nama kategori laporan minimal 3 karakter.',
                'max_length' => 'Nama kategori laporan maksimal 200 karakter.',
                'is_unique' => 'Nama kategori laporan sudah ada. Silakan gunakan nama lain.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = \Config\Database::connect();

        $ok = $db->table('kategori_laporan')->insert([
            'nama_kategori' => trim((string) $this->request->getPost('nama_kategori')),
        ]);

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kategori laporan. Silakan coba lagi.');
        }

        return redirect()->to('/admin/kelola/kategori/laporan')->with('success', 'Kategori laporan berhasil ditambahkan.');
    }

    public function deleteKategoriLaporan(int $id)
    {
        $db = \Config\Database::connect();

        $kategori = $db->table('kategori_laporan')
            ->select('id, nama_kategori')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! $kategori) {
            return redirect()->to('/admin/kelola/kategori/laporan')->with('error', 'Kategori laporan tidak ditemukan.');
        }

        $dipakaiLaporan = $db->table('laporan')
            ->where('kategori_id', $id)
            ->countAllResults() > 0;

        if ($dipakaiLaporan) {
            return redirect()->to('/admin/kelola/kategori/laporan')->with('error', 'Kategori laporan tidak bisa dihapus karena masih dipakai pada data laporan.');
        }

        $ok = $db->table('kategori_laporan')->where('id', $id)->delete();

        if (! $ok) {
            return redirect()->to('/admin/kelola/kategori/laporan')->with('error', 'Gagal menghapus kategori laporan.');
        }

        return redirect()->to('/admin/kelola/kategori/laporan')->with('success', 'Kategori laporan berhasil dihapus.');
    }
}
