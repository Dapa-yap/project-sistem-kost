<?php
$activeMenu = $activeMenu ?? '';
$logoHref = 'penghuni/dashboard.php';
$menu = [
    'dashboard'  => ['Dashboard',  'penghuni/dashboard.php'],
    'pembayaran' => ['Pembayaran', 'penghuni/pembayaran.php'],
    'pengaduan'  => ['Pengaduan',  'penghuni/pengaduan.php'],
];
$u = current_user();
$badge = get_badge_penghuni();
?>
<header class="navbar">
    <div class="container navbar-inner">
        <?php include __DIR__ . '/logo.php'; ?>

        <button class="nav-toggle" type="button" aria-label="Buka menu" data-nav-toggle>
            <span></span><span></span><span></span>
        </button>

        <nav class="nav-links" data-nav>
            <?php foreach ($menu as $key => [$label, $href]): ?>
                <a href="<?= url($href) ?>" class="<?= $activeMenu === $key ? 'active' : '' ?>">
                <?= e($label) ?>
                <?php if (!empty($badge[$key])): ?><span class="nav-badge"><?= (int) $badge[$key] ?></span><?php endif; ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="nav-right">
            <!-- Desktop: seperti semula -->
            <a href="<?= url('penghuni/profil.php') ?>" class="user-chip user-chip-link <?= $activeMenu === 'profil' ? 'active' : '' ?>" title="Lihat profil"<?= $activeMenu === 'profil' ? ' aria-current="page"' : '' ?>>
                <span class="avatar"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></span>
                <span class="user-meta"><strong><?= e($u['nama']) ?></strong><small><?= e($u['label']) ?></small></span>
            </a>
            <button type="button" class="btn btn-outline btn-sm" data-logout>Keluar</button>

            <!-- Mobile: dropdown (disembunyikan di desktop oleh CSS) -->
            <div class="user-menu" data-user-menu>
                <button type="button" class="user-trigger" data-user-toggle aria-haspopup="true" aria-expanded="false">
                    <span class="avatar"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></span>
                    <span class="user-meta"><strong><?= e($u['nama']) ?></strong></span>
                    <svg class="chev" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                <div class="user-dropdown" role="menu">
                    <div class="user-dropdown-head">
                        <strong><?= e($u['nama']) ?></strong>
                        <small><?= e($u['label']) ?></small>
                    </div>
                    <a href="<?= url('penghuni/profil.php') ?>" class="user-dropdown-item user-dropdown-link <?= $activeMenu === 'profil' ? 'active' : '' ?>" role="menuitem">Profil</a>
                    <button type="button" class="user-dropdown-item" role="menuitem" data-logout>Keluar</button>
                </div>
            </div>
        </div>
    </div>
</header>