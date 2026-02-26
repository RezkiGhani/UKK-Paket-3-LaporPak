<?php
$filters = $filters ?? [];
$currentStatus = $filters['status'] ?? '';
$currentPeriode = $filters['periode'] ?? '';
$currentLokasi = $filters['lokasi_id'] ?? '';
$currentKategoriId = $filters['kategori_id'] ?? '';
$currentQ = $filters['q'] ?? '';
$currentStartDate = $filters['start_date'] ?? '';
$currentEndDate = $filters['end_date'] ?? '';
$currentPerPage = $filters['per_page'] ?? 10;
?>
<link rel="stylesheet" href="<?= base_url('styles/widget/admin/filter.css') ?>">

<div class="overlay" id="filterOverlay">
    <div class="modal">
        <div class="modal-header">
            <h1>Filter Lanjutan</h1>
            <button class="close" type="button">&times;</button>
        </div>

        <form action="<?= base_url('/admin/dashboard') ?>" method="get" id="filterForm">
            <input type="hidden" name="q" value="<?= esc($currentQ) ?>">
            <input type="hidden" name="per_page" value="<?= esc((string) $currentPerPage) ?>">

            <div class="section">
                <p class="label">Status Laporan</p>
                <div class="options single-group" data-target="status">
                    <button type="button" class="chip <?= $currentStatus === 'diajukan' ? 'active' : '' ?>" data-value="diajukan">Diajukan</button>
                    <button type="button" class="chip <?= $currentStatus === 'diproses' ? 'active' : '' ?>" data-value="diproses">Diproses</button>
                    <button type="button" class="chip <?= $currentStatus === 'selesai' ? 'active' : '' ?>" data-value="selesai">Selesai</button>
                    <button type="button" class="chip <?= $currentStatus === 'ditolak' ? 'active' : '' ?>" data-value="ditolak">Ditolak</button>
                </div>
                <input type="hidden" name="status" id="status" value="<?= esc($currentStatus) ?>">
            </div>

            <div class="section">
                <p class="label">Periode Cepat</p>
                <div class="options single-group" data-target="periode">
                    <button type="button" class="chip <?= $currentPeriode === 'hari_ini' ? 'active' : '' ?>" data-value="hari_ini">HARI INI</button>
                    <button type="button" class="chip <?= $currentPeriode === 'minggu_ini' ? 'active' : '' ?>" data-value="minggu_ini">MINGGU INI</button>
                    <button type="button" class="chip <?= $currentPeriode === 'bulan_ini' ? 'active' : '' ?>" data-value="bulan_ini">BULAN INI</button>
                </div>
                <input type="hidden" name="periode" id="periode" value="<?= esc($currentPeriode) ?>">
                <p class="range-helper">Atau pilih rentang tanggal spesifik:</p>
                <div class="range-row">
                    <div class="range-field">
                        <label for="start_date">Dari</label>
                        <input type="date" name="start_date" id="start_date" value="<?= esc($currentStartDate) ?>">
                    </div>
                    <div class="range-field">
                        <label for="end_date">Sampai</label>
                        <input type="date" name="end_date" id="end_date" value="<?= esc($currentEndDate) ?>">
                    </div>
                </div>
            </div>

            <div class="section">
                <p class="label">Lokasi</p>
                <div class="options single-group" data-target="lokasi_id">
                    <?php foreach (($lokasiOptions ?? []) as $lok): ?>
                        <button
                            type="button"
                            class="chip <?= (string) $currentLokasi === (string) $lok['id'] ? 'active' : '' ?>"
                            data-value="<?= $lok['id'] ?>">
                            <?= esc(strtoupper($lok['nama_lokasi'])) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="lokasi_id" id="lokasi_id" value="<?= esc($currentLokasi) ?>">
            </div>

            <div class="section">
                <p class="label">Kategori</p>
                <div class="options single-group" data-target="kategori_id">
                    <?php foreach (($kategoriOptions ?? []) as $kat): ?>
                        <button
                            type="button"
                            class="chip <?= (string) $currentKategoriId === (string) $kat['id'] ? 'active' : '' ?>"
                            data-value="<?= $kat['id'] ?>">
                            <?= esc(strtoupper($kat['nama_kategori'])) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
                <input type="hidden" name="kategori_id" id="kategori_id" value="<?= esc($currentKategoriId) ?>">
            </div>

            <div class="footer">
                <a class="reset-link" href="<?= base_url('/admin/dashboard') . '?per_page=' . urlencode((string) $currentPerPage) ?>">Reset</a>
                <button class="apply" type="submit">Terapkan Filter</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function() {
        const overlay = document.getElementById("filterOverlay");
        const openFilterButton = document.getElementById("openFilter");
        const closeButton = overlay ? overlay.querySelector(".close") : null;

        const openModal = () => overlay && overlay.classList.add("show");
        const closeModal = () => overlay && overlay.classList.remove("show");

        if (overlay && openFilterButton && closeButton) {
            openFilterButton.addEventListener("click", openModal);
            closeButton.addEventListener("click", closeModal);
            overlay.addEventListener("click", e => {
                if (e.target === overlay) closeModal();
            });
            document.addEventListener("keydown", e => {
                if (e.key === "Escape") closeModal();
            });
        }

        document.querySelectorAll(".single-group").forEach(group => {
            const targetId = group.dataset.target;
            const input = document.getElementById(targetId);
            if (!input) return;

            group.querySelectorAll(".chip").forEach(btn => {
                btn.addEventListener("click", () => {
                    const isActive = btn.classList.contains("active");
                    group.querySelectorAll(".chip").forEach(x => x.classList.remove("active"));

                    if (isActive) {
                        input.value = "";
                        return;
                    }

                    btn.classList.add("active");
                    input.value = btn.dataset.value;

                    if (targetId === "periode") {
                        const startDateInput = document.getElementById("start_date");
                        const endDateInput = document.getElementById("end_date");
                        if (startDateInput) startDateInput.value = "";
                        if (endDateInput) endDateInput.value = "";
                    }
                });
            });
        });

        const startDateInput = document.getElementById("start_date");
        const endDateInput = document.getElementById("end_date");
        const periodeInput = document.getElementById("periode");
        const periodeGroup = document.querySelector('.single-group[data-target="periode"]');

        const clearPeriodeIfRangeUsed = () => {
            if (!startDateInput || !endDateInput || !periodeInput || !periodeGroup) return;
            if (startDateInput.value !== "" || endDateInput.value !== "") {
                periodeInput.value = "";
                periodeGroup.querySelectorAll(".chip").forEach(btn => btn.classList.remove("active"));
            }
        };

        if (startDateInput) startDateInput.addEventListener("change", clearPeriodeIfRangeUsed);
        if (endDateInput) endDateInput.addEventListener("change", clearPeriodeIfRangeUsed);
    })();
</script>
