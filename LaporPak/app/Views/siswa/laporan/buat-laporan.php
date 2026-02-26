<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="<?= base_url('styles/siswa/laporan/buat-laporan.css'); ?>">
</head>

<body>
    <?= $this->include('widget/siswa/nav-siswa') ?>
    <?php
    $error = session()->getFlashdata('error');
    $success = session()->getFlashdata('success');
    ?>

    <div class="container-content">
        <header>
            <div class="judul">
                <h1>Buat Laporan</h1>
                <p>Laporkan masalah sarana/prasarana dengan detail yang jelas.</p>
            </div>
        </header>

        <div class="workflow-hint">
            <p class="workflow-title">Panduan isi laporan</p>
            <div class="workflow-list">
                <p>1) Isi judul singkat dan mudah dipahami.</p>
                <p>2) Pilih kategori, lokasi, lalu tulis detail lokasi secara spesifik.</p>
                <p>3) Tambahkan deskripsi dan foto bukti agar verifikasi admin lebih cepat.</p>
            </div>
        </div>

        <div class="container-form">
            <form class="buat-laporan" action="<?= base_url('/siswa/buat-laporan') ?>" method="post" enctype="multipart/form-data">

                <?= csrf_field() ?>

                <?php if ($error): ?>
                    <div class="alert alert-error"><?= esc($error) ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <strong>Berhasil.</strong> <?= esc($success) ?>
                    </div>
                <?php endif; ?>

                <div class="form-judul-laporan form-row">
                    <label for="judul">Judul Laporan<span>*</span></label>
                    <input class="input-detail" type="text" id="judul" name="judul" placeholder="Masukkan judul laporan" value="<?= old('judul') ?>" required>
                </div>
                <div class="form-kategori">
                    <div class="form-kategori-laporan">
                        <label for="kategori_id">Kategori Laporan<span>*</span></label>
                        <select name="kategori_id" id="kategori_id" class="kategori-laporan" required>
                            <option value="">-- Pilih Kategori Laporan --</option>
                            <?php foreach (($kategoriOptions ?? []) as $item): ?>
                                <option value="<?= $item['id'] ?>" <?= old('kategori_id') == $item['id'] ? 'selected' : '' ?>>
                                    <?= esc($item['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-kategori-lokasi">
                        <label for="lokasi_id">Lokasi<span>*</span></label>
                        <select name="lokasi_id" id="lokasi_id" class="lokasi" required>
                            <option value="">-- Pilih Lokasi --</option>
                            <?php foreach (($lokasi ?? []) as $item): ?>
                                <option value="<?= $item['id'] ?>" <?= old('lokasi_id') == $item['id'] ? 'selected' : '' ?>>
                                    <?= esc($item['nama_lokasi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <label for="detail_lokasi">Detail Lokasi<span>*</span></label>
                    <input
                        class="input-detail"
                        type="text"
                        id="detail_lokasi"
                        name="detail_lokasi"
                        placeholder="Contoh: Dekat pintu belakang kelas XI RPL 2"
                        value="<?= old('detail_lokasi') ?>"
                        required>
                </div>

                <div class="form-row">
                    <label for="deskripsi">Deskripsi Laporan<span>*</span></label>
                    <textarea class="input-detail" id="deskripsi" name="deskripsi" rows="5" required><?= old('deskripsi') ?></textarea>
                </div>

                <div class="form-img">
                    <div class="form-input-img">
                        <label for="foto_bukti">Unggah Foto Bukti (opsional)</label>
                        <input type="file" id="foto_bukti" name="foto_bukti" accept=".jpg,.jpeg,.png,.webp,image/*">
                        <p class="upload-note">Format: JPG/PNG/WEBP. Maksimal 2MB.</p>
                    </div>
                    <div class="form-display-img">
                        <p>Preview foto</p>
                        <div class="img-box">
                            <p class="preview-empty" id="preview-empty">Belum ada foto.</p>
                            <img id="preview-foto" data-original-src="" style="display:none;" alt="Preview foto">
                        </div>
                    </div>
                </div>

                <div class="form-row btn-submit">
                    <button type="submit">Kirim Laporan</button>
                </div>
            </form>
        </div>
    </div>


    <script>
        const fotoInput = document.getElementById('foto_bukti');
        const preview = document.getElementById('preview-foto');
        const previewEmpty = document.getElementById('preview-empty');

        const restorePreview = () => {
            const originalSrc = preview.dataset.originalSrc || '';
            if (originalSrc !== '') {
                preview.src = originalSrc;
                preview.style.display = 'block';
                if (previewEmpty) previewEmpty.style.display = 'none';
                return;
            }
            preview.removeAttribute('src');
            preview.style.display = 'none';
            if (previewEmpty) previewEmpty.style.display = 'block';
        };

        fotoInput.addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (!file) {
                restorePreview();
                return;
            }

            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar');
                event.target.value = '';
                restorePreview();
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if (previewEmpty) previewEmpty.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>

</html>
