<?php
require_once __DIR__ . '/../config/config.php';

$role = 'guest'; $pageTitle = 'Beranda'; $pageId = 'guest-beranda'; $activeMenu = 'beranda';

$semua   = get_kamar();
$tersedia = array_filter($semua, fn($k) => $k['status'] === 'kosong');
// 3 kamar pilihan: ambil yang tersedia dulu
$pilihan = array_slice(array_values($tersedia), 0, 3);

include ROOT_PATH . '/header/header.php';
?>
<main>
    <!-- Hero -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="hero-tag">Pilihan Kost Laki Laki</span>
                <h1>Ruang Nyaman Untuk <em>Cerita Barumu.</em></h1>
                <p class="lead">Tempat tinggal idaman dengan fasilitas lengkap, keamanan terjamin, dan lokasi strategis. Temukan kamar kosong dan booking kamar secepatnya.</p>
                <div class="hero-cta">
                    <a class="btn btn-accent" href="<?= url('guest/kamar.php?filter=kosong') ?>">Cari Kamar Kosong</a>
                    <a class="btn btn-ghost" href="<?= url('guest/fasilitas.php') ?>">Lihat Fasilitas</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-visual-inner">
                    <div class="hero-visual-inner">
                    <img src="<?= asset('img/hero.png') ?>" alt="Gedung KostKu">
                </div>
                </div>
                <div class="hero-status">
                    <span class="dot"></span>
                    <div><small>Status Saat Ini</small><strong><?= count($tersedia) ?> Kamar Tersedia</strong></div>
                </div>
            </div>
        </div>
            <!-- Cara booking -->
    <?php
    $langkahBooking = [
        ['Jadwalkan survey', 'Datang melihat kamar langsung (Senin–Sabtu). Ini disarankan sebelum booking.'],
        ['Isi form booking', 'Pilih kamar kosong, lalu isi nama, nomor WhatsApp, dan tanggal masuk.'],
        ['Tunggu konfirmasi', 'Pengelola memeriksa pengajuanmu. Cek statusnya di halaman Status Booking.'],
        ['Kamar ditahan', 'Setelah dikonfirmasi, kamar berstatus Booking dan ditahan untukmu sampai batas waktu.'],
        ['Masuk & akun dibuat', 'Pada tanggal masuk, pengelola membuatkan akun penghuni untukmu.'],
        ['Bayar sewa pertama', 'Tagihan pertama jatuh tempo 7 hari. Transfer, lalu unggah bukti di akunmu.'],
    ];
    ?>
    <section class="section" id="cara-booking">
        <div class="container">
            <div class="section-title">
                <h2>Cara Booking Kamar</h2>
                <p>Enam langkah dari survey sampai kamu resmi jadi penghuni.</p>
            </div>

            <ol class="step-cards">
                <?php foreach ($langkahBooking as [$judul, $isi]): ?>
                    <li>
                        <strong><?= e($judul) ?></strong>
                        <p><?= e($isi) ?></p>
                    </li>
                <?php endforeach; ?>
            </ol>

            <div class="section-more">
                <a class="btn btn-accent" href="<?= url('guest/survey.php') ?>">Jadwalkan Survey</a>
                <a class="btn btn-outline" href="<?= url('guest/kamar.php?filter=kosong') ?>">Lihat Kamar Kosong</a>
            </div>
        </div>
    </section>
    </section>

    <!-- Pilihan kamar -->
    <section class="section section-tint">
        <div class="container">
            <div class="section-title">
                <h2>Pilihan Kamar KostKu</h2>
                <p>Temukan kamar yang sesuai dengan kebutuhan dan gaya hidupmu. Semua kamar dirancang untuk produktivitas dan kenyamanan maksimal.</p>
            </div>
            <div class="room-grid">
                <?php foreach ($pilihan as $k) { include ROOT_PATH . '/components/room-card.php'; } ?>
            </div>
            <div class="section-more">
                <a class="btn btn-outline" href="<?= url('guest/kamar.php') ?>">Lihat Semua Kamar →</a>
            </div>
        </div>
    </section>

      <!-- Fasilitas bersama -->
    <section class="section">
        <div class="container">
            <div class="section-title is-left">
                <h2>Fasilitas Bersama</h2>
                <p>Kenyamanan ekstra di luar kamar. Nikmati fasilitas bersama yang menunjang aktivitas keseharian Anda.</p>
            </div>
            <div class="facility-grid is-compact">
                <?php foreach (array_slice(get_fasilitas_bersama(), 0, 4) as $f): ?>
                    <div class="facility">
                        <span class="facility-icon"><?= icon($f['icon']) ?></span>
                        <h3><?= e($f['nama']) ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="section-more">
                <a class="btn btn-outline" href="<?= url('guest/fasilitas.php') ?>">Lihat Semua Fasilitas →</a>
            </div>
        </div>
    </section>
</main>
<?php include ROOT_PATH . '/footer/footer.php'; ?>