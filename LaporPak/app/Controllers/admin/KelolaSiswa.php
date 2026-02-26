<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class KelolaSiswa extends BaseController
{
    private const ALLOWED_KELAS = ['X', 'XI', 'XII'];

    public function index()
    {
        $db = \Config\Database::connect();
        $q = trim((string) $this->request->getGet('q'));
        $kelas = trim((string) $this->request->getGet('kelas'));
        $jurusanId = trim((string) $this->request->getGet('jurusan_id'));

        if (! in_array($kelas, self::ALLOWED_KELAS, true)) {
            $kelas = '';
        }

        if (! ctype_digit($jurusanId)) {
            $jurusanId = '';
        }

        $builder = $db->table('siswa_profiles')
            ->select('siswa_profiles.id, siswa_profiles.nis, siswa_profiles.nama, siswa_profiles.kelas, jurusan.nama_jurusan, users.username')
            ->join('users', 'users.id = siswa_profiles.user_id')
            ->join('jurusan', 'jurusan.id = siswa_profiles.jurusan_id')
            ->where('users.role', 'siswa');

        if ($q !== '') {
            $builder->groupStart()
                ->like('siswa_profiles.nama', $q)
                ->orLike('siswa_profiles.nis', $q)
                ->orLike('users.username', $q)
                ->groupEnd();
        }

        if ($kelas !== '') {
            $builder->where('siswa_profiles.kelas', $kelas);
        }

        if ($jurusanId !== '') {
            $builder->where('siswa_profiles.jurusan_id', (int) $jurusanId);
        }

        $siswa = $builder
            ->orderBy('siswa_profiles.nama', 'ASC')
            ->get()
            ->getResultArray();

        $jurusan = $db->table('jurusan')
            ->select('id, nama_jurusan')
            ->orderBy('nama_jurusan', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/kelola/kelola-siswa', [
            'siswa' => $siswa,
            'jurusan' => $jurusan,
            'filters' => [
                'q' => $q,
                'kelas' => $kelas,
                'jurusan_id' => $jurusanId,
            ],
        ]);
    }

    public function addSiswa()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[120]|is_unique[users.username]',
            'nama' => 'required|min_length[3]|max_length[170]',
            'kelas' => 'required|in_list[X,XI,XII]',
            'jurusan_id' => 'required|integer|is_not_unique[jurusan.id]',
            'nis' => 'required|numeric|min_length[3]|max_length[20]|is_unique[siswa_profiles.nis]',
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
            'kelas' => [
                'required' => 'Kelas wajib dipilih.',
                'in_list' => 'Kelas harus X, XI, atau XII.',
            ],
            'jurusan_id' => [
                'required' => 'Jurusan wajib dipilih.',
                'integer' => 'Jurusan tidak valid.',
                'is_not_unique' => 'Jurusan tidak ditemukan.',
            ],
            'nis' => [
                'required' => 'NIS wajib diisi.',
                'numeric' => 'NIS harus berupa angka.',
                'min_length' => 'NIS minimal 3 karakter.',
                'is_unique' => 'NIS sudah terdaftar.',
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
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'siswa',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $userId = $db->insertID();

        $db->table('siswa_profiles')->insert([
            'user_id' => $userId,
            'nis' => $this->request->getPost('nis'),
            'nama' => $this->request->getPost('nama'),
            'kelas' => $this->request->getPost('kelas'),
            'jurusan_id' => (int) $this->request->getPost('jurusan_id'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if(! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menambahkan siswa. Silakan coba lagi.');
        }

        return redirect()->to(base_url('admin/kelola/siswa'))->with('success', 'Siswa baru berhasil ditambahkan.');
    }

    public function importSiswa()
    {
        $file = $this->request->getFile('file_siswa');

        if (! $file || ! $file->isValid()) {
            return redirect()->to('/admin/kelola/siswa')->with('error', 'File import tidak valid.');
        }

        $extension = strtolower((string) $file->getClientExtension());
        if ($extension !== 'csv') {
            return redirect()->to('/admin/kelola/siswa')->with('error', 'Format file harus CSV.');
        }

        $handle = @fopen($file->getTempName(), 'rb');
        if ($handle === false) {
            return redirect()->to('/admin/kelola/siswa')->with('error', 'Gagal membaca file import.');
        }

        $headerLine = fgets($handle);
        if ($headerLine === false) {
            fclose($handle);
            return redirect()->to('/admin/kelola/siswa')->with('error', 'Header CSV tidak ditemukan.');
        }

        $delimiter = substr_count($headerLine, ';') > substr_count($headerLine, ',') ? ';' : ',';
        $header = str_getcsv($headerLine, $delimiter);
        if (! is_array($header) || empty($header)) {
            fclose($handle);
            return redirect()->to('/admin/kelola/siswa')->with('error', 'Header CSV tidak ditemukan.');
        }

        $headerMap = [];
        foreach ($header as $index => $column) {
            $normalized = str_replace("\xEF\xBB\xBF", '', (string) $column);
            $key = strtolower(trim($normalized));
            if ($key !== '') {
                $headerMap[$key] = $index;
            }
        }

        $requiredColumns = ['username', 'nama', 'kelas', 'jurusan', 'nis'];
        $missingColumns = [];
        foreach ($requiredColumns as $column) {
            if (! array_key_exists($column, $headerMap)) {
                $missingColumns[] = $column;
            }
        }

        if (! empty($missingColumns)) {
            fclose($handle);
            return redirect()->to('/admin/kelola/siswa')
                ->with('error', 'Kolom wajib tidak lengkap: ' . implode(', ', $missingColumns) . '.');
        }

        $db = \Config\Database::connect();

        $jurusanRows = $db->table('jurusan')
            ->select('id, nama_jurusan')
            ->get()
            ->getResultArray();

        $jurusanByName = [];
        $jurusanById = [];
        foreach ($jurusanRows as $jurusan) {
            $id = (int) $jurusan['id'];
            $nameKey = strtolower(trim((string) $jurusan['nama_jurusan']));
            $jurusanById[$id] = $id;
            $jurusanByName[$nameKey] = $id;
        }

        $errors = [];
        $parsedRows = [];
        $seenUsername = [];
        $seenNis = [];
        $line = 1;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;

            if ($this->isCsvRowEmpty($row)) {
                continue;
            }

            $username = trim((string) ($row[$headerMap['username']] ?? ''));
            $nama = trim((string) ($row[$headerMap['nama']] ?? ''));
            $kelas = strtoupper(trim((string) ($row[$headerMap['kelas']] ?? '')));
            $jurusanRaw = trim((string) ($row[$headerMap['jurusan']] ?? ''));
            $nis = trim((string) ($row[$headerMap['nis']] ?? ''));

            $lineErrors = [];

            if ($username === '' || mb_strlen($username) < 3 || mb_strlen($username) > 120) {
                $lineErrors[] = 'username tidak valid';
            }

            if ($nama === '' || mb_strlen($nama) < 3 || mb_strlen($nama) > 170) {
                $lineErrors[] = 'nama tidak valid';
            }

            if (! in_array($kelas, self::ALLOWED_KELAS, true)) {
                $lineErrors[] = 'kelas harus X/XI/XII';
            }

            if ($nis === '' || ! ctype_digit($nis) || strlen($nis) < 3 || strlen($nis) > 20) {
                $lineErrors[] = 'nis harus angka (3-20 digit)';
            }

            $jurusanId = null;
            if ($jurusanRaw === '') {
                $lineErrors[] = 'jurusan wajib diisi';
            } elseif (ctype_digit($jurusanRaw)) {
                $id = (int) $jurusanRaw;
                if (isset($jurusanById[$id])) {
                    $jurusanId = $id;
                } else {
                    $lineErrors[] = 'jurusan tidak ditemukan';
                }
            } else {
                $nameKey = strtolower($jurusanRaw);
                if (isset($jurusanByName[$nameKey])) {
                    $jurusanId = (int) $jurusanByName[$nameKey];
                } else {
                    $lineErrors[] = 'jurusan tidak ditemukan';
                }
            }

            if (isset($seenUsername[$username])) {
                $lineErrors[] = 'username duplikat dalam file';
            }

            if (isset($seenNis[$nis])) {
                $lineErrors[] = 'nis duplikat dalam file';
            }

            if (! empty($lineErrors)) {
                $errors[] = 'Baris ' . $line . ': ' . implode(', ', $lineErrors) . '.';
                continue;
            }

            $seenUsername[$username] = true;
            $seenNis[$nis] = true;

            $parsedRows[] = [
                'line' => $line,
                'username' => $username,
                'nama' => $nama,
                'kelas' => $kelas,
                'jurusan_id' => (int) $jurusanId,
                'nis' => $nis,
            ];
        }

        fclose($handle);

        if (empty($parsedRows) && empty($errors)) {
            return redirect()->to('/admin/kelola/siswa')->with('error', 'File tidak berisi data siswa.');
        }

        if (! empty($parsedRows)) {
            $usernames = array_values(array_unique(array_column($parsedRows, 'username')));
            $nisList = array_values(array_unique(array_column($parsedRows, 'nis')));

            $existingUsernames = [];
            if (! empty($usernames)) {
                $existingUsernameRows = $db->table('users')
                    ->select('username')
                    ->whereIn('username', $usernames)
                    ->get()
                    ->getResultArray();

                foreach ($existingUsernameRows as $row) {
                    $existingUsernames[$row['username']] = true;
                }
            }

            $existingNis = [];
            if (! empty($nisList)) {
                $existingNisRows = $db->table('siswa_profiles')
                    ->select('nis')
                    ->whereIn('nis', $nisList)
                    ->get()
                    ->getResultArray();

                foreach ($existingNisRows as $row) {
                    $existingNis[$row['nis']] = true;
                }
            }

            foreach ($parsedRows as $item) {
                $lineNo = (int) ($item['line'] ?? 0);
                $lineErrors = [];

                if (isset($existingUsernames[$item['username']])) {
                    $lineErrors[] = 'username sudah terdaftar';
                }

                if (isset($existingNis[$item['nis']])) {
                    $lineErrors[] = 'nis sudah terdaftar';
                }

                if (! empty($lineErrors)) {
                    $errors[] = 'Baris ' . $lineNo . ': ' . implode(', ', $lineErrors) . '.';
                }
            }
        }

        if (! empty($errors)) {
            return redirect()->to('/admin/kelola/siswa')
                ->with('error', $this->buildImportErrorMessage($errors));
        }

        $now = date('Y-m-d H:i:s');
        $db->transStart();

        foreach ($parsedRows as $item) {
            $db->table('users')->insert([
                'username' => $item['username'],
                'password_hash' => password_hash((string) $item['nis'], PASSWORD_DEFAULT),
                'role' => 'siswa',
                'created_at' => $now,
            ]);

            $userId = (int) $db->insertID();

            $db->table('siswa_profiles')->insert([
                'user_id' => $userId,
                'nis' => $item['nis'],
                'nama' => $item['nama'],
                'kelas' => $item['kelas'],
                'jurusan_id' => (int) $item['jurusan_id'],
                'created_at' => $now,
            ]);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to('/admin/kelola/siswa')
                ->with('error', 'Gagal mengimpor data siswa. Silakan coba lagi.');
        }

        return redirect()->to('/admin/kelola/siswa')
            ->with('success', 'Import berhasil. ' . count($parsedRows) . ' siswa ditambahkan. Password default mengikuti NIS.');
    }

    public function downloadTemplateImport()
    {
        $lines = [
            ['username', 'nama', 'kelas', 'jurusan', 'nis'],
            ['siswa001', 'Budi Santoso', 'X', 'RPL', '123456'],
            ['siswa002', 'Siti Aminah', 'XI', 'TKJ', '123457'],
        ];

        $stream = fopen('php://temp', 'rb+');
        foreach ($lines as $line) {
            fputcsv($stream, $line, ';');
        }
        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="template-import-siswa.csv"')
            ->setBody("\xEF\xBB\xBF" . $csv);
    }

    public function deleteSiswa(int $profileId)
    {
        $db = \Config\Database::connect();

        $siswa = $db->table('siswa_profiles')
            ->select('id, user_id')
            ->where('id', $profileId)
            ->get()
            ->getRowArray();

            if (! $siswa) {
                return redirect()->to('/admin/kelola/siswa')->with('error', 'Data siswa tidak ditemukan.');
            }

            $hasLaporan = $db->table('laporan')
                ->where('user_id', $siswa['user_id'])
                ->countAllResults() > 0;

            if ($hasLaporan) {
                return redirect()->to('/admin/kelola/siswa')->with('error', 'Siswa ini tidak dapat dihapus karena sudah memiliki data laporan.');
            }

            $db->transStart();
            $db->table('siswa_profiles')->where('id', $profileId)->delete();
            $db->table('users')->where('id', $siswa['user_id'])->delete();
            $db->transComplete();

            if (! $db->transStatus()) {
                return redirect()->to('/admin/kelola/siswa')->with('error', 'Gagal menghapus data siswa. Silakan coba lagi.');
            }
            return redirect()->to('/admin/kelola/siswa')->with('success', 'Data siswa berhasil dihapus.');
    }

    public function resetPassword(int $profileId)
    {
        $db = \Config\Database::connect();

        $siswa = $db->table('siswa_profiles')
            ->select('siswa_profiles.id, siswa_profiles.user_id, siswa_profiles.nis, siswa_profiles.nama')
            ->where('siswa_profiles.id', $profileId)
            ->get()
            ->getRowArray();

        if (! $siswa) {
            return redirect()->to('/admin/kelola/siswa')->with('error', 'Data siswa tidak ditemukan.');
        }

        $newPassword = (string) $siswa['nis'];

        $ok = $db->table('users')
            ->where('id', (int) $siswa['user_id'])
            ->where('role', 'siswa')
            ->update([
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            ]);

        if (! $ok) {
            return redirect()->to('/admin/kelola/siswa')->with('error', 'Gagal reset password siswa.');
        }

        return redirect()->to('/admin/kelola/siswa')->with(
            'success',
            'Password siswa ' . $siswa['nama'] . ' berhasil direset ke NIS.'
        );
    }

    private function isCsvRowEmpty(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private function buildImportErrorMessage(array $errors): string
    {
        $total = count($errors);
        $preview = array_slice($errors, 0, 4);
        $message = 'Import gagal. Ditemukan ' . $total . ' masalah: ' . implode(' ', $preview);

        if ($total > 4) {
            $message .= ' ...';
        }

        return $message;
    }
}