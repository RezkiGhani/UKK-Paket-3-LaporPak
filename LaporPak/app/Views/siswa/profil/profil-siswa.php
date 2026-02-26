<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Siswa</title>
    <link rel="stylesheet" href="<?= base_url('styles/siswa/profil/profil-siswa.css') ?>">
</head>

<body>
    <?= $this->include('widget/siswa/nav-siswa') ?>

    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');
    $kelasJurusan = trim((string) ($profil['kelas'] ?? ''));
    if (! empty($profil['nama_jurusan'])) {
        $kelasJurusan .= ' ' . $profil['nama_jurusan'];
    }
    ?>

    <div class="container-content">
        <header>
            <h1>Profil Siswa</h1>
            <p>Kelola informasi akun dan ganti password.</p>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= esc($success) ?></div>
        <?php endif; ?>

        <div class="profil-grid">
            <section class="card identitas">
                <h2>Informasi Akun</h2>
                <div class="row">
                    <p class="label">Nama</p>
                    <p class="value"><?= esc($profil['nama'] ?? '-') ?></p>
                </div>
                <div class="row">
                    <p class="label">NIS</p>
                    <p class="value"><?= esc($profil['nis'] ?? '-') ?></p>
                </div>
                <div class="row">
                    <p class="label">Kelas</p>
                    <p class="value"><?= esc($kelasJurusan !== '' ? $kelasJurusan : '-') ?></p>
                </div>
                <div class="row">
                    <p class="label">Username</p>
                    <p class="value"><?= esc($profil['username'] ?? '-') ?></p>
                </div>
                <div class="row">
                    <p class="label">Role</p>
                    <p class="value">Siswa</p>
                </div>
            </section>

            <section class="card password">
                <h2>Ganti Password</h2>
                <form action="<?= base_url('/siswa/profil/ganti-password') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="input-group">
                        <label for="password_lama">Password Lama</label>
                        <input type="password" id="password_lama" name="password_lama" required>
                    </div>

                    <div class="input-group">
                        <label for="password_baru">Password Baru</label>
                        <input type="password" id="password_baru" name="password_baru" minlength="8" required>
                    </div>

                    <div class="input-group">
                        <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                        <input type="password" id="konfirmasi_password" name="konfirmasi_password" minlength="8" required>
                    </div>

                    <button type="submit" class="btn-submit">Simpan Password Baru</button>
                </form>
            </section>
        </div>
    </div>
</body>

</html>
