<?php

namespace App\Controllers\siswa;

use App\Controllers\BaseController;

class BuatLaporan extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $lokasi = $db->table('kategori_lokasi')
            ->select('id, nama_lokasi')
            ->orderBy('nama_lokasi', 'ASC')
            ->get()
            ->getResultArray();

        $kategoriOptions = $db->table('kategori_laporan')
            ->select('id, nama_kategori')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('siswa/laporan/buat-laporan', [
            'lokasi' => $lokasi,
            'kategoriOptions' => $kategoriOptions,
        ]);
    }

    public function buatLaporan()
    {
        $rules = [
            'judul' => 'required|min_length[3]|max_length[250]',
            'kategori_id' => 'required|integer|is_not_unique[kategori_laporan.id]',
            'lokasi_id' => 'required|integer|is_not_unique[kategori_lokasi.id]',
            'detail_lokasi' => 'required|min_length[3]|max_length[270]',
            'deskripsi' => 'required|min_length[10]',
        ];

        $messages = [
            'judul' => [
                'required' => 'Judul laporan wajib diisi.',
                'min_length' => 'Judul minimal 3 karakter.',
                'max_length' => 'Judul maksimal 250 karakter.',
            ],
            'kategori_id' => [
                'required' => 'Kategori wajib dipilih.',
                'integer' => 'Kategori tidak valid.',
                'is_not_unique' => 'Kategori tidak ditemukan.',
            ],
            'lokasi_id' => [
                'required' => 'Lokasi wajib dipilih.',
                'integer' => 'Lokasi tidak valid.',
                'is_not_unique' => 'Lokasi tidak ditemukan.',
            ],
            'detail_lokasi' => [
                'required' => 'Detail lokasi wajib diisi.',
                'min_length' => 'Detail lokasi minimal 3 karakter.',
                'max_length' => 'Detail lokasi maksimal 270 karakter.',
            ],
            'deskripsi' => [
                'required' => 'Deskripsi wajib diisi.',
                'min_length' => 'Deskripsi minimal 10 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $fotoBuktiPath = null;
        $foto = $this->request->getFile('foto_bukti');

        if ($foto && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $foto->isValid()) {
                return redirect()->back()->withInput()->with('error', 'Upload foto bukti gagal.');
            }

            $allowedMime = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (! in_array($foto->getMimeType(), $allowedMime, true)) {
                return redirect()->back()->withInput()->with('error', 'Format foto bukti tidak valid. Hanya JPG, PNG, dan WEBP yang diizinkan.');
            }

            $maxSize = 2 * 1024 * 1024; // 2 MB dalam byte
            if ($foto->getSize() > $maxSize) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto bukti maksimal 2 MB.');
            }

            $uploadDir = FCPATH . 'uploads/laporan/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $newName = $foto->getRandomName();
            $foto->move($uploadDir, $newName);
            $fotoBuktiPath = 'uploads/laporan/' . $newName;
        }

        $db = \Config\Database::connect();

        $ok = $db->table('laporan')->insert([
            'user_id' => (int) session()->get('user_id'),
            'judul' => trim((string) $this->request->getPost('judul')),
            'kategori_id' => (int) $this->request->getPost('kategori_id'),
            'lokasi_id' => (int) $this->request->getPost('lokasi_id'),
            'detail_lokasi' => trim((string) $this->request->getPost('detail_lokasi')),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'status' => 'diajukan',
            'foto_bukti' => $fotoBuktiPath,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengirim laporan. Silakan coba lagi.');
        }

        return redirect()->to('/siswa/buat-laporan')->with('success', 'Laporan berhasil dibuat.');
    }
}
