<?php
require_once __DIR__ . '/../config/config.php';
require_role('admin');

$role = 'admin'; $pageTitle = 'Pembayaran'; $pageId = 'admin-pembayaran'; $activeMenu = 'pembayaran';
$pay = get_pembayaran_admin();
$pageData = ['pembayaran' => $pay];

// hitungan untuk kotak ringkasan: ditolak dihitung sebagai belum dibayar, terlambat punya kotak sendiri
$hit = ['lunas' => 0, 'menunggu' => 0, 'belum' => 0, 'terlambat' => 0];
$tunggakan = 0;
foreach ($pay as $p) {
    $k = $p['status'] === 'ditolak' ? 'belum' : $p['status'];
    if (isset($hit[$k])) $hit[$k]++;
    if ($p['status'] === 'terlambat') $tunggakan += (int) $p['jumlah'];
}
$total  = count($pay);

include ROOT_PATH . '/header/header.php';
?>
<main>
    <section class="page-head"><div class="container">
        <h1>Pembayaran</h1><p>Verifikasi bukti transfer penghuni.</p>
    </div></section>

    <section class="page-body" style="padding-top:28px"><div class="container">

        <div class="stats cols-4">
            <div class="stat">
                <div class="stat-label">Lunas</div>
                <div class="stat-value" id="ps-lunas"><?= (int) $hit['lunas'] ?></div>
                <div class="stat-note">dari <span id="ps-total"><?= (int) $total ?></span> tagihan</div>
            </div>
            <div class="stat">
                <div class="stat-label">Menunggu</div>
                <div class="stat-value" id="ps-menunggu"><?= (int) $hit['menunggu'] ?></div>
                <div class="stat-note">Perlu diverifikasi</div>
            </div>
            <div class="stat">
                <div class="stat-label">Belum Dibayar</div>
                <div class="stat-value" id="ps-belum"><?= (int) $hit['belum'] ?></div>
                <div class="stat-note">Belum jatuh tempo / ditolak</div>
            </div>
            <div class="stat">
                <div class="stat-label">Terlambat</div>
                <div class="stat-value" id="ps-terlambat"><?= (int) $hit['terlambat'] ?></div>
                <div class="stat-note">Tunggakan <span id="ps-tunggakan"><?= e(rupiah($tunggakan)) ?></span></div>
            </div>
        </div>

        <div class="chips chip-row" data-filter-target="#pay-body" data-filter-attr="status">
            <button class="chip active" data-filter="all">Semua</button>
            <button class="chip" data-filter="menunggu">Menunggu</button>
            <button class="chip" data-filter="belum">Belum Dibayar</button>
            <button class="chip" data-filter="lunas">Lunas</button>
            <button class="chip" data-filter="terlambat">Terlambat</button>
        </div>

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
                                    <button type="button" class="btn btn-outline btn-sm" data-act="lihat-bukti">Lihat bukti</button>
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