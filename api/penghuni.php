
<?php
/** Endpoint penghuni. POST: aksi=<nama>&csrf=... */
require_once __DIR__ . '/_boot.php';

$u = api_guard('penghuni');

api_run(function () use ($u) {
    switch (post('aksi')) {

        case 'ajukan_pindah':
            ajukan_pindah(
                $u['id'],
                post('tujuan'),
                post('tgl'),
                post('alasan')
            );
            return [];

        case 'ganti_password':
            // Fungsi backend akan memeriksa status wajib_ganti_password
            // langsung dari database, bukan mempercayai data dari browser.
            ganti_password_saya(
                $u['id'],
                post('lama'),
                post('baru'),
                post('ulang')
            );

            // Perbarui status sesi setelah perubahan berhasil.
            $_SESSION['user']['wajib_ganti_password'] = false;

            return [];

        case 'ganti_hp':
            ganti_hp_saya($u['id'], post('hp'));
            return [];

        case 'kirim_bukti':
            $nama = kirim_bukti(
                $u['id'],
                post('id'),
                $_FILES['bukti'] ?? null
            );

            return ['bukti' => $nama];

        case 'kirim_bukti_semua':
            return kirim_bukti_semua(
                $u['id'],
                $_FILES['bukti'] ?? null
            );

        case 'buat_aduan':
            buat_aduan(
                $u['id'],
                post('deskripsi'),
                $_FILES['foto'] ?? null
            );
            return [];
    }

    gagal('Aksi tidak dikenal.');
});
