<?php

namespace App\Controllers\auth;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class LoginAuth extends BaseController
{
    public function index()
    {
        // Kalau sudah login, jangan tampilkan form lagi
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('role'));
        }

        return view('auth/login');
    }
    public function login()
    {
        // Kalau sudah login, langsung ke dashboard role-nya
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('role'));
        }

        $identifier = trim((string) $this->request->getPost('identifier'));
        $password = $this->request->getPost('password');

        if ($identifier === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/NIS dan Password harus diisi.');
        }

        $db = \Config\Database::connect();

        // Prioritaskan login via username agar tidak ambigu jika ada nilai
        // yang sama antara username user lain dan NIS siswa.
        $user = $db->table('users')
            ->where('users.username', $identifier)
            ->select('users.id, users.username, users.password_hash, users.role')
            ->get()
            ->getRowArray();

        if (! $user) {
            $user = $db->table('users')
                ->select('users.id, users.username, users.password_hash, users.role, siswa_profiles.nis')
                ->join('siswa_profiles', 'siswa_profiles.user_id = users.id', 'inner')
                ->where('users.role', 'siswa')
                ->where('siswa_profiles.nis', $identifier)
            ->get()
            ->getRowArray();
        }

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username/NIS atau Password salah.');
        }

        // Set session
        session()->set([
            'isLoggedIn' => true,
            'user_id' => (int) $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
        ]);
        return $this->redirectByRole((string) $user['role']);
    }
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
    private function redirectByRole(string $role)
    {
        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return redirect()->to('/siswa/dashboard');
    }
}

