<?php
/**
 * Unduh laporan keuangan dalam bentuk PDF.
 *   admin/laporan-pdf.php?jenis=bulan&bulan=2026-11   -> laporan 1 bulan
 *   admin/laporan-pdf.php?jenis=tahun&tahun=2026      -> laporan setahun
 */
require_once __DIR__ . '/../config/config.php';
require_role('admin');

$autoload = ROOT_PATH . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Library PDF belum terpasang. Jalankan: composer install');
}
require_once $autoload;

use Dompdf\Dompdf;
use Dompdf\Options;

$jenis = ($_GET['jenis'] ?? 'bulan') === 'tahun' ? 'tahun' : 'bulan';

/* ---------- Ambil data ---------- */
if ($jenis === 'bulan') {
    $bulan = $_GET['bulan'] ?? date('Y-m');
    if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) $bulan = date('Y-m');
    $L        = get_laporan_keuangan($bulan);
    $periode  = periode_label($bulan . '-01');
    $judul    = 'Laporan Keuangan ' . $periode;
    $namaFile = 'laporan-keuangan-' . $bulan . '.pdf';
} else {
    $tahun = (int) ($_GET['tahun'] ?? date('Y'));
    if ($tahun < 2000 || $tahun > 2100) $tahun = (int) date('Y');
    $T        = get_laporan_tahunan($tahun);
    $judul    = 'Laporan Keuangan Tahun ' . $tahun;
    $namaFile = 'laporan-keuangan-' . $tahun . '.pdf';
}

/* ---------- Susun HTML ---------- */
ob_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    @page { margin: 36px 40px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; }
    h1 { font-size: 17px; margin: 0 0 2px; }
    .sub { color: #666; margin-bottom: 14px; }
    .ringkas { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 14px; }
    .ringkas td { border: 1px solid #ccc; padding: 8px 10px; width: 33%; }
    .ringkas .lb { color: #666; font-size: 9px; }
    .ringkas .nilai { font-size: 14px; font-weight: bold; margin: 3px 0; }
    .ringkas .cat { color: #666; font-size: 9px; }
    h2 { font-size: 12px; margin: 14px 0 6px; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #eee; text-align: left; padding: 6px; border: 1px solid #ccc; }
    table.data td { padding: 5px 6px; border: 1px solid #ccc; }
    table.data tr.total td { font-weight: bold; background: #f6f6f6; }
    .r { text-align: right; }
    .kosong { text-align: center; color: #888; padding: 14px; }
    .foot { margin-top: 18px; color: #888; font-size: 9px; }
</style>
</head>
<body>
<h1><?= e(APP_NAME) ?> - <?= e($judul) ?></h1>
<div class="sub">Dicetak <?= e(tgl(date('Y-m-d'), false)) ?>, <?= e(date('H:i')) ?> WIB</div>

<?php if ($jenis === 'bulan'): ?>

    <table class="ringkas"><tr>
        <td><div class="lb">Uang Masuk (Lunas)</div><div class="nilai"><?= e(rupiah($L['diterima'])) ?></div><div class="cat"><?= (int) $L['hitung']['lunas'] ?> tagihan</div></td>
        <td><div class="lb">Total Tagihan</div><div class="nilai"><?= e(rupiah($L['total'])) ?></div><div class="cat"><?= (int) $L['persen'] ?>% sudah tertagih</div></td>
        <td><div class="lb">Tunggakan</div><div class="nilai"><?= e(rupiah($L['tunggakan'])) ?></div><div class="cat"><?= (int) $L['hitung']['terlambat'] ?> penghuni terlambat</div></td>
    </tr></table>

    <h2>Rincian Pembayaran (<?= count($L['tagihan']) ?> tagihan)</h2>
    <table class="data">
        <thead><tr><th>Kamar</th><th>Penghuni</th><th>Jatuh Tempo</th><th class="r">Jumlah</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($L['tagihan'] as $p): ?>
            <tr>
                <td><?= e($p['kamar']) ?></td>
                <td><?= e($p['nama']) ?></td>
                <td><?= e(tgl($p['jatuh_tempo'])) ?></td>
                <td class="r"><?= e(rupiah($p['jumlah'])) ?></td>
                <td><?= e(ucfirst($p['status'])) ?><?= $p['hari'] > 0 ? ' (' . (int) $p['hari'] . ' hari)' : '' ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$L['tagihan']): ?>
            <tr><td colspan="5" class="kosong">Belum ada tagihan pada bulan ini.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

<?php else: $S = $T['sum']; ?>

    <table class="ringkas"><tr>
        <td><div class="lb">Uang Masuk (Lunas)</div><div class="nilai"><?= e(rupiah($S['diterima'])) ?></div><div class="cat"><?= (int) $S['lunas'] ?> tagihan lunas</div></td>
        <td><div class="lb">Total Tagihan</div><div class="nilai"><?= e(rupiah($S['total'])) ?></div><div class="cat"><?= (int) $S['persen'] ?>% sudah tertagih</div></td>
        <td><div class="lb">Tunggakan</div><div class="nilai"><?= e(rupiah($S['tunggakan'])) ?></div><div class="cat"><?= (int) $S['terlambat'] ?> tagihan terlambat</div></td>
    </tr></table>

    <h2>Rekap per Bulan</h2>
    <table class="data">
        <thead><tr><th>Bulan</th><th class="r">Tagihan</th><th class="r">Total Tagihan</th><th class="r">Uang Masuk</th><th class="r">Tunggakan</th></tr></thead>
        <tbody>
        <?php foreach ($T['bulan'] as $b): ?>
            <tr>
                <td><?= e($b['label']) ?></td>
                <td class="r"><?= (int) $b['jumlah_tagihan'] ?></td>
                <td class="r"><?= e(rupiah($b['total'])) ?></td>
                <td class="r"><?= e(rupiah($b['diterima'])) ?></td>
                <td class="r"><?= e(rupiah($b['tunggakan'])) ?></td>
            </tr>
        <?php endforeach; ?>
            <tr class="total">
                <td>Total <?= (int) $T['tahun'] ?></td>
                <td class="r"><?= (int) $S['jumlah_tagihan'] ?></td>
                <td class="r"><?= e(rupiah($S['total'])) ?></td>
                <td class="r"><?= e(rupiah($S['diterima'])) ?></td>
                <td class="r"><?= e(rupiah($S['tunggakan'])) ?></td>
            </tr>
        </tbody>
    </table>

<?php endif; ?>

<div class="foot">Dokumen ini dibuat otomatis oleh sistem <?= e(APP_NAME) ?>.</div>
</body>
</html>
<?php
$html = ob_get_clean();

/* ---------- Render PDF & kirim sebagai unduhan ---------- */
$opt = new Options();
$opt->set('defaultFont', 'DejaVu Sans');
$opt->set('isRemoteEnabled', false);   // tidak boleh mengambil file dari internet

$pdf = new Dompdf($opt);
$pdf->loadHtml($html, 'UTF-8');
$pdf->setPaper('A4', 'portrait');
$pdf->render();
$pdf->stream($namaFile, ['Attachment' => true]);