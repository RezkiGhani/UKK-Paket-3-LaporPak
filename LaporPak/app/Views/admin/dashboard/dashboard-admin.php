<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="<?= base_url('styles/admin/dashboard/dashboard-admin.css') ?>">
</head>

<body>
    <?= $this->include('widget/admin/drawer-admin.php') ?>

    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');

    $pagination = $pagination ?? [
        'total_rows' => 0,
        'per_page' => 10,
        'current_page' => 1,
        'total_pages' => 1,
        'from' => 0,
        'to' => 0,
    ];
    $perPageOptions = $perPageOptions ?? [5, 10, 25, 50, 100];
    $currentPerPage = (int) ($filters['per_page'] ?? $pagination['per_page'] ?? 10);

    $queryBase = [
        'q' => (string) ($filters['q'] ?? ''),
        'status' => (string) ($filters['status'] ?? ''),
        'kategori_id' => (string) ($filters['kategori_id'] ?? ''),
        'lokasi_id' => (string) ($filters['lokasi_id'] ?? ''),
        'periode' => (string) ($filters['periode'] ?? ''),
        'start_date' => (string) ($filters['start_date'] ?? ''),
        'end_date' => (string) ($filters['end_date'] ?? ''),
        'per_page' => $currentPerPage,
    ];

    $buildPageUrl = static function (int $targetPage) use ($queryBase): string {
        $query = $queryBase;
        $query['page'] = $targetPage;
        return base_url('/admin/dashboard') . '?' . http_build_query($query);
    };

    $firstPage = max(1, ((int) $pagination['current_page']) - 2);
    $lastPage = min((int) $pagination['total_pages'], ((int) $pagination['current_page']) + 2);
    ?>

    <div class="container-content">
        <div class="c-header">
            <h1>Dashboard</h1>
            <p>Kelola laporan masuk, ubah status, dan kirim umpan balik dengan alur yang jelas.</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>

        <div class="container-box">
            <div class="box box-1">
                <p>Total laporan yang <span>diajukan</span></p>
                <p><?= (int) ($countDiajukan ?? 0) ?></p>
            </div>
            <div class="box box-2">
                <p>Total laporan yang <span>sedang dikerjakan</span></p>
                <p><?= (int) ($countDiproses ?? 0) ?></p>
            </div>
            <div class="box box-3">
                <p>Total laporan yang <span>telah terselesaikan</span></p>
                <p><?= (int) ($countSelesai ?? 0) ?></p>
            </div>
            <div class="box box-4">
                <p>Total laporan yang <span>ditolak</span></p>
                <p><?= (int) ($countDitolak ?? 0) ?></p>
            </div>
        </div>
        <div class="table-head">
            <h2>Daftar Laporan</h2>
            <p>Gunakan pencarian dan filter untuk menemukan laporan lebih cepat.</p>
        </div>
        <div class="container-filter">
            <form class="filter-search" action="<?= base_url('/admin/dashboard') ?>" method="get">
                <input type="text" name="q" placeholder="Cari laporan..." value="<?= esc($filters['q'] ?? '') ?>">

                <input type="hidden" name="status" value="<?= esc($filters['status'] ?? '') ?>">
                <input type="hidden" name="kategori_id" value="<?= esc($filters['kategori_id'] ?? '') ?>">
                <input type="hidden" name="lokasi_id" value="<?= esc($filters['lokasi_id'] ?? '') ?>">
                <input type="hidden" name="periode" value="<?= esc($filters['periode'] ?? '') ?>">
                <input type="hidden" name="start_date" value="<?= esc($filters['start_date'] ?? '') ?>">
                <input type="hidden" name="end_date" value="<?= esc($filters['end_date'] ?? '') ?>">
                <input type="hidden" name="per_page" value="<?= esc((string) $currentPerPage) ?>">

                <button type="submit">
                    <img src="<?= base_url('images/icon/search.png') ?>" alt="" style="width: 24px; height: 24px;">Cari
                </button>
            </form>

            <div class="filter-sort">
                <button id="openFilter" type="button">
                    <img src="<?= base_url('images/icon/filter.png') ?>" alt="" style="width: 24px; height: 24px;">Buka Filter
                </button>
            </div>
        </div>



        <div class="table-container">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>ID</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! empty($laporan)): ?>
                        <?php $no = max(1, (int) ($pagination['from'] ?? 1));
                        foreach ($laporan as $row): ?>
                            <?php
                            $status = (string) ($row['status'] ?? '');
                            $statusClass = 'status-diajukan';
                            if ($status === 'diproses') {
                                $statusClass = 'status-diproses';
                            } elseif ($status === 'selesai') {
                                $statusClass = 'status-selesai';
                            } elseif ($status === 'ditolak') {
                                $statusClass = 'status-ditolak';
                            }
                            ?>
                            <tr>
                                <td style="font-weight: 600;"><?= $no++ ?>.</td>
                                <td style="font-weight: bold;">#<?= str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT) ?></td>
                                <td style="width: 250px;">
                                    <div style="font-weight: bold;"><?= esc($row['judul']) ?></div>
                                    <div style="font-size: 11px; color: #6b7280;">
                                        <?= esc(mb_strimwidth((string) $row['deskripsi'], 0, 60, '...')) ?>
                                    </div>
                                </td>
                                <td><?= esc($row['nama_kategori'] ?? '-') ?></td>
                                <td><?= esc($row['nama_lokasi'] ?? '-') ?></td>
                                <td><?= esc(date('d M Y', strtotime((string) $row['created_at']))) ?></td>
                                <td><?= esc($row['nama_siswa'] ?? '-') ?></td>
                                <td><span class="status-pill <?= esc($statusClass) ?>"><?= esc(ucfirst($status)) ?></span></td>
                                <td>
                                    <div class="aksi-group">
                                        <a href="<?= base_url('/admin/dashboard/detail/' . $row['id']) ?>" class="btn-action">Detail</a>
                                        <form action="<?= base_url('/admin/dashboard/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus laporan ini? Data laporan dan feedback terkait akan ikut hilang.')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" style="text-align:center; color:#6b7280;">Tidak ada data laporan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ((int) ($pagination['total_rows'] ?? 0) > 0): ?>
            <div class="table-pagination">
                <p class="pagination-info">
                    Menampilkan <?= (int) ($pagination['from'] ?? 0) ?>-<?= (int) ($pagination['to'] ?? 0) ?>
                    dari <?= (int) ($pagination['total_rows'] ?? 0) ?> data
                </p>

                <div class="pagination-actions">
                    <form class="per-page-form" action="<?= base_url('/admin/dashboard') ?>" method="get">
                        <input type="hidden" name="q" value="<?= esc($filters['q'] ?? '') ?>">
                        <input type="hidden" name="status" value="<?= esc($filters['status'] ?? '') ?>">
                        <input type="hidden" name="kategori_id" value="<?= esc($filters['kategori_id'] ?? '') ?>">
                        <input type="hidden" name="lokasi_id" value="<?= esc($filters['lokasi_id'] ?? '') ?>">
                        <input type="hidden" name="periode" value="<?= esc($filters['periode'] ?? '') ?>">
                        <input type="hidden" name="start_date" value="<?= esc($filters['start_date'] ?? '') ?>">
                        <input type="hidden" name="end_date" value="<?= esc($filters['end_date'] ?? '') ?>">

                        <label for="admin-per-page">Tampilkan</label>
                        <select id="admin-per-page" name="per_page" onchange="this.form.submit()">
                            <?php foreach ($perPageOptions as $option): ?>
                                <option value="<?= (int) $option ?>" <?= (int) $currentPerPage === (int) $option ? 'selected' : '' ?>>
                                    <?= (int) $option ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span>data</span>
                    </form>

                    <?php if ((int) ($pagination['total_pages'] ?? 1) > 1): ?>
                        <div class="pagination-links">
                            <?php if ((int) ($pagination['current_page'] ?? 1) > 1): ?>
                                <a class="page-link" href="<?= esc($buildPageUrl(((int) $pagination['current_page']) - 1)) ?>">Sebelumnya</a>
                            <?php else: ?>
                                <span class="page-link disabled">Sebelumnya</span>
                            <?php endif; ?>

                            <?php for ($pageNum = $firstPage; $pageNum <= $lastPage; $pageNum++): ?>
                                <?php if ($pageNum === (int) ($pagination['current_page'] ?? 1)): ?>
                                    <span class="page-link active"><?= $pageNum ?></span>
                                <?php else: ?>
                                    <a class="page-link" href="<?= esc($buildPageUrl($pageNum)) ?>"><?= $pageNum ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ((int) ($pagination['current_page'] ?? 1) < (int) ($pagination['total_pages'] ?? 1)): ?>
                                <a class="page-link" href="<?= esc($buildPageUrl(((int) $pagination['current_page']) + 1)) ?>">Berikutnya</a>
                            <?php else: ?>
                                <span class="page-link disabled">Berikutnya</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?= $this->include('widget/admin/filter') ?>
</body>

</html>




