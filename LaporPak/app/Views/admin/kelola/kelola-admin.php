<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('styles/admin/kelola/kelola-admin.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/lucide@latest/dist/lucide.min.js"></script>
</head>

<body>
    <?= $this->include('widget/admin/drawer-admin.php') ?>
    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');
    $filters = $filters ?? [];
    ?>


    <div class="container-content">
        <header>
            <div class="header-judul">
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= esc($error) ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= esc($success) ?></div>
                <?php endif; ?>
                <h1>Kelola Akun Admin</h1>
                <p>Kelola akun petugas/admin yang dapat memproses laporan siswa.</p>
            </div>
        </header>
        <div class="c-form-table">
            <div class="overlay" id="formOverlay">
                <div class="form-daftar">
                    <div class="form-header">
                        <p>Registrasi Akun Admin</p>
                        <button class="close" type="button">&times;</button>
                    </div>
                    <form action="<?= base_url('/admin/kelola/admin/add-admin') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-grid">
                            <div class="form-username form-input">
                                <i data-lucide="user" style="width: 24px; height: 24px;"></i>
                                <input type="text" name="username" placeholder="Username" required>
                            </div>
                            <div class="form-nama form-input">
                                <i data-lucide="user-round" style="width: 24px; height: 24px;"></i>
                                <input type="text" name="nama" placeholder="Nama" required>
                            </div>
                            <div class="form-password form-input">
                                <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
                                <input type="password" name="password" placeholder="Password" required>
                            </div>
                        </div>
                        <button class="btn-regis" type="submit">Registrasi</button>
                    </form>
                </div>
            </div>


            <div class="table-container">
                <div class="table-head">
                    <h2>Daftar Akun Admin</h2>
                    <p>Pastikan hanya admin aktif yang memiliki akses ke dashboard pengelolaan laporan.</p>
                </div>
                <div class="table-head-action">
                    <form class="table-filter" action="<?= base_url('/admin/kelola/admin') ?>" method="get">
                        <input type="text" name="q" placeholder="Cari nama / username admin..." value="<?= esc($filters['q'] ?? '') ?>">
                        <button type="submit">Filter</button>
                        <a href="<?= base_url('/admin/kelola/admin') ?>">Reset</a>
                    </form>
                    <div class="form-sort">
                        <button id="openForm" class="btn-overlay">
                            <i data-lucide="plus-circle"></i>Tambahkan siswa
                        </button>
                    </div>
                </div>
                <div class="table-scroll">
                    <table class="tabel">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th style="text-align: left;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (! empty($admins)): ?>
                                <?php $no = 1;
                                foreach ($admins as $a): ?>
                                    <tr>
                                        <td><?= $no++ ?>.</td>
                                        <td class="cell-ellipsis" title="<?= esc($a['nama']) ?>"><?= esc($a['nama']) ?></td>
                                        <td class="cell-ellipsis" title="<?= esc($a['username'] ?? '-') ?>"><?= esc($a['username'] ?? '-') ?></td>
                                        <td class="cell-aksi">
                                            <div class="aksi-wrap">
                                                <form action="<?= base_url('/admin/kelola/admin/reset-password/' . $a['id']) ?>" method="post" onsubmit="return confirm('Reset password admin ini ke username?')">
                                                    <?= csrf_field() ?>
                                                    <button class="btn-reset" type="submit">Reset Password</button>
                                                </form>
                                                <form action="<?= base_url('/admin/kelola/admin/delete/' . $a['id']) ?>" method="post" onsubmit="return confirm('Hapus akun admin ini? Tindakan ini tidak dapat dibatalkan.')">
                                                    <?= csrf_field() ?>
                                                    <button class="btn-action" type="submit">Hapus</button>
                                                </form>
                                            </div>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" style="text-align:center; color:#666;">Tidak ada data admin sesuai filter.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
        lucide.createIcons({
            attrs: {
                'stroke': '#ffffff' // Mengatur warna garis ikon menjadi putih
            }
        });
    </script>
    <?= $this->include('widget/admin/overlayForm.php') ?>

</body>

</html>