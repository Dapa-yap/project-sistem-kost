<?php
/** Menyimpan pengajuan booking calon penghuni ke database. Balasan JSON (pop up sukses ditangani guest.js). */
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Metode request tidak diizinkan.']);
    exit;
}

if (!throttle_ok('booking', 10, 10)) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Terlalu banyak pengiriman. Coba lagi beberapa menit lagi.']);
    exit;
}

try {
    $id    = $_POST['kamar'] ?? '';
    $nama  = trim((string) ($_POST['nama'] ?? ''));
    $wa    = trim((string) ($_POST['wa'] ?? ''));
    $tgl   = $_POST['tgl'] ?? '';

    buat_booking($id, $nama, $wa, $tgl);
    throttle_hit('booking');

    echo json_encode([
        'ok'      => true,
        'message' => 'Booking berhasil dikirim.',
    ]);
} catch (AksiError $e) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
} catch (Throwable $e) {
    error_log('[KostKu] booking: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Terjadi kesalahan pada server.']);
}