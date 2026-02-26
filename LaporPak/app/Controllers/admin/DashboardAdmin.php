<?php

namespace App\Controllers\admin;

use App\Controllers\BaseController;

class DashboardAdmin extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $q = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $kategoriId = (string) $this->request->getGet('kategori_id');
        $lokasiId = (string) $this->request->getGet('lokasi_id');
        $periode = trim((string) $this->request->getGet('periode'));
        $startDate = trim((string) $this->request->getGet('start_date'));
        $endDate = trim((string) $this->request->getGet('end_date'));
        $perPageRaw = (string) $this->request->getGet('per_page');
        $pageRaw = (string) $this->request->getGet('page');

        $allowedStatus = ['diajukan', 'diproses', 'selesai', 'ditolak'];
        $allowedPeriode = ['hari_ini', 'minggu_ini', 'bulan_ini'];
        $allowedPerPage = [5, 10, 25, 50, 100];

        if (! in_array($status, $allowedStatus, true)) {
            $status = '';
        }

        if (! ctype_digit($kategoriId)) {
            $kategoriId = '';
        }

        if (! ctype_digit($lokasiId)) {
            $lokasiId = '';
        }

        if (! in_array($periode, $allowedPeriode, true)) {
            $periode = '';
        }

        $perPage = ctype_digit($perPageRaw) ? (int) $perPageRaw : 10;
        if (! in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $page = ctype_digit($pageRaw) ? (int) $pageRaw : 1;
        if ($page < 1) {
            $page = 1;
        }

        $isValidDate = static function (string $value): bool {
            if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return false;
            }

            $d = \DateTime::createFromFormat('Y-m-d', $value);
            return $d && $d->format('Y-m-d') === $value;
        };

        if ($startDate !== '' && ! $isValidDate($startDate)) {
            $startDate = '';
        }

        if ($endDate !== '' && ! $isValidDate($endDate)) {
            $endDate = '';
        }

        // Date range lebih prioritas dibanding filter periode cepat.
        if ($startDate !== '' || $endDate !== '') {
            $periode = '';
        }

        $builder = $db->table('laporan')
            ->select('laporan.id, laporan.judul, laporan.detail_lokasi, laporan.deskripsi, laporan.status, laporan.created_at, kategori_lokasi.nama_lokasi, kategori_laporan.nama_kategori, siswa_profiles.nama AS nama_siswa')
            ->join('kategori_lokasi', 'kategori_lokasi.id = laporan.lokasi_id', 'left')
            ->join('kategori_laporan', 'kategori_laporan.id = laporan.kategori_id', 'left')
            ->join('siswa_profiles', 'siswa_profiles.user_id = laporan.user_id', 'left');

        if ($q !== '') {
            $qId = ltrim($q, '#');

            $builder->groupStart()
                ->like('laporan.judul', $q)
                ->orLike('laporan.deskripsi', $q)
                ->orLike('kategori_lokasi.nama_lokasi', $q)
                ->orLike('kategori_laporan.nama_kategori', $q)
                ->orLike('siswa_profiles.nama', $q);

            // Support pencarian ID seperti 1, 0001, atau #0001.
            if ($qId !== '' && ctype_digit($qId)) {
                $builder->orWhere('laporan.id', (int) $qId);
            }

            $builder->groupEnd();
        }

        if ($status !== '') {
            $builder->where('laporan.status', $status);
        }

        if ($kategoriId !== '') {
            $builder->where('laporan.kategori_id', (int) $kategoriId);
        }

        if ($lokasiId !== '') {
            $builder->where('laporan.lokasi_id', (int) $lokasiId);
        }

        if ($startDate !== '' || $endDate !== '') {
            if ($startDate !== '') {
                $builder->where('laporan.created_at >=', $startDate . ' 00:00:00');
            }

            if ($endDate !== '') {
                $builder->where('laporan.created_at <=', $endDate . ' 23:59:59');
            }
        } elseif ($periode === 'hari_ini') {
            $builder->where('DATE(laporan.created_at)', date('Y-m-d'));
        } elseif ($periode === 'minggu_ini') {
            $start = (new \DateTime('monday this week'))->format('Y-m-d 00:00:00');
            $end = (new \DateTime('sunday this week'))->format('Y-m-d 23:59:59');
            $builder->where('laporan.created_at >=', $start)->where('laporan.created_at <=', $end);
        } elseif ($periode === 'bulan_ini') {
            $start = date('Y-m-01 00:00:00');
            $end = date('Y-m-t 23:59:59');
            $builder->where('laporan.created_at >=', $start)->where('laporan.created_at <=', $end);
        }

        $countBuilder = clone $builder;
        $totalRows = (int) $countBuilder->countAllResults();
        unset($countBuilder);

        $totalPages = max(1, (int) ceil($totalRows / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * $perPage;

        $laporan = $builder
            ->orderBy('laporan.created_at', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        $from = $totalRows === 0 ? 0 : ($offset + 1);
        $to = $totalRows === 0 ? 0 : min($offset + $perPage, $totalRows);

        $lokasiOptions = $db->table('kategori_lokasi')
            ->select('id, nama_lokasi')
            ->orderBy('nama_lokasi', 'ASC')
            ->get()
            ->getResultArray();

        $kategoriOptions = $db->table('kategori_laporan')
            ->select('id, nama_kategori')
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        $countDiajukan = $db->table('laporan')
            ->where('status', 'diajukan')
            ->countAllResults();

        $countDiproses = $db->table('laporan')
            ->where('status', 'diproses')
            ->countAllResults();

        $countSelesai = $db->table('laporan')
            ->where('status', 'selesai')
            ->countAllResults();

        $countDitolak = $db->table('laporan')
            ->where('status', 'ditolak')
            ->countAllResults();

        return view('admin/dashboard/dashboard-admin', [
            'laporan' => $laporan,
            'lokasiOptions' => $lokasiOptions,
            'kategoriOptions' => $kategoriOptions,
            'filters' => [
                'q' => $q,
                'status' => $status,
                'kategori_id' => $kategoriId,
                'lokasi_id' => $lokasiId,
                'periode' => $periode,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'per_page' => $perPage,
            ],
            'pagination' => [
                'total_rows' => $totalRows,
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => $totalPages,
                'from' => $from,
                'to' => $to,
            ],
            'perPageOptions' => $allowedPerPage,
            'countDiajukan' => $countDiajukan,
            'countDiproses' => $countDiproses,
            'countSelesai' => $countSelesai,
            'countDitolak' => $countDitolak,
        ]);
    }

    public function deleteLaporan(int $id)
    {
        $db = \Config\Database::connect();

        $laporan = $db->table('laporan')
            ->select('id, foto_bukti')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (! $laporan) {
            return redirect()->to('/admin/dashboard')->with('error', 'Laporan tidak ditemukan.');
        }

        $db->transStart();
        $db->table('feedback')->where('laporan_id', $id)->delete();
        $db->table('laporan')->where('id', $id)->delete();
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->to('/admin/dashboard')->with('error', 'Gagal menghapus laporan. Silakan coba lagi.');
        }

        $fotoPath = ltrim((string) ($laporan['foto_bukti'] ?? ''), '/\\');
        if ($fotoPath !== '' && str_starts_with($fotoPath, 'uploads/laporan/') && is_file(FCPATH . $fotoPath)) {
            @unlink(FCPATH . $fotoPath);
        }

        return redirect()->to('/admin/dashboard')->with('success', 'Laporan berhasil dihapus.');
    }
}