
<?php
require_once __DIR__ . '/../config/config.php';
require_role('penghuni');

$role = 'penghuni';
$pageTitle = 'Profil';
$pageId = 'penghuni-profil';
$activeMenu = 'profil';

$user = current_user();

$akun = db_one(
    'SELECT username, nama, no_hp,
            COALESCE(wajib_ganti_password, FALSE) AS wajib_ganti_password
     FROM "user" WHERE id = ?',
    [$user['id']]
);

$wajibGanti = in_array(
    strtolower((string) $akun['wajib_ganti_password']),
    ['1', 't', 'true', 'yes', 'on'],
    true
);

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
            <div class="profil-card">

                <div class="profil-hero">
                    <div class="profil-avatar">
                        <?= e(strtoupper(substr($akun['nama'], 0, 1))) ?>
                    </div>

                    <div class="profil-id">
                        <h2><?= e($akun['nama']) ?></h2>
                        <p>@<?= e($akun['username']) ?></p>

                        <div class="profil-tags">
                            <span class="profil-tag">
                                <?= icon('check', 14) ?>Penghuni aktif
                            </span>

                            <span class="profil-tag">
                                <?= icon('home', 14) ?>Kamar <?= e($kamar['id'] ?? '-') ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="profil-body">
                    <div class="profil-label">Kontak dan keamanan</div>

                    <div class="profil-row">
                        <span class="profil-ic"><?= icon('phone', 18) ?></span>

                        <div class="profil-txt">
                            <small>Nomor WhatsApp</small>
                            <strong><?= e($akun['no_hp'] ?: '-') ?></strong>
                        </div>

                        <button class="btn btn-outline btn-sm"
                                type="button" data-open="modal-hp">
                            Ubah
                        </button>
                    </div>

                    <div class="profil-row">
                        <span class="profil-ic"><?= icon('lock', 18) ?></span>

                        <div class="profil-txt">
                            <small>Kata sandi</small>
                            <strong>••••••••</strong>
                        </div>

                        <button class="btn btn-outline btn-sm"
                                type="button" data-open="modal-pw">
                            Ubah
                        </button>
                    </div>
                </div>

                <div class="profil-foot">
                    <?= icon('info', 15) ?>
                    Nomor WhatsApp dipakai pengelola untuk menghubungi Anda.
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

            <button class="modal-x" type="button" data-close aria-label="Tutup">
                <?= icon('x', 16) ?>
            </button>
        </div>

        <form id="hp-form" novalidate>
            <div class="field">
                <label for="hp-baru">Nomor WhatsApp baru</label>

                <input class="input"
                       type="tel"
                       id="hp-baru"
                       name="hp"
                       value="<?= e($akun['no_hp'] ?? '') ?>"
                       required>
            </div>

            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-close>
                    Batal
                </button>

                <button class="btn btn-accent" type="submit">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: ganti kata sandi -->
<div class="modal-overlay" id="modal-pw">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="mpw-title">

        <div class="modal-head">
            <div>
                <h3 id="mpw-title">
                    <?= $wajibGanti ? 'Buat kata sandi baru' : 'Ganti kata sandi' ?>
                </h3>

                <p>
                    <?= $wajibGanti
                        ? 'Buat kata sandi baru untuk akun Anda. Minimal 8 karakter.'
                        : 'Masukkan kata sandi lama, lalu kata sandi baru (minimal 8 karakter).'
                    ?>
                </p>
            </div>

            <button class="modal-x" type="button" data-close aria-label="Tutup">
                <?= icon('x', 16) ?>
            </button>
        </div>

        <form id="pw-form"
              novalidate
              data-force-change="<?= $wajibGanti ? '1' : '0' ?>">

            <?php if (!$wajibGanti): ?>
                <div class="field">
                    <label for="pw-lama">Kata sandi lama</label>

                    <input class="input"
                           type="password"
                           id="pw-lama"
                           name="lama"
                           autocomplete="current-password"
                           required>
                </div>
            <?php endif; ?>

            <div class="field">
                <label for="pw-baru">Kata sandi baru</label>

                <input class="input"
                       type="password"
                       id="pw-baru"
                       name="baru"
                       placeholder="Masukkan kata sandi baru"
                       autocomplete="new-password"
                       data-minlength="8"
                       required>
            </div>

            <div class="field">
                <label for="pw-ulang">Ulangi kata sandi baru</label>

                <input class="input"
                       type="password"
                       id="pw-ulang"
                       name="ulang"
                       placeholder="Ulangi kata sandi baru"
                       autocomplete="new-password"
                       required>
            </div>

            <div class="modal-foot">
                <?php if (!$wajibGanti): ?>
                    <button class="btn btn-ghost" type="button" data-close>
                        Batal
                    </button>
                <?php endif; ?>

                <button class="btn btn-accent" type="submit">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</div>

<?php include ROOT_PATH . '/footer/footer.php'; ?>
