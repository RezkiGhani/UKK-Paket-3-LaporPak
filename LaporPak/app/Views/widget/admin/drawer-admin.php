<?php $adminNavCssV = @filemtime(FCPATH . 'styles/nav/admin.css') ?: time(); ?>
<link rel="stylesheet" href="<?= base_url('styles/nav/admin.css') . '?v=' . $adminNavCssV ?>">

<div class="admin-topbar">
    <button
        type="button"
        class="drawer-toggle"
        data-drawer-toggle
        aria-controls="admin-drawer"
        aria-expanded="false"
        aria-label="Buka menu admin">
        <i data-lucide="menu" aria-hidden="true"></i>
    </button>
    <p class="topbar-brand">LaporPak!</p>
</div>

<div class="drawer-backdrop" data-drawer-backdrop></div>

<aside class="container-drawer" id="admin-drawer" aria-hidden="false">
    <div class="drawer-header">
        <div class="drawer-judul">
            <h1>LaporPak!</h1>
            <button
                type="button"
                class="drawer-close"
                data-drawer-close
                aria-label="Tutup menu admin">
                <i data-lucide="x"></i>
            </button>
        </div>
        <div class="drawer-menu">
            <ul>
                <li><a href="<?= base_url('/admin/dashboard') ?>"><i data-lucide="layout-dashboard"></i>Dashboard</a></li>
                <hr>
                <li><a href="<?= base_url('/admin/kelola/kategori/lokasi') ?>"><i data-lucide="tags"></i>Kelola data master</a></li>
                <hr>
                <li><a href="<?= base_url('/admin/kelola/siswa') ?>"><i data-lucide="users"></i>Kelola siswa</a></li>
                <hr>
                <li><a href="<?= base_url('/admin/kelola/admin') ?>"><i data-lucide="shield-check"></i>Kelola admin</a></li>
                <hr>
                <li><a href="<?= base_url('/admin/profil') ?>"><i data-lucide="user-cog"></i>Akun</a></li>
                <hr>
            </ul>
        </div>
    </div>
    <div class="drawer-footer">
        <form action="<?= base_url('/logout') ?>" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="btn-logout"><i data-lucide="log-out"></i>Keluar</button>
        </form>
    </div>
</aside>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    (() => {
        const body = document.body;
        const drawer = document.getElementById('admin-drawer');
        const openBtn = document.querySelector('[data-drawer-toggle]');
        const closeBtn = document.querySelector('[data-drawer-close]');
        const backdrop = document.querySelector('[data-drawer-backdrop]');

        const isMobile = () => window.matchMedia('(max-width: 992px)').matches;

        const closeDrawer = () => {
            body.classList.remove('drawer-open');
            if (openBtn) {
                openBtn.setAttribute('aria-expanded', 'false');
                openBtn.setAttribute('aria-label', 'Buka menu admin');
            }
            if (drawer) drawer.setAttribute('aria-hidden', isMobile() ? 'true' : 'false');
        };

        const openDrawer = () => {
            if (!isMobile()) return;
            body.classList.add('drawer-open');
            if (openBtn) {
                openBtn.setAttribute('aria-expanded', 'true');
                openBtn.setAttribute('aria-label', 'Tutup menu admin');
            }
            if (drawer) drawer.setAttribute('aria-hidden', 'false');
        };

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                if (body.classList.contains('drawer-open')) {
                    closeDrawer();
                } else {
                    openDrawer();
                }
            });
        }

        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        if (backdrop) backdrop.addEventListener('click', closeDrawer);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') closeDrawer();
        });

        window.addEventListener('resize', () => {
            if (!isMobile()) closeDrawer();
        });

        closeDrawer();
    })();

    lucide.createIcons({
        attrs: {
            'stroke-width': 1.5,
            stroke: 'currentColor'
        }
    });
</script>

