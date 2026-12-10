
/* =========================================================
   KostKu - penghuni.js
   Dashboard, pembayaran, pengaduan, dan pengaturan akun.
   Semua aksi disimpan lewat api/penghuni.php.
   ========================================================= */
(function () {
    'use strict';

    var $ = KK.$, $$ = KK.$$;
    var page = document.body.dataset.page;
    var DATA = window.KOSTKU_DATA || {};

    function fail(err) {
        KK.toast(err && err.message ? err.message : 'Gagal menyimpan', 'error');
    }

    var BISA_BAYAR = ['belum', 'terlambat', 'ditolak'];

    function berkas(f) {
        return KK.url('api/berkas.php?f=' + encodeURIComponent(f));
    }

    function buktiHtml(f) {
        if (!f) return 'Belum ada bukti';
        var src = KK.esc(berkas(f));
        return '<a href="' + src + '" data-zoom title="Klik untuk memperbesar">' +
            '<img class="proof-img" src="' + src + '" alt="Bukti transfer"></a>';
    }

    /* ---------- Dashboard: ajukan pindah kamar ---------- */
    function initDashboard() {
        var form = $('#pindah-form');
        if (!form) return;

        $('#p-tgl').min = KK.today();

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            if (!KK.validate(form)) return;

            var f = new FormData(form);

            KK.api('penghuni', 'ajukan_pindah', {
                tujuan: f.get('tujuan'),
                tgl: f.get('tgl'),
                alasan: f.get('alasan')
            }).then(function () {
                KK.reloadWith({
                    title: 'Pengajuan terkirim',
                    text: 'Pengajuan pindah ke kamar ' + f.get('tujuan') +
                        ' pada ' + KK.fmtDate(f.get('tgl')) +
                        ' sudah diterima. Pengelola akan meninjau dan menghubungi Anda.'
                });
            }).catch(fail);
        });
    }

    /* ---------- Akun: ganti WA dan kata sandi ---------- */
    function initAkun() {
        var hpForm = $('#hp-form');

        if (hpForm) {
            hpForm.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!KK.validate(hpForm)) return;

                KK.api('penghuni', 'ganti_hp', {
                    hp: new FormData(hpForm).get('hp')
                }).then(function () {
                    KK.reloadWith({
                        title: 'Nomor diperbarui',
                        text: 'Nomor WhatsApp Anda sudah diganti.'
                    });
                }).catch(fail);
            });
        }

        var pwForm = $('#pw-form');
        if (!pwForm) return;

        // Status ini hanya untuk mengatur tampilan dan data yang dikirim.
        // Backend tetap wajib memeriksa status wajib_ganti_password dari database.
        var forceChange = pwForm.dataset.forceChange === '1';

        // Jika wajib ganti password, modal langsung dibuka.
        // Password sementara sudah diperiksa ketika login.
        if (forceChange) {
            KK.openModal('modal-pw');
        }

        pwForm.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!KK.validate(pwForm)) return;

            var f = new FormData(pwForm);
            var passwordBaru = String(f.get('baru') || '');
            var passwordUlang = String(f.get('ulang') || '');

            if (passwordBaru.length < 8) {
                KK.toast('Kata sandi baru minimal 8 karakter.', 'error');
                return;
            }

            if (passwordBaru !== passwordUlang) {
                KK.toast('Kata sandi baru dan pengulangannya tidak sama.', 'error');
                return;
            }

            var dataPassword = {
                baru: passwordBaru,
                ulang: passwordUlang
            };

            // Penggantian password biasa tetap meminta password lama.
            // Penggantian wajib setelah reset tidak meminta password lama lagi.
            if (!forceChange) {
                dataPassword.lama = f.get('lama');
            }

            var btn = $('button[type="submit"]', pwForm);
            if (btn) btn.disabled = true;

            KK.api('penghuni', 'ganti_password', dataPassword)
                .then(function () {
                    KK.reloadWith({
                        title: 'Kata sandi berhasil diganti',
                        text: 'Kata sandi baru Anda sudah tersimpan. Silakan gunakan kata sandi baru untuk login berikutnya.'
                    });
                })
                .catch(function (err) {
                    if (btn) btn.disabled = false;
                    fail(err);
                });
        });
    }

    /* ---------- Pembayaran ---------- */
    function initPembayaran() {
        var body = $('#pay-body');
        var current = null;
        var modeSemua = false;

        function rowData(tr) {
            return JSON.parse(tr.getAttribute('data-row'));
        }

        function saveRow(tr, d) {
            tr.setAttribute('data-row', JSON.stringify(d));
        }

        function refreshStats() {
            var rows = $$('tr[data-row]', body).map(rowData);
            var lunas = rows.filter(function (r) {
                return r.status === 'lunas';
            });
            var aktif = rows.filter(function (r) {
                return BISA_BAYAR.indexOf(r.status) !== -1;
            }).pop();

            $('#stat-lunas').textContent = KK.rupiah(
                lunas.reduce(function (a, r) {
                    return a + r.jumlah;
                }, 0)
            );

            $('#stat-lunas-note').textContent =
                lunas.length + ' pembayaran lunas';

            var today = new Date(new Date().toDateString());

            var telat = rows.filter(function (r) {
                return r.status === 'terlambat';
            });

            var banner = $('#late-banner');

            if (banner) {
                banner.classList.toggle('hidden', !telat.length);

                if (telat.length) {
                    var q = telat[telat.length - 1].jatuh_tempo.split('-');

                    var hari = Math.max(
                        0,
                        Math.floor(
                            (today - new Date(+q[0], +q[1] - 1, +q[2])) / 86400000
                        )
                    );

                    $('#late-banner-title').textContent =
                        'Anda memiliki ' + telat.length + ' tagihan terlambat';

                    $('#late-banner-sub').textContent =
                        'Total ' +
                        KK.rupiah(telat.reduce(function (a, r) {
                            return a + r.jumlah;
                        }, 0)) +
                        ' · terlambat paling lama ' + hari +
                        ' hari. Segera lunasi dan unggah bukti pembayaran.';
                }
            }

            if (aktif) {
                $('#stat-aktif').textContent = KK.rupiah(aktif.jumlah);
                $('#stat-aktif-note').textContent = 'Periode ' + aktif.periode;

                var p = aktif.jatuh_tempo.split('-');

                $('#stat-tempo').textContent =
                    (+p[2]) + ' ' +
                    KK.fmtDate(aktif.jatuh_tempo).split(' ')[1].slice(0, 3);

                var days = Math.ceil(
                    (new Date(+p[0], +p[1] - 1, +p[2]) -
                        new Date(new Date().toDateString())) / 86400000
                );

                $('#stat-tempo-note').textContent =
                    'Sisa ' + Math.max(0, days) + ' hari';
            } else {
                $('#stat-aktif').textContent = 'Rp 0';
                $('#stat-aktif-note').textContent = 'Tidak ada tagihan aktif';
                $('#stat-tempo').textContent = '-';
                $('#stat-tempo-note').textContent = 'Semua tagihan tertangani';
            }
        }

        function updateRowUI(tr, d) {
            tr.dataset.status = d.status;

            $('.col-status', tr).innerHTML =
                KK.badge('bayar', d.status);

            $('.bukti', tr).innerHTML = d.bukti
                ? '<a class="file" data-act="foto" href="' +
                    KK.esc(berkas(d.bukti)) + '">Lihat foto</a>'
                : '—';

            $('.col-aksi', tr).innerHTML =
                '<div class="actions">' +
                (BISA_BAYAR.indexOf(d.status) !== -1
                    ? '<button class="btn btn-outline btn-sm" type="button" data-act="bukti">Kirim Bukti</button>' +
                      '<button class="btn btn-accent btn-sm" type="button" data-act="bayar">Bayar</button>'
                    : '<button class="btn btn-outline btn-sm" type="button" data-act="detail">Detail</button>') +
                '</div>';

            KK.applyChipFilter($('.chips[data-filter-target="#pay-body"]'));
        }

        function barisTelat() {
            return $$('tr[data-row]', body).filter(function (r) {
                return r.dataset.status === 'terlambat';
            });
        }

        function totalTelat() {
            return barisTelat().reduce(function (a, r) {
                return a + rowData(r).jumlah;
            }, 0);
        }

        function openBayar(tr) {
            current = tr;
            var d = rowData(tr);

            if (modeSemua) {
                $('#mrk-title').textContent = 'Bayar semua tagihan terlambat';
                $('#mrk-total').textContent = KK.rupiah(totalTelat());
                $('#mrk-tempo').textContent =
                    'Sekarang (' + barisTelat().length + ' tagihan terlambat)';
            } else {
                $('#mrk-title').textContent = 'Bayar tagihan ' + d.periode;
                $('#mrk-total').textContent = KK.rupiah(d.jumlah);
                $('#mrk-tempo').textContent = KK.fmtDate(d.jatuh_tempo);
            }

            KK.openModal('modal-rekening');
        }

        function openBukti(tr) {
            current = tr;
            var d = rowData(tr);

            if (modeSemua) {
                $('#mbk-title').textContent = 'Bayar semua tagihan terlambat';
                $('#mbk-jumlah').textContent = KK.rupiah(totalTelat());
                $('#mbk-tempo').textContent =
                    barisTelat().length + ' tagihan terlambat';
            } else {
                $('#mbk-title').textContent = 'Bayar tagihan ' + d.periode;
                $('#mbk-jumlah').textContent = KK.rupiah(d.jumlah);
                $('#mbk-tempo').textContent = KK.fmtDate(d.jatuh_tempo);
            }

            KK.resetForm($('#bukti-form'));
            KK.openModal('modal-bukti');
        }

        function openFoto(tr) {
            var d = rowData(tr);
            if (!d.bukti) return;

            $('#mft-sub').textContent = 'Tagihan ' + d.periode;
            $('#mft-img').src = berkas(d.bukti);
            KK.openModal('modal-foto');
        }

        function openDetail(tr) {
            var d = rowData(tr);

            $('#mdt-title').textContent = 'Tagihan ' + d.periode;
            $('#mdt-sub').textContent = 'Rincian pembayaran sewa kamar.';
            $('#mdt-proof').classList.toggle('is-empty', !d.bukti);
            $('#mdt-file').innerHTML = buktiHtml(d.bukti);

            $('#mdt-info').innerHTML =
                '<div><span>Periode</span><strong>' + KK.esc(d.periode) + '</strong></div>' +
                '<div><span>Tanggal tagihan</span><strong>' + KK.fmtDate(d.tgl_tagihan) + '</strong></div>' +
                '<div><span>Jatuh tempo</span><strong>' + KK.fmtDate(d.jatuh_tempo) + '</strong></div>' +
                '<div><span>Jumlah</span><strong>' + KK.rupiah(d.jumlah) + '</strong></div>' +
                '<div><span>Status</span><strong>' + KK.badge('bayar', d.status) + '</strong></div>';

            if (d.status === 'ditolak' && d.catatan_tolak) {
                $('#mdt-info').innerHTML +=
                    '<div><span>Alasan ditolak</span><strong>' +
                    KK.esc(d.catatan_tolak) + '</strong></div>';
            }

            KK.openModal('modal-detail');
        }

        body.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-act]');
            if (!btn) return;

            var tr = btn.closest('tr');
            var act = btn.dataset.act;

            modeSemua = false;

            if (act === 'bayar') openBayar(tr);
            else if (act === 'bukti') openBukti(tr);
            else if (act === 'foto') {
                e.preventDefault();
                openFoto(tr);
            } else if (act === 'detail') {
                e.preventDefault();
                openDetail(tr);
            }
        });

        var lateBtn = $('#late-banner-btn');

        if (lateBtn) {
            lateBtn.addEventListener('click', function () {
                var trs = barisTelat();
                if (!trs.length) return;

                var tertua = trs[trs.length - 1];

                if (trs.length === 1) {
                    modeSemua = false;
                    openBayar(tertua);
                    return;
                }

                var dt = rowData(tertua);

                $('#mpb-sub').textContent =
                    'Anda punya ' + trs.length +
                    ' tagihan terlambat. Mau dibayar bagaimana?';

                $('#pc-bulanan-periode').textContent = dt.periode;
                $('#pc-bulanan-jumlah').textContent = KK.rupiah(dt.jumlah);
                $('#pc-semua-n').textContent = trs.length;
                $('#pc-semua-total').textContent = KK.rupiah(totalTelat());

                KK.openModal('modal-pilih-bayar');
            });
        }

        $('#pc-bulanan').addEventListener('click', function () {
            var trs = barisTelat();
            if (!trs.length) return;

            modeSemua = false;
            KK.closeModal('modal-pilih-bayar');
            openBayar(trs[trs.length - 1]);
        });

        $('#pc-semua').addEventListener('click', function () {
            var trs = barisTelat();
            if (!trs.length) return;

            modeSemua = true;
            KK.closeModal('modal-pilih-bayar');
            openBayar(trs[trs.length - 1]);
        });

        $('#mrk-copy').addEventListener('click', function () {
            var no = $('#mrk-number').textContent.replace(/\s+/g, '');
            var el = document.createElement('span');

            el.setAttribute('data-copy', no);
            document.body.appendChild(el);
            el.click();
            el.remove();
        });

        $('#mrk-upload').addEventListener('click', function () {
            KK.closeModal('modal-rekening');
            openBukti(current);
        });

        var form = $('#bukti-form');

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var input = form.querySelector('input[type=file]');

            if (!input.files.length) {
                KK.toast('Pilih foto bukti pembayaran dulu', 'error');
                return;
            }

            var d = rowData(current);
            var btn = $('button[type=submit]', form);
            btn.disabled = true;

            if (modeSemua) {
                KK.api('penghuni', 'kirim_bukti_semua', {}, {
                    bukti: input.files[0]
                }).then(function (res) {
                    barisTelat().forEach(function (tr) {
                        var x = rowData(tr);
                        x.status = 'menunggu';
                        x.bukti = res.bukti;
                        saveRow(tr, x);
                        updateRowUI(tr, x);
                    });

                    refreshStats();
                    KK.closeModal('modal-bukti');

                    KK.success(
                        'Bukti terkirim',
                        res.jumlah + ' tagihan terlambat sedang menunggu verifikasi pengelola.',
                        'Tutup'
                    );

                    KK.resetForm(form);
                    modeSemua = false;
                }).catch(fail).then(function () {
                    btn.disabled = false;
                });

                return;
            }

            KK.api('penghuni', 'kirim_bukti', {
                id: d.id
            }, {
                bukti: input.files[0]
            }).then(function (res) {
                d.status = 'menunggu';
                d.bukti = res.bukti;

                saveRow(current, d);
                updateRowUI(current, d);
                refreshStats();
                KK.closeModal('modal-bukti');

                KK.success(
                    'Bukti terkirim',
                    'Pembayaran ' + d.periode +
                    ' sedang menunggu verifikasi pengelola.',
                    'Tutup'
                );

                KK.resetForm(form);
            }).catch(fail).then(function () {
                btn.disabled = false;
            });
        });

        if (DATA.bukaBayar) {
            var tr = $$('tr[data-periode]', body).filter(function (r) {
                return r.dataset.periode === DATA.bukaBayar &&
                    BISA_BAYAR.indexOf(r.dataset.status) !== -1;
            })[0];

            if (tr) openBayar(tr);
        }
    }

    /* ---------- Pengaduan ---------- */
    function initPengaduan() {
        var form = $('#aduan-form');

        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!KK.validate(form)) return;

            var btn = $('button[type=submit]', form);
            btn.disabled = true;

            KK.api('penghuni', 'buat_aduan', {
                deskripsi: $('#a-desk').value.trim()
            }, {
                foto: (form.querySelector('input[type=file]').files || [])[0]
            }).then(function () {
                KK.reloadWith({
                    title: 'Pengaduan terkirim',
                    text: 'Pengelola akan meninjau laporan Anda. Status bisa dipantau di Riwayat Pengaduan.'
                });
            }).catch(function (err) {
                btn.disabled = false;
                fail(err);
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (page === 'penghuni-dashboard') initDashboard();
        if (page === 'penghuni-profil') initAkun();
        if (page === 'penghuni-pembayaran') initPembayaran();
        if (page === 'penghuni-pengaduan') initPengaduan();
    });

})();
