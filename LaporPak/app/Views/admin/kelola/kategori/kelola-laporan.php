<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('styles/admin/kelola/kategori/kelola-lokasi.css') ?>">
    <title>Kelola Kategori Laporan</title>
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
                <h1>Kelola Kategori Laporan</h1>
                <div class="master-nav">
                    <a href="<?= base_url('admin/kelola/kategori/lokasi') ?>">Kategori Lokasi</a>
                    <a href="<?= base_url('admin/kelola/kategori/laporan') ?>" class="active">Kategori Laporan</a>
                </div>
            </div>
        </header>

        <div class="c-form-table">
            <div class="form-daftar">
                <div class="form-header">
                    <p>Tambahkan kategori laporan</p>
                </div>

                <form action="<?= base_url('admin/kelola/kategori/laporan/add') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-input">
                        <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori" value="<?= old('nama_kategori') ?>" required>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-error"><?= esc($error) ?></div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= esc($success) ?></div>
                    <?php endif; ?>

                    <button class="btn-regis" type="submit">Tambah Kategori</button>
                </form>
            </div>

            <div class="table-container">
                <table class="tabel">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($kategoriLaporan)): ?>
                            <?php $no = 1;
                            foreach ($kategoriLaporan as $row): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($row['nama_kategori']) ?></td>
                                    <td>
                                        <form action="<?= base_url('admin/kelola/kategori/laporan/delete/' . $row['id']) ?>" method="post" onsubmit="return confirm('Hapus kategori laporan ini? Pastikan tidak sedang dipakai laporan.')">
                                            <?= csrf_field() ?>
                                            <button class="btn-action" type="submit">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="empty-state">Belum ada kategori laporan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>
