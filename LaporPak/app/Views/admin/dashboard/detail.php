<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>
    <?php $detailAdminCssV = @filemtime(FCPATH . 'styles/admin/dashboard/detail.css') ?: time(); ?>
    <link rel="stylesheet" href="<?= base_url('styles/admin/dashboard/detail.css') . '?v=' . $detailAdminCssV ?>">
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
    $statusClass = 'status-diajukan';
    if ($statusRaw === 'diproses') {
        $statusClass = 'status-diproses';
    } elseif ($statusRaw === 'selesai') {
        $statusClass = 'status-selesai';
    } elseif ($statusRaw === 'ditolak') {
        $statusClass = 'status-ditolak';
    }
    $statusText = ucfirst($statusRaw !== '' ? $statusRaw : 'diajukan');
    $selectedStatus = (string) old('status', $statusRaw !== '' ? $statusRaw : 'diajukan');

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
        ? 'Pelapor tidak mengunggah foto bukti untuk laporan ini.'
        : 'File foto bukti tidak ditemukan di server.';
    ?>

    <div class="container-content">
        <header>
            <div class="header-kiri">
                <a href="<?= base_url('admin/dashboard') ?>" class="btn-back"><img src="<?= base_url('images/icon/arrow.png') ?>" alt=""> Kembali</a>
                <p>Detail Laporan & Kirim Umpan Balik</p>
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
                <div class="last-feedback">
                    <p class="last-feedback-title">Feedback Terakhir</p>
                    <p class="last-feedback-value">
                        <?php if (! empty($feedbackTerakhir['isi_feedback'])): ?>
                            <?= nl2br(esc((string) $feedbackTerakhir['isi_feedback'])) ?>
                            <?php if (! empty($feedbackTerakhir['created_at'])): ?>
                                <br><span class="last-feedback-meta">
                                    <?= esc(! empty($feedbackTerakhir['nama_admin']) ? $feedbackTerakhir['nama_admin'] . ' - ' : '') ?>
                                    <?= esc(date('d M Y H:i', strtotime((string) $feedbackTerakhir['created_at']))) ?>
                                </span>
                            <?php endif; ?>
                        <?php else: ?>
                            Belum ada feedback.
                        <?php endif; ?>
                    </p>
                </div>

                <form action="<?= base_url('admin/dashboard/detail/' . ($laporan['id'] ?? 0)) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="detail-admin-status">
                        <label for="status">Status</label>
                        <p class="status-preview-label">Status saat ini</p>
                        <p id="statusPreview" class="status-pill <?= esc($statusClass) ?>"><?= esc($statusText) ?></p>
                        <select name="status" id="status" required>
                            <option value="diajukan" <?= $selectedStatus === 'diajukan' ? 'selected' : '' ?>>Diajukan (Biru)</option>
                            <option value="diproses" <?= $selectedStatus === 'diproses' ? 'selected' : '' ?>>Diproses (Kuning)</option>
                            <option value="selesai" <?= $selectedStatus === 'selesai' ? 'selected' : '' ?>>Selesai (Hijau)</option>
                            <option value="ditolak" <?= $selectedStatus === 'ditolak' ? 'selected' : '' ?>>Ditolak (Merah)</option>
                        </select>
                        <p class="status-help">Warna status: Diajukan (Biru), Diproses (Kuning), Selesai (Hijau), Ditolak (Merah).</p>
                    </div>
                    <div class="detail-admin-feedback">
                        <label for="pesan">Umpan Balik</label>
                        <textarea name="pesan" id="pesan" rows="5" placeholder="Ketik umpan balik untuk pelapor..."><?= esc(old('pesan')) ?></textarea>
                    </div>
                    <button type="submit">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const statusSelect = document.getElementById('status');
            const statusPreview = document.getElementById('statusPreview');
            if (!statusSelect || !statusPreview) return;

            const classMap = {
                diajukan: 'status-diajukan',
                diproses: 'status-diproses',
                selesai: 'status-selesai',
                ditolak: 'status-ditolak',
            };

            const updatePreview = () => {
                const value = statusSelect.value || 'diajukan';
                statusPreview.classList.remove('status-diajukan', 'status-diproses', 'status-selesai', 'status-ditolak');
                statusPreview.classList.add(classMap[value] || 'status-diajukan');
                statusPreview.textContent = value.charAt(0).toUpperCase() + value.slice(1);
            };

            statusSelect.addEventListener('change', updatePreview);
            updatePreview();
        })();
    </script>
</body>

</html>


