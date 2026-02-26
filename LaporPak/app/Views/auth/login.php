<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk</title>
    <link rel="stylesheet" href="<?= base_url('styles/login_auth/login.css') ?>">
</head>

<body>
    <?php $loginError = (string) session()->getFlashdata('error'); ?>
    <div class="page-content">
        <div class="top">
            <div class="top-header">
                <div class="top-header-judul">
                    <h1>LaporPak!</h1>
                    <p>Sarana Nyaman, Belajar Pun Tenang.</p>
                </div>
                <div class="top-header-sekolah">
                    <p>SMK Kartika XX-1 Makassar</p>
                </div>
            </div>
        </div>

        <div class="container-form">
            <div class="form">
                <div class="form-judul">
                    <hr>
                    <p>Masuk</p>
                    <hr>
                </div>

                <div class="form-input">
                    <form action="<?= base_url('/login') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="container-form-input">
                            <div class="form-input-nis">
                                <i data-lucide="id-card" style="width: 24px; height: 24px;"></i>
                                <input type="text" name="identifier" id="identifier" placeholder="Username atau NIS" value="<?= old('identifier') ?>" required>
                            </div>
                            <div class="form-input-password">
                                <i data-lucide="lock" style="width: 24px; height: 24px;"></i>
                                <input type="password" name="password" id="password" placeholder="Password" required>
                            </div>
                        </div>
                        <div class="form-error <?= $loginError !== '' ? 'is-visible' : '' ?>" aria-live="polite">
                            <?= esc($loginError) ?>
                        </div>
                        <div class="form-button-submit">
                            <button type="submit">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-img-smk">
            <img src="<?= base_url('images/logo/logo-smk.png') ?>" alt="Logo SMK" style="width: 133px; height: 100px;">
        </div>
        <div class="footer-img-sekolah">
            <img src="<?= base_url('images/logo/logo-sekolah.png') ?>" alt="Logo Sekolah" style="width: 100px; height: 100px;">
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons({
            attrs: {
                'stroke': '#ffffff'
            }
        });

        const identiFierInput = document.getElementById('identifier');
        const passwordInput = document.getElementById('password');

        identiFierInput.addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                passwordInput.focus();
            }
        });
    </script>
</body>



</html>
