<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan</title>
    <link rel="stylesheet" href="<?= base_url('styles/siswa/laporan/edit-laporan.css'); ?>">
</head>

<body>
    <?= $this->include('widget/siswa/nav-siswa') ?>

    <?php
    $currentFoto = ltrim((string) ($laporan['foto_bukti'] ?? ''), '/');
    ?>

    <div class="container-content">
        <header>
            <div class="judul">
                <h1>Edit Laporan</h1>
                <p>Hanya laporan dengan status diajukan yang dapat diubah.</p>
            </div>
        </header>

        <div class="container-form">
            <form action="<?= base_url('/siswa/laporan/edit/' . (int) ($laporan['id'] ?? 0)) ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>

                <div class="form-judul-laporan form-row">
                    <label for="judul">Judul Laporan<span>*</span></label>
                    <input class="input-detail" type="text" id="judul" name="judul" value="<?= old('judul', (string) ($laporan['judul'] ?? '')) ?>" required>
                </div>

                <div class="form-kategori">
                    <div class="form-kategori-laporan">
                        <label for="kategori_id">Kategori Laporan<span>*</span></label>
                        <select name="kategori_id" id="kategori_id" class="kategori-laporan" required>
                            <option value="">-- Pilih Kategori Laporan --</option>
                            <?php foreach (($kategoriOptions ?? []) as $item): ?>
                                <option
                                    value="<?= (int) $item['id'] ?>"
                                    <?= (string) old('kategori_id', (string) ($laporan['kategori_id'] ?? '')) === (string) $item['id'] ? 'selected' : '' ?>>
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
                                <option
                                    value="<?= (int) $item['id'] ?>"
                                    <?= (string) old('lokasi_id', (string) ($laporan['lokasi_id'] ?? '')) === (string) $item['id'] ? 'selected' : '' ?>>
                                    <?= esc($item['nama_lokasi']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <label for="detail_lokasi">Detail Lokasi<span>*</span></label>
                    <input class="input-detail" type="text" id="detail_lokasi" name="detail_lokasi" value="<?= old('detail_lokasi', (string) ($laporan['detail_lokasi'] ?? '')) ?>" required>
                </div>

                <div class="form-row">
                    <label for="deskripsi">Deskripsi Laporan<span>*</span></label>
                    <textarea class="input-detail" id="deskripsi" name="deskripsi" rows="5" required><?= old('deskripsi', (string) ($laporan['deskripsi'] ?? '')) ?></textarea>
                </div>

                <div class="form-img">
                    <div class="form-input-img">
                        <label for="foto_bukti">Ganti Foto Bukti (opsional)</label>
                        <input type="file" id="foto_bukti" name="foto_bukti" accept=".jpg,.jpeg,.png,.webp,image/*">
                        <p class="upload-note">Format: JPG/PNG/WEBP. Maksimal 2MB.</p>
                    </div>

                    <div class="form-display-img">
                        <p>Preview foto</p>
                        <div class="img-box">
                            <?php if ($currentFoto !== '' && is_file(FCPATH . $currentFoto)): ?>
                                <p class="preview-empty" id="preview-empty" style="display:none;">Belum ada foto.</p>
                                <img id="preview-foto" data-original-src="<?= base_url($currentFoto) ?>" src="<?= base_url($currentFoto) ?>" alt="Foto bukti">
                            <?php else: ?>
                                <p class="preview-empty" id="preview-empty">Belum ada foto.</p>
                                <img id="preview-foto" data-original-src="" style="display:none;" alt="Preview foto">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="<?= base_url('/siswa/dashboard/detail/' . (int) ($laporan['id'] ?? 0)) ?>" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Perubahan</button>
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


