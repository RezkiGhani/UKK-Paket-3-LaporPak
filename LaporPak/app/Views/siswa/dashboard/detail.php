<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
    <link rel="stylesheet" href="<?= base_url('styles/siswa/dashboard/detail.css') ?>">
</head>

<body>
    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');

    $kelasJurusan = trim((string) ($laporan['kelas'] ?? ''));
    if (! empty($laporan['nama_jurusan'])) {
        $kelasJurusan .= ' ' . $laporan['nama_jurusan'];
    }

    $statusRaw = (string) ($laporan['status'] ?? '');
    $statusText = ucfirst($statusRaw !== '' ? $statusRaw : 'diajukan');
    $statusClass = 'status-diajukan';

    if ($statusRaw === 'diproses') {
        $statusClass = 'status-diproses';
    } elseif ($statusRaw === 'selesai') {
        $statusClass = 'status-selesai';
    } elseif ($statusRaw === 'ditolak') {
        $statusClass = 'status-ditolak';
    }

    $tanggalLaporan = '-';
    if (! empty($laporan['created_at'])) {
        $timestamp = strtotime((string) $laporan['created_at']);
        if ($timestamp !== false) {
            $tanggalLaporan = date('d M Y', $timestamp);
        }
    }

    $fotoPath = ltrim((string) ($laporan['foto_bukti'] ?? ''), '/');
    $hasFotoBukti = $fotoPath !== '' && is_file(FCPATH . $fotoPath);
    $fotoInfoText = $fotoPath === ''
        ? 'Anda belum mengunggah foto bukti pada laporan ini.'
        : 'File foto bukti tidak ditemukan di server.';
    ?>

    <div class="container-content">
        <header>
            <div class="header-kiri">
                <a href="<?= base_url('/siswa/dashboard') ?>" class="btn-back"><img src="<?= base_url('images/icon/arrow.png') ?>" alt=""> Kembali</a>
                <p>Detail Laporan</p>
            </div>
            <div class="header-kanan">
                <img src="<?= base_url('images/logo/logo-sekolah.png') ?>" alt="" style="height: 6.25rem; width: auto;">
            </div>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>

        <div class="container-detail">
            <div class="c-detail-siswa">
                <div class="detail-siswa">

                    <div class="detail-siswa-header">
                        <div class="detail-siswa-judul">
                            <p class="report-title"><?= esc((string) ($laporan['judul'] ?? '-')) ?></p>
                        </div>
                        <div class="detail-siswa-id-tanggal">
                            <p class="report-id">#<?= str_pad((string) ($laporan['id'] ?? 0), 4, '0', STR_PAD_LEFT) ?></p>
                            <span>&bull;</span>
                            <p class="report-date"><?= esc($tanggalLaporan) ?></p>
                        </div>
                    </div>

                    <div class="detail-siswa-identitas">
                        <div class="detail-row">
                            <p class="label">Nama Pelapor</p>
                            <p class="value"><?= esc($laporan['nama_siswa'] ?? '-') ?></p>
                        </div>

                        <div class="detail-row">
                            <p class="label">Kelas</p>
                            <p class="value"><?= esc($kelasJurusan !== '' ? $kelasJurusan : '-') ?></p>
                        </div>

                    </div>

                    <div class="detail-siswa-laporan">
                        <div class="detail-row">
                            <p class="label">Kategori Laporan</p>
                            <p class="value"><?= esc((string) ($laporan['nama_kategori'] ?? '-')) ?></p>
                        </div>
                        <div class="detail-row">
                            <p class="label">Lokasi</p>
                            <p class="value"><?= esc($laporan['nama_lokasi'] ?? '-') ?></p>
                        </div>
                        <div class="detail-row">
                            <p class="label">Detail Lokasi</p>
                            <p class="value"><?= esc($laporan['detail_lokasi'] ?? '-') ?></p>
                        </div>
                    </div>

                    <div class="detail-deskripsi">
                        <p class="label">Deskripsi</p>
                        <p class="value"><?= nl2br(esc((string) ($laporan['deskripsi'] ?? '-'))) ?></p>
                    </div>

                    <?php if (($laporan['status'] ?? '') === 'diajukan'): ?>
                        <div class="edit-action-wrap">
                            <a href="<?= base_url('/siswa/laporan/edit/' . (int) ($laporan['id'] ?? 0)) ?>" class="btn-edit-laporan">Edit Laporan</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="detail-siswa-kanan">
                    <div class="detail-foto">
                        <p class="label">Bukti foto</p>
                        <div class="foto-box <?= $hasFotoBukti ? '' : 'foto-empty-state' ?>">
                            <?php if ($hasFotoBukti): ?>
                                <img src="<?= base_url($fotoPath) ?>" alt="Foto bukti">
                            <?php else: ?>
                                <div class="foto-empty">
                                    <p class="foto-empty-title">Foto bukti tidak tersedia</p>
                                    <p class="foto-empty-text"><?= esc($fotoInfoText) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="detail-divider">

            <div class="detail-admin">
                <div class="detail-admin-status">
                    <p class="label-status">Status</p>
                    <p class="value-status <?= esc($statusClass) ?>"><?= esc($statusText) ?></p>
                    <?php if (! empty($laporan['status_updated_at']) && (string) ($laporan['status_updated_at'] ?? '') !== (string) ($laporan['created_at'] ?? '')): ?>
                        <p class="status-time">Diubah pada: <?= esc(date('d M Y H:i', strtotime((string) $laporan['status_updated_at']))) ?></p>
                    <?php endif; ?>
                </div>

                <div class="last-feedback">
                    <p class="last-feedback-title">Feedback Terakhir</p>
                    <p class="last-feedback-value">
                        <?php if (! empty($feedback['isi_feedback'])): ?>
                            <?= nl2br(esc((string) $feedback['isi_feedback'])) ?>
                            <?php if (! empty($feedback['created_at'])): ?>
                                <br><span class="last-feedback-meta">
                                    <?= esc(! empty($feedback['nama_admin']) ? $feedback['nama_admin'] . ' - ' : '') ?>
                                    <?= esc(date('d M Y H:i', strtotime((string) $feedback['created_at']))) ?>
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            Belum ada feedback dari admin.
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>




