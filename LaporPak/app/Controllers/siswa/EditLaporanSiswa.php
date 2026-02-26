<?php

namespace App\Controllers\siswa;

use App\Controllers\BaseController;

class EditLaporanSiswa extends BaseController
{
    public function index(int $id)
    {
        $db = \Config\Database::connect();
        $userId = (int) session()->get('user_id');

        $laporan = $db->table('laporan')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (! $laporan) {
            return redirect()->to('/siswa/riwayat')->with('error', 'Laporan tidak ditemukan.');
        }

        if ((string) ($laporan['status'] ?? '') !== 'diajukan') {
            return redirect()->to('/siswa/dashboard/detail/' . $id)->with('error', 'Laporan tidak dapat diedit karena statusnya bukan diajukan.');
        }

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

        return view('siswa/laporan/edit-laporan', [
            'laporan' => $laporan,
            'lokasi' => $lokasi,
            'kategoriOptions' => $kategoriOptions,
        ]);
    }

    public function update(int $id)
    {
        $db = \Config\Database::connect();
        $userId = (int) session()->get('user_id');

        $laporan = $db->table('laporan')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->get()
            ->getRowArray();

        if (! $laporan) {
            return redirect()->to('/siswa/riwayat')->with('error', 'Laporan tidak ditemukan.');
        }

        if ((string) ($laporan['status'] ?? '') !== 'diajukan') {
            return redirect()->to('/siswa/dashboard/detail/' . $id)->with('error', 'Laporan tidak dapat diedit karena statusnya bukan diajukan.');
        }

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

        $fotoBuktiPath = (string) ($laporan['foto_bukti'] ?? '');
        $foto = $this->request->getFile('foto_bukti');

        if ($foto && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $foto->isValid()) {
                return redirect()->back()->withInput()->with('error', 'Upload foto bukti gagal.');
            }

            $allowedMime = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
            if (! in_array($foto->getMimeType(), $allowedMime, true)) {
                return redirect()->back()->withInput()->with('error', 'Format foto bukti tidak valid. Hanya JPG, PNG, dan WEBP yang diizinkan.');
            }

            $maxSize = 2 * 1024 * 1024;
            if ($foto->getSize() > $maxSize) {
                return redirect()->back()->withInput()->with('error', 'Ukuran foto bukti maksimal 2 MB.');
            }

            $uploadDir = FCPATH . 'uploads/laporan/';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0775, true);
            }

            $newName = $foto->getRandomName();
            $foto->move($uploadDir, $newName);
            $newFotoPath = 'uploads/laporan/' . $newName;

            $oldFotoPath = ltrim((string) ($laporan['foto_bukti'] ?? ''), '/');
            if ($oldFotoPath !== '' && is_file(FCPATH . $oldFotoPath)) {
                @unlink(FCPATH . $oldFotoPath);
            }

            $fotoBuktiPath = $newFotoPath;
        }

        $ok = $db->table('laporan')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update([
                'judul' => trim((string) $this->request->getPost('judul')),
                'kategori_id' => (int) $this->request->getPost('kategori_id'),
                'lokasi_id' => (int) $this->request->getPost('lokasi_id'),
                'detail_lokasi' => trim((string) $this->request->getPost('detail_lokasi')),
                'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
                'foto_bukti' => $fotoBuktiPath !== '' ? $fotoBuktiPath : null,
            ]);

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan perubahan laporan.');
        }

        return redirect()->to('/siswa/dashboard/detail/' . $id)->with('success', 'Laporan berhasil diperbarui.');
    }
}


