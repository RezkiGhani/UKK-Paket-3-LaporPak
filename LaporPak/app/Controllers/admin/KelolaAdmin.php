<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class KelolaAdmin extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $q = trim((string) $this->request->getGet('q'));

        $builder = $db->table('admin_profiles')
            ->select('admin_profiles.id, admin_profiles.nama, users.username, users.created_at')
            ->join('users', 'users.id = admin_profiles.admin_id')
            ->where('users.role', 'admin');

        if ($q !== '') {
            $builder->groupStart()
                ->like('admin_profiles.nama', $q)
                ->orLike('users.username', $q)
                ->groupEnd();
        }

        $admins = $builder
            ->orderBy('admin_profiles.nama', 'ASC')
            ->get()
            ->getResultArray();

            
        return view('admin/kelola/kelola-admin', [
            'admins' => $admins,
            'filters' => [
                'q' => $q,
            ],
        ]);
    }

    public function addAdmin()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[120]|is_unique[users.username]',
            'nama' => 'required|min_length[3]|max_length[170]',
            'password' => 'required|min_length[6]',
        ];

        $messages = [
            'username' => [
                'required' => 'Username wajib diisi.',
                'min_length' => 'Username minimal 3 karakter.',
                'is_unique' => 'Username sudah dipakai.',
            ],
            'nama' => [
                'required' => 'Nama wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
            ],
            'password' => [
                'required' => 'Password wajib diisi.',
                'min_length' => 'Password minimal 6 karakter.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $db->table('users')->insert([
            'username' => $this->request->getPost('username'),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $userId = $db->insertID();
        
        $db->table('admin_profiles')->insert([
            'admin_id' => $userId,
            'nama' => $this->request->getPost('nama'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan admin baru. Silakan coba lagi.');
        }

        return redirect()->to('/admin/kelola/admin')->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function deleteAdmin(int $profileId)
    {
        $db = \Config\Database::connect();

        $admin = $db->table('admin_profiles')
            ->select('id, admin_id')
            ->where('id', $profileId)
            ->get()
            ->getRowArray();

            if (! $admin) {
                return redirect()->to('admin/kelola/admin')->with('error', 'Data admin tidak ditemukan.');
            }

            if ((int) $admin['admin_id'] === (int) session()->get('user_id')) {
                return redirect()->to('admin/kelola/admin')->with('error', 'Akun yang sedang login tidak dapat dihapus.');
            }

            $hasFeedback = $db->table('feedback')
                ->where('admin_id', $admin['admin_id'])
                ->countAllResults() > 0;

            if ($hasFeedback) {
                return redirect()->to('admin/kelola/admin')->with('error', 'Admin ini tidak dapat dihapus karena sudah memiliki data feedback.');
            }

            $db->transStart();
            $db->table('admin_profiles')->where('id', $profileId)->delete();
            $db->table('users')->where('id', $admin['admin_id'])->delete();
            $db->transComplete();

            if (! $db->transStatus()) {
                return redirect()->to('admin/kelola/admin')->with('error', 'Gagal menghapus admin. Silakan coba lagi.');
            }

        return redirect()->to('/admin/kelola/admin')->with('success', 'Admin berhasil dihapus.');
    }

    public function resetPassword(int $profileId)
    {
        $db = \Config\Database::connect();

        $admin = $db->table('admin_profiles')
            ->select('admin_profiles.id, admin_profiles.nama, admin_profiles.admin_id, users.username')
            ->join('users', 'users.id = admin_profiles.admin_id')
            ->where('admin_profiles.id', $profileId)
            ->where('users.role', 'admin')
            ->get()
            ->getRowArray();

        if (! $admin) {
            return redirect()->to('/admin/kelola/admin')->with('error', 'Data admin tidak ditemukan.');
        }

        $newPassword = (string) $admin['username'];

        $ok = $db->table('users')
            ->where('id', (int) $admin['admin_id'])
            ->where('role', 'admin')
            ->update([
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            ]);

        if (! $ok) {
            return redirect()->to('/admin/kelola/admin')->with('error', 'Gagal reset password admin.');
        }

        return redirect()->to('/admin/kelola/admin')->with(
            'success',
            'Password admin ' . $admin['nama'] . ' berhasil direset ke username.'
        );
    }
}