<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('styles/admin/kelola/kelola-siswa.css') ?>">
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
                <h1>Kelola Akun Siswa</h1>
                <p>Daftarkan akun siswa, atur ulang password saat diperlukan, dan kelola data akun dengan aman.</p>
            </div>
        </header>
        <div class="c-form-table">
            <div class="overlay" id="formOverlay">
                <div class="form-daftar">
                    <div class="form-header">
                        <p>Registrasi akun siswa</p>
                        <button class="close" type="button">&times;</button>
                    </div>

                    <form action="<?= base_url('admin/kelola/siswa/add-siswa') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-grid">
                            <div class="form-username form-input">
                                <i data-lucide="user" style="width: 24px; height: 24px;"></i>
                                <input type="text" name="username" placeholder="Username" required>
                            </div>
                            <div class="form-nama form-input">
                                <i data-lucide="user-round" style="width: 24px; height: 24px;"></i>
                                <input type="text" name="nama" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="form-kelas form-input">
                                <i data-lucide="graduation-cap" style="width: 24px; height: 24px;"></i>
                                <select name="kelas" required>
                                    <option value="">-- Pilih kelas --</option>
                                    <option value="X">X</option>
                                    <option value="XI">XI</option>
                                    <option value="XII">XII</option>
                                </select>
                            </div>
                            <div class="form-jurusan form-input">
                                <i data-lucide="book-open" style="width: 24px; height: 24px;"></i>
                                <select name="jurusan_id" required>
                                    <option value="">-- Pilih jurusan --</option>
                                    <?php foreach (($jurusan ?? []) as $j): ?>
                                        <option value="<?= $j['id'] ?>"><?= esc($j['nama_jurusan']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-nis form-input">
                                <i data-lucide="id-card" style="width: 24px; height: 24px;"></i>
                                <input type="text" name="nis" placeholder="NIS" required>
                            </div>
                            <div class="form-password form-input">
                                <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
                                <input type="password" name="password" placeholder="Password" required>
                            </div>
                        </div>
                        <button class="btn-regis" type="submit">Registrasi</button>
                    </form>

                    <hr class="form-divider">

                    <div class="import-head">
                        <p>Import data siswa</p>
                        <a href="<?= base_url('/admin/kelola/siswa/template') ?>">Unduh template CSV</a>
                    </div>
                    <form action="<?= base_url('/admin/kelola/siswa/import') ?>" method="post" enctype="multipart/form-data" class="form-import">
                        <?= csrf_field() ?>
                        <div class="import-file">
                            <i data-lucide="file-up" style="width: 22px; height: 22px;"></i>
                            <input type="file" name="file_siswa" accept=".csv,text/csv" required>
                        </div>
                        <p class="import-note">Kolom wajib: username;nama;kelas;jurusan;nis. Password otomatis menggunakan NIS.</p>
                        <button class="btn-import" type="submit">Import CSV</button>
                    </form>
                </div>
            </div>

            <div class="table-container">
                <div class="table-head">
                    <h2>Daftar Akun Siswa</h2>
                    <p>Gunakan pencarian dan filter kelas/jurusan untuk mempercepat pencarian data.</p>
                </div>
                <div class="table-head-action">
                    <form class="table-filter" action="<?= base_url('/admin/kelola/siswa') ?>" method="get">
                        <input type="text" name="q" placeholder="Cari nama / NIS / username..." value="<?= esc($filters['q'] ?? '') ?>">
                        <select name="kelas">
                            <option value="">Semua Kelas</option>
                            <option value="X" <?= ($filters['kelas'] ?? '') === 'X' ? 'selected' : '' ?>>X</option>
                            <option value="XI" <?= ($filters['kelas'] ?? '') === 'XI' ? 'selected' : '' ?>>XI</option>
                            <option value="XII" <?= ($filters['kelas'] ?? '') === 'XII' ? 'selected' : '' ?>>XII</option>
                        </select>
                        <select name="jurusan_id">
                            <option value="">Semua Jurusan</option>
                            <?php foreach (($jurusan ?? []) as $j): ?>
                                <option value="<?= (int) $j['id'] ?>" <?= (string) ($filters['jurusan_id'] ?? '') === (string) $j['id'] ? 'selected' : '' ?>>
                                    <?= esc($j['nama_jurusan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Filter</button>
                        <a href="<?= base_url('/admin/kelola/siswa') ?>">Reset</a>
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
                                <th>NIS</th>
                                <th>Username</th>
                                <th>Nama</th>
                                <th>Kelas</th>
                                <th>Jurusan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (! empty($siswa)): ?>
                                <?php foreach ($siswa as $row): ?>
                                    <tr>
                                        <td class="cell-ellipsis" style="font-weight: 600;" title="<?= esc($row['nis']) ?>"><?= esc($row['nis']) ?></td>
                                        <td class="cell-ellipsis" title="<?= esc($row['username'] ?? '-') ?>"><?= esc($row['username'] ?? '-') ?></td>
                                        <td class="cell-ellipsis" title="<?= esc($row['nama']) ?>"><?= esc($row['nama']) ?></td>
                                        <td><?= esc($row['kelas']) ?></td>
                                        <td class="cell-ellipsis" title="<?= esc($row['nama_jurusan']) ?>"><?= esc($row['nama_jurusan']) ?></td>
                                        <td class="cell-aksi">
                                            <div class="aksi-wrap">
                                                <form action="<?= base_url('/admin/kelola/siswa/reset-password/' . $row['id']) ?>" method="post" onsubmit="return confirm('Reset password siswa ini ke NIS?')">
                                                    <?= csrf_field() ?>
                                                    <button class="btn-reset" type="submit">Reset Password</button>
                                                </form>
                                                <form action="<?= base_url('/admin/kelola/siswa/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus akun siswa ini? Tindakan ini tidak dapat dibatalkan.')">
                                                    <?= csrf_field() ?>
                                                    <button class="btn-action" type="submit">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; color:#666;">Tidak ada data siswa sesuai filter.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <script src="https://unpkg.com/lucide@latest"></script>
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