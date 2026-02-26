<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('styles/admin/kelola/kategori/kelola-lokasi.css') ?>">
    <title>Kelola Kategori Lokasi</title>
</head>

<body>
    <?= $this->include('widget/admin/drawer-admin.php') ?>

    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');
    ?>

    <div class="container-content">
        <header>
            <div class="header-judul">
                <h1>Kelola Kategori Lokasi</h1>
                <div class="master-nav">
                    <a href="<?= base_url('admin/kelola/kategori/lokasi') ?>" class="active">Kategori Lokasi</a>
                    <a href="<?= base_url('admin/kelola/kategori/laporan') ?>">Kategori Laporan</a>
                </div>
            </div>
        </header>

        <div class="c-form-table">
            <div class="form-daftar">
                <div class="form-header">
                    <p>Tambahkan kategori lokasi</p>
                </div>

                <form action="<?= base_url('admin/kelola/kategori/lokasi/add-lokasi') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="form-input">
                        <input id="nama_lokasi" type="text" name="nama_lokasi" placeholder="Masukkan nama lokasi" value="<?= old('nama_lokasi') ?>" required>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?= esc($error) ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= esc($success) ?></div>
                    <?php endif; ?>

                    <button class="btn-regis" type="submit">Tambah Lokasi</button>
                </form>
            </div>

            <div class="table-container">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($lokasi)): ?>
                            <?php $no = 1;
                            foreach ($lokasi as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama_lokasi']) ?></td>
                                    <td>
                                        <form action="<?= base_url('admin/kelola/kategori/lokasi/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus kategori lokasi ini? Pastikan tidak sedang dipakai laporan.')">
                                            <?= csrf_field() ?>
                                            <button class="btn-action" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="empty-state">Belum ada data lokasi.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>
