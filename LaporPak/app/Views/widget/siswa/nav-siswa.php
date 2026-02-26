<link rel="stylesheet" href="<?= base_url('styles/nav/siswa.css') ?>">

<nav class="siswa-nav">
    <div class="nav-brand">
        <p>LaporPak!</p>
    </div>

    <button
        type="button"
        class="nav-toggle"
        data-siswa-toggle
        aria-controls="siswa-nav-panel"
        aria-expanded="false"
        aria-label="Buka menu navigasi">
        <i data-lucide="menu"></i>
    </button>

    <div class="nav-panel" id="siswa-nav-panel">
        <div class="nav-menu">
            <ul>
                <li><a href="<?= base_url('/siswa/dashboard') ?>">Dashboard</a></li>
                <li><a href="<?= base_url('/siswa/buat-laporan') ?>">Buat laporan</a></li>
                <li><a href="<?= base_url('/siswa/riwayat') ?>">Riwayat</a></li>
                <li><a href="<?= base_url('/siswa/profil') ?>">Profil</a></li>
            </ul>
        </div>
        <div class="nav-logout">
            <form action="<?= base_url('/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit"><i data-lucide="log-out" style="width: 24px; height: 24px;"></i>Keluar</button>
            </form>
        </div>
    </div>
</nav>
<div class="siswa-nav-backdrop" data-siswa-backdrop></div>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    (() => {
        const body = document.body;
        const toggle = document.querySelector('[data-siswa-toggle]');
        const panel = document.getElementById('siswa-nav-panel');
        const backdrop = document.querySelector('[data-siswa-backdrop]');
        const links = document.querySelectorAll('.nav-menu a');

        const isMobile = () => window.matchMedia('(max-width: 860px)').matches;

        const closeMenu = () => {
            body.classList.remove('siswa-nav-open');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        };

        const openMenu = () => {
            if (!isMobile()) return;
            body.classList.add('siswa-nav-open');
            if (toggle) toggle.setAttribute('aria-expanded', 'true');
        };

        if (toggle) {
            toggle.addEventListener('click', () => {
                if (body.classList.contains('siswa-nav-open')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });
        }

        if (backdrop) backdrop.addEventListener('click', closeMenu);

        links.forEach((link) => {
            link.addEventListener('click', () => {
                if (isMobile()) closeMenu();
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeMenu();
        });

        window.addEventListener('resize', () => {
            if (!isMobile()) closeMenu();
        });

        if (panel && toggle) {
            closeMenu();
        }
    })();

    lucide.createIcons({
        attrs: {
            stroke: '#000000'
        }
    });
</script>
