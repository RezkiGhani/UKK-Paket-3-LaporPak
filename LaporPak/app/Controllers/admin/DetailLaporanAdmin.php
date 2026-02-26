<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class DetailLaporanAdmin extends BaseController
{
    public function index(int $id)
    {
        $db = \Config\Database::connect();

        $laporan = $db->table('laporan l')
            ->select('l.*, kategori_lokasi.nama_lokasi, kategori_laporan.nama_kategori, siswa_profiles.nama AS nama_siswa, siswa_profiles.kelas, jurusan.nama_jurusan')
            ->join('kategori_lokasi', 'kategori_lokasi.id = l.lokasi_id', 'left')
            ->join('kategori_laporan', 'kategori_laporan.id = l.kategori_id', 'left')
            ->join('siswa_profiles', 'siswa_profiles.user_id = l.user_id', 'left')
            ->join('jurusan', 'jurusan.id = siswa_profiles.jurusan_id', 'left')
            ->where('l.id', $id)
            ->get()
            ->getRowArray();

        if (! $laporan) {
            return redirect()->to('/admin/dashboard')->with('error', 'Data laporan tidak ditemukan.');
        }

        $feedbackTerakhir = $db->table('feedback f')
            ->select('f.isi_feedback, f.created_at, admin_profiles.nama AS nama_admin')
            ->join('admin_profiles', 'admin_profiles.admin_id = f.admin_id', 'left')
            ->where('f.laporan_id', $id)
            ->orderBy('f.created_at', 'DESC')
            ->get()
            ->getRowArray();

        return view('admin/dashboard/detail', [
            'laporan' => $laporan,
            'feedbackTerakhir' => $feedbackTerakhir,
        ]);
    }

    public function update(int $id)
    {
        $db = \Config\Database::connect();

        $laporan = $db->table('laporan')->where('id', $id)->get()->getRowArray();
        if (! $laporan) {
            return redirect()->to('/admin/dashboard')->with('error', 'Data laporan tidak ditemukan.');
        }

        $rules = [
            'status' => 'required|in_list[diajukan,diproses,selesai,ditolak]',
            'pesan' => 'permit_empty|max_length[2000]',
        ];

        $messages = [
            'status' => [
                'required' => 'Status wajib dipilih.',
                'in_list' => 'Status tidak valid.',
            ],
            'pesan' => [
                'max_length' => 'Umpan balik maksimal 2000 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $status = (string) $this->request->getPost('status');
        $pesan = trim((string) $this->request->getPost('pesan'));

        $updateData = [];
        $statusChanged = false;
        if ((string) ($laporan['status'] ?? '') !== $status) {
            $updateData['status'] = $status;
            $updateData['status_updated_at'] = date('Y-m-d H:i:s');
            $statusChanged = true;
        }

        if (! $statusChanged && $pesan === '') {
            return redirect()->back()->withInput()->with('error', 'Tidak ada perubahan yang disimpan.');
        }

        if (! empty($updateData)) {
            $okUpdateStatus = $db->table('laporan')->where('id', $id)->update($updateData);
            if (! $okUpdateStatus) {
                return redirect()->back()->withInput()->with('error', 'Gagal memperbarui status laporan.');
            }
        }

        if ($pesan !== '') {
            $okInsertFeedback = $db->table('feedback')->insert([
                'laporan_id' => $id,
                'admin_id' => (int) session()->get('user_id'),
                'isi_feedback' => $pesan,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if (! $okInsertFeedback) {
                return redirect()->back()->withInput()->with('error', 'Status tersimpan, tetapi feedback gagal dikirim.');
            }
        }

        if ($statusChanged && $pesan !== '') {
            return redirect()->to('/admin/dashboard/detail/' . $id)->with('success', 'Status dan feedback berhasil diperbarui.');
        }

        if ($statusChanged) {
            return redirect()->to('/admin/dashboard/detail/' . $id)->with('success', 'Status laporan berhasil diperbarui.');
        }

        return redirect()->to('/admin/dashboard/detail/' . $id)->with('success', 'Feedback berhasil dikirim.');
    }
}


