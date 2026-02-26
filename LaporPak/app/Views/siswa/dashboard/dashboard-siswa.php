<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="<?= base_url('styles/siswa/dashboard/dashboard-siswa.css') ?>">
</head>

<body>
    <?= $this->include('widget/siswa/nav-siswa') ?>
    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');
    $countDiajukan = (int) ($countDiajukan ?? 0);
    $countDiproses = (int) ($countDiproses ?? 0);
    $countSelesai = (int) ($countSelesai ?? 0);
    $countDitolak = (int) ($countDitolak ?? 0);
    $totalLaporan = $countDiajukan + $countDiproses + $countSelesai + $countDitolak;
    ?>

    <div class="container-content">
        <div class="dashboard-head">
            <div class="c-header">
                <h1>Dashboard Siswa</h1>
                <p>Ringkasan laporan kamu dan 3 laporan terbaru.</p>
            </div>

            <div class="dashboard-actions">
                <a href="<?= base_url('/siswa/buat-laporan') ?>" class="btn-laporan"><i data-lucide="plus"></i>Buat laporan</a>
                <a href="<?= base_url('/siswa/riwayat') ?>" class="btn-riwayat"><i data-lucide="history"></i>Lihat riwayat</a>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>

        <div class="summary-note">Total laporan kamu: <strong><?= $totalLaporan ?></strong></div>

        <div class="container-box">
            <div class="box box-1">
                <p>Laporan <span>diajukan</span></p>
                <p><?= $countDiajukan ?></p>
            </div>
            <div class="box box-2">
                <p>Laporan <span>diproses</span></p>
                <p><?= $countDiproses ?></p>
            </div>
            <div class="box box-3">
                <p>Laporan <span>selesai</span></p>
                <p><?= $countSelesai ?></p>
            </div>
            <div class="box box-4">
                <p>Laporan <span>ditolak</span></p>
                <p><?= $countDitolak ?></p>
            </div>
        </div>

        <div class="section-head">
            <h2>3 Laporan Terbaru</h2>
            <a href="<?= base_url('/siswa/riwayat') ?>" class="btn-lihat-semua">Lihat semua</a>
        </div>

        <?php if (! empty($laporanTerbaru)): ?>
            <div class="table-laporan">
                <div class="table-container">
                    <table class="tabel">
                        <thead>
                            <tr>
                                <th class="col-no">No.</th>
                                <th class="col-id">ID</th>
                                <th>Judul</th>
                                <th class="col-kategori">Kategori</th>
                                <th class="col-lokasi">Lokasi</th>
                                <th class="col-tanggal">Tanggal</th>
                                <th class="col-status">Status</th>
                                <th class="col-aksi">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($laporanTerbaru as $row): ?>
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

                                $tanggal = '-';
                                $createdAt = (string) ($row['created_at'] ?? '');
                                if ($createdAt !== '') {
                                    $timestamp = strtotime($createdAt);
                                    if ($timestamp !== false) {
                                        $tanggal = date('d M Y', $timestamp);
                                    }
                                }
                                ?>
                                <tr>
                                    <td class="col-no data-strong"><?= $no++ ?>.</td>
                                    <td class="col-id data-strong">#<?= str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT) ?></td>
                                    <td>
                                        <div class="cell-title"><?= esc((string) ($row['judul'] ?? '-')) ?></div>
                                        <div class="cell-subtitle"><?= esc(mb_strimwidth((string) ($row['deskripsi'] ?? ''), 0, 55, '...')) ?></div>
                                    </td>
                                    <td class="col-kategori"><?= esc((string) ($row['nama_kategori'] ?? '-')) ?></td>
                                    <td class="col-lokasi"><?= esc((string) ($row['nama_lokasi'] ?? '-')) ?></td>
                                    <td class="col-tanggal"><?= esc($tanggal) ?></td>
                                    <td class="col-status"><span class="status-pill <?= esc($statusClass) ?>"><?= esc(ucfirst($status)) ?></span></td>
                                    <td class="col-aksi"><a href="<?= base_url('/siswa/dashboard/detail/' . $row['id']) ?>" class="btn-action">Detail</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Belum ada laporan</h3>
                <p>Mulai buat laporan pertamamu agar bisa diproses admin.</p>
                <a href="<?= base_url('/siswa/buat-laporan') ?>" class="btn-laporan"><i data-lucide="plus"></i>Buat laporan</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        lucide.createIcons({
            attrs: {
                stroke: '#000000'
            }
        });
    </script>
</body>

</html>


