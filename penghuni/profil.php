<?php
require_once __DIR__ . '/../config/config.php';
require_role('penghuni');

$role = 'penghuni'; $pageTitle = 'Profil'; $pageId = 'penghuni-profil'; $activeMenu = 'profil';

$user = current_user();
$akun = db_one('SELECT username, nama, no_hp FROM "user" WHERE id = ?', [$user['id']]);
$kamar = get_kamar_by_id($user['kamar']);

include ROOT_PATH . '/header/header.php';
?>
<main>
    <section class="page-head">
        <div class="container">
            <h1>Profil</h1>
            <p>Data akun Anda. Nomor WhatsApp dan kata sandi bisa diganti kapan saja.</p>
        </div>
    </section>

    <section class="page-body" style="padding-top: 28px;">
        <div class="container">
            <div class="card" style="max-width: 560px; margin: 0 auto;">
                <div class="card-head">
                    <h2>Data Akun</h2>
                    <span class="status-inline">Penghuni aktif</span>
                </div>
                <div class="kv-rows">
                    <div><span>Nama</span><strong><?= e($akun['nama']) ?></strong></div>
                    <div><span>Username</span><strong><?= e($akun['username']) ?></strong></div>
                    <div><span>Kamar</span><strong><?= e($kamar['id'] ?? '-') ?></strong></div>
                    <div><span>Nomor WhatsApp</span><strong><?= e($akun['no_hp'] ?: '-') ?></strong></div>
                    <div><span>Kata sandi</span><strong>••••••••</strong></div>
                </div>
                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button class="btn btn-outline" type="button" data-open="modal-hp" style="flex: 1;">Ganti WhatsApp</button>
                    <button class="btn btn-accent" type="button" data-open="modal-pw" style="flex: 1;">Ganti Kata Sandi</button>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Modal: ganti WA -->
<div class="modal-overlay" id="modal-hp">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="mhp-title">
        <div class="modal-head">
            <div>
                <h3 id="mhp-title">Ganti nomor WhatsApp</h3>
                <p>Nomor ini dipakai pengelola untuk menghubungi Anda.</p>
            </div>
            <button class="modal-x" type="button" data-close aria-label="Tutup"><?= icon('x', 16) ?></button>
        </div>
        <form id="hp-form" novalidate>
            <div class="field">
                <label for="hp-baru">Nomor WhatsApp baru</label>
                <input class="input" type="tel" id="hp-baru" name="hp" value="<?= e($akun['no_hp'] ?? '') ?>" required>
            </div>
            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-close>Batal</button>
                <button class="btn btn-accent" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: ganti kata sandi -->
<div class="modal-overlay" id="modal-pw">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="mpw-title">
        <div class="modal-head">
            <div>
                <h3 id="mpw-title">Ganti kata sandi</h3>
                <p>Masukkan kata sandi lama, lalu kata sandi baru (minimal 8 karakter).</p>
            </div>
            <button class="modal-x" type="button" data-close aria-label="Tutup"><?= icon('x', 16) ?></button>
        </div>
        <form id="pw-form" novalidate>
            <div class="field">
                <label for="pw-lama">Kata sandi lama</label>
                <input class="input" type="password" id="pw-lama" name="lama" required>
            </div>
            <div class="field">
                <label for="pw-baru">Kata sandi baru</label>
                <input class="input" type="password" id="pw-baru" name="baru" data-minlength="8" required>
            </div>
            <div class="field">
                <label for="pw-ulang">Ulangi kata sandi baru</label>
                <input class="input" type="password" id="pw-ulang" name="ulang" required>
            </div>
            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-close>Batal</button>
                <button class="btn btn-accent" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include ROOT_PATH . '/footer/footer.php'; ?>