<?php
require_once __DIR__ . '/../config/config.php';
require_role('admin');

$role = 'admin'; $pageTitle = 'Pembayaran'; $pageId = 'admin-pembayaran'; $activeMenu = 'pembayaran';
$pay = get_pembayaran_admin();
$pageData = ['pembayaran' => $pay];

include ROOT_PATH . '/header/header.php';
?>
<main>
    <section class="page-head"><div class="container">
        <h1>Pembayaran</h1><p>Verifikasi bukti transfer penghuni.</p>
    </div></section>

    <section class="page-body" style="padding-top:28px"><div class="container">

        <div class="chips chip-row" data-filter-target="#pay-body" data-filter-attr="status">
            <button class="chip active" data-filter="all">Semua</button>
            <button class="chip" data-filter="menunggu">Menunggu</button>
            <button class="chip" data-filter="belum">Belum Dibayar</button>
            <button class="chip" data-filter="lunas">Lunas</button>
            <button class="chip" data-filter="terlambat">Terlambat</button>
        </div>

        <div class="split">
            <div>
                        <div class="card">
            <div class="card-head"><h2>Daftar Tagihan</h2></div>
            <div class="table-wrap"><table class="table table-stack">
                <thead><tr><th>Penghuni</th><th>Kamar</th><th>Periode</th><th>Jumlah</th><th>Jatuh Tempo</th><th>Bukti</th><th>Status</th></tr></thead>
                <tbody id="pay-body">
                    <?php foreach ($pay as $p): ?>
                        <tr data-pay="<?= (int) $p['id'] ?>" data-status="<?= e($p['status']) ?>">
                            <td data-label="Penghuni"><?= e($p['nama']) ?></td>
                            <td data-label="Kamar"><?= e($p['kamar']) ?></td>
                            <td data-label="Periode" class="nowrap"><?= e($p['periode']) ?></td>
                            <td data-label="Jumlah" class="nowrap"><?= e(rupiah($p['jumlah'])) ?></td>
                            <td data-label="Jatuh Tempo" class="nowrap"><?= e(tgl($p['jatuh_tempo'])) ?></td>
                            <td data-label="Bukti">
                                <?php if (!empty($p['bukti'])): ?>
                                    <button type="button" class="pay-thumb" data-act="lihat-bukti" title="Klik untuk verifikasi">
                                        <img src="<?= e(url('api/berkas.php?f=' . rawurlencode($p['bukti']))) ?>" alt="Bukti transfer <?= e($p['nama']) ?>">
                                    </button>
                                <?php else: ?>
                                    <span class="pay-thumb-empty">-</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Status" class="col-status"><?= status_badge('bayar', $p['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr data-empty class="empty-row hidden"><td colspan="7">Tidak ada tagihan pada kategori ini.</td></tr>
                </tbody>
            </table></div>
        </div>
    </div></section>
</main>
<?php include ROOT_PATH . '/components/modal-verifikasi.php'; ?>
<?php include ROOT_PATH . '/footer/footer.php'; ?>