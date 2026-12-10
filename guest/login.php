
<?php
require_once __DIR__ . '/../config/config.php';

$role = 'guest';
$pageTitle = 'Masuk';
$pageId = 'guest-login';
$activeMenu = '';

// Jika sudah login, arahkan sesuai role
if (is_logged_in()) {
    $u = current_user();

    redirect(
        $u['role'] === 'admin'
            ? 'admin/dashboard.php'
            : (!empty($u['wajib_ganti_password'])
                ? 'penghuni/profil.php?ganti_password=1'
                : 'penghuni/dashboard.php')
    );
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!throttle_ok('login', 8, 10)) {
        $error = 'Terlalu banyak percobaan masuk. Coba lagi dalam beberapa menit.';
    } else {
        // Mencari akun tanpa memilih role
        $u = find_user($username, $password);

        if ($u) {
            session_regenerate_id(true);
            $_SESSION['user'] = $u;

            unset($_SESSION['throttle']['login']);

            // Redirect otomatis berdasarkan role akun
            redirect(
                $u['role'] === 'admin'
                    ? 'admin/dashboard.php'
                    : (!empty($u['wajib_ganti_password'])
                        ? 'penghuni/profil.php?ganti_password=1'
                        : 'penghuni/dashboard.php')
            );
        }

        throttle_hit('login');
        $error = 'Username atau password salah, atau akun tidak aktif.';
    }
}

include ROOT_PATH . '/header/header.php';
?>

<main class="auth-wrap">
    <div class="auth-card">

        <aside class="auth-art">
            <div class="auth-art-text">
                <h2>Selamat datang di KostKu</h2>
                <p>Kelola kamar, pembayaran, dan status hunian Anda dalam satu tempat.</p>
            </div>

            <img src="<?= asset('img/hero.png') ?>" alt="Gedung KostKu">
        </aside>

        <div class="auth-form">

            <h1>Masuk ke KostKu</h1>

            <p class="sub">
                Masukkan username dan password akun Anda untuk masuk.
            </p>

            <?php if (isset($_GET['logout'])): ?>
                <div class="alert alert-info">
                    Anda sudah keluar dari akun.
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error" role="alert">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" id="login-form" novalidate>

                <div class="field">
                    <label for="l-user">Username</label>

                    <input
                        class="input"
                        id="l-user"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?= e($username) ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="field">
                    <label for="l-pass">Password</label>

                    <div class="input-icon">
                        <input
                            class="input"
                            style="padding-left:14px"
                            id="l-pass"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            class="trail"
                            type="button"
                            data-toggle-password
                            aria-label="Tampilkan password"
                        >
                            <?= icon('eye', 18) ?>
                        </button>
                    </div>
                </div>

                <div class="auth-row">

                    <label class="checkbox">
                        <input type="checkbox" name="ingat">
                        Ingat saya
                    </label>

                    <button
                        type="button"
                        class="link"
                        data-open="modal-reset"
                    >
                        Lupa password?
                    </button>

                </div>

                <button class="btn btn-accent btn-block" type="submit">
                    Masuk
                </button>

            </form>

            <p class="auth-foot" id="login-foot">
                Belum punya akun?

                <a href="<?= url('guest/kamar.php?filter=kosong') ?>">
                    Booking kamar dulu
                </a>
            </p>

        </div>
    </div>
</main>

<!-- =====================================================
     MODAL LUPA PASSWORD
===================================================== -->

<div class="modal-overlay" id="modal-reset">

    <div
        class="modal modal-reset-card"
        role="dialog"
        aria-modal="true"
        aria-labelledby="mr-title"
    >

        <div class="reset-top">

            <button
                class="reset-close"
                type="button"
                data-close
                aria-label="Tutup"
            >
                <?= icon('x', 18) ?>
            </button>

            <div class="reset-icon">
                <?= icon('lock', 30) ?>
            </div>

            <h3 id="mr-title">Lupa kata sandi?</h3>

            <p>
                Tidak perlu khawatir. Pengelola dapat membantu
                memulihkan akses akun KostKu Anda.
            </p>

        </div>

        <div class="reset-content">

            <div class="reset-notice">

                <div class="reset-notice-icon">
                    <?= icon('info', 20) ?>
                </div>

                <div>
                    <strong>Reset password melalui pengelola</strong>

                    Demi keamanan, pengaturan ulang kata sandi
                    hanya dapat dilakukan oleh pengelola kost.
                </div>

            </div>

            <div class="reset-steps">

                <div class="reset-step">

                    <div class="reset-number">1</div>

                    <div>
                        <strong>Hubungi pengelola kost</strong>

                        <span>
                            Sampaikan bahwa Anda lupa kata sandi
                            akun KostKu.
                        </span>
                    </div>

                </div>

                <div class="reset-step">

                    <div class="reset-number">2</div>

                    <div>
                        <strong>Dapatkan password sementara</strong>

                        <span>
                            Pengelola akan membuatkan password
                            sementara untuk akun Anda.
                        </span>
                    </div>

                </div>

                <div class="reset-step">

                    <div class="reset-number">3</div>

                    <div>
                        <strong>Masuk dan buat password baru</strong>

                        <span>
                            Gunakan password sementara untuk login,
                            kemudian buat kata sandi baru.
                        </span>
                    </div>

                </div>

            </div>

            <div class="reset-bottom">

                <button type="button" data-close>
                    Mengerti, kembali ke login
                </button>

            </div>

        </div>

    </div>
</div>

<?php include ROOT_PATH . '/footer/footer.php'; ?>
