<?php

namespace App\Controllers\siswa;

use App\Controllers\BaseController;

class ProfilSiswa extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = (int) session()->get('user_id');

        $profil = $db->table('users')
            ->select('users.username, siswa_profiles.nis, siswa_profiles.nama, siswa_profiles.kelas, jurusan.nama_jurusan')
            ->join('siswa_profiles', 'siswa_profiles.user_id = users.id', 'left')
            ->join('jurusan', 'jurusan.id = siswa_profiles.jurusan_id', 'left')
            ->where('users.id', $userId)
            ->get()
            ->getRowArray();

        if (! $profil) {
            return redirect()->to('/siswa/dashboard')->with('error', 'Profil siswa tidak ditemukan.');
        }

        return view('siswa/profil/profil-siswa', [
            'profil' => $profil,
        ]);
    }

    public function gantiPassword()
    {
        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[8]|max_length[100]',
            'konfirmasi_password' => 'required|matches[password_baru]',
        ];

        $messages = [
            'password_lama' => [
                'required' => 'Password lama wajib diisi.',
            ],
            'password_baru' => [
                'required' => 'Password baru wajib diisi.',
                'min_length' => 'Password baru minimal 8 karakter.',
                'max_length' => 'Password baru maksimal 100 karakter.',
            ],
            'konfirmasi_password' => [
                'required' => 'Konfirmasi password wajib diisi.',
                'matches' => 'Konfirmasi password harus sama dengan password baru.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('password_lama')
                ?: $this->validator->getError('password_baru')
                ?: $this->validator->getError('konfirmasi_password'));
        }

        $db = \Config\Database::connect();
        $userId = (int) session()->get('user_id');
        $user = $db->table('users')
            ->select('id, password_hash')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        if (! $user) {
            return redirect()->back()->with('error', 'Akun tidak ditemukan.');
        }

        $passwordLama = (string) $this->request->getPost('password_lama');
        if (! password_verify($passwordLama, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Password lama tidak sesuai.');
        }

        $passwordBaru = (string) $this->request->getPost('password_baru');
        if (password_verify($passwordBaru, (string) $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Password baru harus berbeda dari password lama.');
        }

        $ok = $db->table('users')
            ->where('id', $userId)
            ->update([
                'password_hash' => password_hash($passwordBaru, PASSWORD_DEFAULT),
            ]);

        if (! $ok) {
            return redirect()->back()->withInput()->with('error', 'Gagal mengganti password. Silakan coba lagi.');
        }

        return redirect()->to('/siswa/profil')->with('success', 'Password berhasil diganti.');
    }
}
