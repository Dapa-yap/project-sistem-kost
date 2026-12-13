/* =========================================================
   KostKu - guest.js
   Halaman publik: daftar kamar (urutkan), detail (booking & survei),
   kunjungan (pop up di halaman Fasilitas), login.
   Dipilih berdasarkan <body data-page="...">
   ========================================================= */
(function () {
    'use strict';

    var $ = KK.$, $$ = KK.$$;
    var page = document.body.dataset.page;
    var DATA = window.KOSTKU_DATA || {};

    /* Kirim form pengunjung (survey / kunjungan / reset password) ke server sebagai JSON */
    function kirim(url, fields) {
        var fd = new FormData();
        Object.keys(fields).forEach(function (k) { fd.append(k, fields[k] == null ? '' : fields[k]); });
        return fetch(KK.url(url), { method: 'POST', body: fd, credentials: 'same-origin' })
            .then(function (r) {
                return r.json().catch(function () { throw new Error('Respon server tidak dikenali.'); })
                    .then(function (j) { if (!j.ok) throw new Error(j.error || 'Terjadi kesalahan.'); return j; });
            }, function () { throw new Error('Tidak dapat terhubung ke server.'); });
    }
    function gagal(err) { KK.toast(err && err.message ? err.message : 'Gagal mengirim', 'error'); }

    /* ---------- Daftar kamar: urutkan ---------- */
    function initKamar() {
        var list = $('#room-list');
        var sel = $('#sort-room');
        if (!list || !sel) return;

        function sortRooms() {
            var cards = $$('.room-card', list);
            var mode = sel.value;

            cards.sort(function (a, b) {
                if (mode === 'nomor') {
                    return $('h3', a).textContent.localeCompare(
                        $('h3', b).textContent,
                        'id',
                        { numeric: true }
                    );
                }

                var d = (+a.dataset.harga) - (+b.dataset.harga);
                return mode === 'asc' ? d : -d;
            });

            var empty = $('[data-empty]', list);
            cards.forEach(function (c) {
                list.insertBefore(c, empty);
            });
        }

        sel.addEventListener('change', sortRooms);
        sortRooms();
    }

    /* ---------- Detail kamar: booking & survei ---------- */
    function initDetail() {
        var kamar = DATA.kamar;
        var today = KK.today();

        ['b-tgl', 's-tgl'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.min = today;
        });

        var bookingForm = $('#booking-form');
        var surveyForm = $('#survey-form');

        /* ---------- Booking ---------- */
        if (bookingForm) {
            bookingForm.addEventListener('submit', function (e) {
                e.preventDefault();
                if (!KK.validate(bookingForm)) return;

                var f = new FormData(bookingForm);
                var nama = f.get('nama');
                var wa = f.get('wa');
                var tglMasuk = f.get('tgl');
                var btn = bookingForm.querySelector('[type="submit"]');
                if (btn) btn.disabled = true;

                kirim('guest/booking-simpan.php', {
                    kamar: f.get('kamar'), nama: nama, wa: wa, tgl: tglMasuk
                }).then(function () {
                    KK.closeModal('modal-booking');
                    KK.resetForm(bookingForm);

                    KK.dialog({
                        type: 'success',
                        title: 'Booking berhasil',
                        text: 'Pengajuan booking Kamar ' + kamar + ' sudah diterima. Pengelola akan menghubungi Anda lewat WhatsApp ' + wa + '.',
                        actions: [{ label: 'Oke', cls: 'btn-accent' }]
                    });
                }).catch(gagal).then(function () {
                    if (btn) btn.disabled = false;
                });
            });
        }

        /* ---------- Survey ---------- */
        if (surveyForm) {
            surveyForm.addEventListener('submit', function (e) {
                e.preventDefault();

                if (!KK.validate(surveyForm)) return;

                var f = new FormData(surveyForm);

                // Survey hanya Senin-Sabtu
                var p = String(f.get('tgl')).split('-');
                var day = new Date(
                    +p[0],
                    +p[1] - 1,
                    +p[2]
                ).getDay();

                if (day === 0) {
                    var field = $('#s-tgl').closest('.field');

                    field.classList.add('has-error');

                    var s = document.createElement('span');
                    s.className = 'field-error';
                    s.textContent = 'Kunjungan hanya Senin–Sabtu';
                    field.appendChild(s);

                    return;
                }

                var nama = f.get('nama');
                var wa = f.get('wa');

                kirim('guest/kunjungan-simpan.php', {
                    nama: nama, wa: wa, tgl: f.get('tgl'), jam: f.get('jam'),
                    kamar: kamar, catatan: f.get('catatan')
                }).then(function () {

                    KK.closeModal('modal-survey');

                    KK.dialog({
                        type: 'success',
                        title: 'Jadwal survei terkirim',
                        text:
                            'Kunjungan ke kamar ' +
                            kamar +
                            ' pada ' +
                            KK.fmtDate(f.get('tgl'), true) +
                            ', pukul ' +
                            f.get('jam') +
                            '. Pengelola akan mengonfirmasi lewat WhatsApp.',

                        actions: [
                            {
                                label: 'Booking Kamar Ini',
                                cls: 'btn-outline',

                                onClick: function () {
                                    $('#b-nama').value = nama;
                                    $('#b-wa').value = wa;

                                    KK.openModal('modal-booking');
                                }
                            },

                            {
                                label: 'Tutup',
                                cls: 'btn-primary'
                            }
                        ]
                    });


                    KK.resetForm(surveyForm);
                }).catch(gagal);
            });
        }
    }

        /* ---------- Survey: halaman mandiri ---------- */
    function initSurvey() {
        var form = $('#survey-form');
        if (!form) return;

        // Tanggal tidak boleh sebelum hari ini
        var tgl = $('#s-tgl');
        if (tgl) tgl.min = KK.today();

        // Slot jam yang sudah lewat (khusus hari ini) dinonaktifkan
        var jamRadios = Array.prototype.slice.call(form.querySelectorAll('input[name="jam"]'));
        var jamHint = $('#jam-hint');

        function updateJam() {
            var hariIni = tgl && tgl.value === KK.today();
            var now = new Date();
            var menit = now.getHours() * 60 + now.getMinutes();
            var pertama = null;

            jamRadios.forEach(function (r) {
                var t = r.value.split(':');
                var lewat = hariIni && (+t[0] * 60 + +t[1]) <= menit;
                r.disabled = lewat;
                var card = r.closest('.radio-card');
                if (card) card.style.opacity = lewat ? '.45' : '';
                if (lewat && r.checked) r.checked = false;
                if (!lewat && !pertama) pertama = r;
            });

            if (!jamRadios.some(function (r) { return r.checked; }) && pertama) pertama.checked = true;

            if (jamHint) {
                var habis = !pertama;
                jamHint.hidden = !(hariIni && (habis || jamRadios.some(function (r) { return r.disabled; })));
                jamHint.textContent = habis
                    ? 'Semua jam survey hari ini sudah lewat. Silakan pilih tanggal lain.'
                    : 'Jam yang sudah lewat tidak bisa dipilih.';
            }
        }

        if (tgl) {
            tgl.addEventListener('change', updateJam);
            tgl.addEventListener('input', updateJam);
        }
        updateJam();

        form.addEventListener('submit', function (e) {
            e.preventDefault();               // cegah reload halaman
            if (!KK.validate(form)) return;   // cek kolom wajib

            updateJam();                      // segarkan status jam (waktu terus berjalan)
            var f = new FormData(form);

            if (!f.get('jam')) {
                KK.toast('Pilih jam survey yang masih tersedia.', 'error');
                return;
            }

            // Survey hanya Senin-Sabtu (getDay() === 0 artinya Minggu)
            var p = String(f.get('tgl')).split('-');
            var day = new Date(+p[0], +p[1] - 1, +p[2]).getDay();

            if (day === 0) {
                var field = tgl.closest('.field');
                if (!$('.field-error', field)) {
                    var s = document.createElement('span');
                    s.className = 'field-error';
                    s.textContent = 'Survey hanya Senin–Sabtu';
                    field.appendChild(s);
                }
                field.classList.add('has-error');
                return;
            }

            // Kirim ke server, lalu tampilkan pop up kalau berhasil
            kirim('guest/kunjungan-simpan.php', {
                nama: f.get('nama'),
                wa: f.get('wa'),
                tgl: f.get('tgl'),
                jam: f.get('jam')
            }).then(function () {
                KK.success(
                    'Jadwal survei terkirim',
                    'Survey pada ' + KK.fmtDate(f.get('tgl'), true) +
                    ', pukul ' + f.get('jam') + '. Silakan datang sesuai jadwal.',
                    'Tutup'
                );
                KK.resetForm(form);
                updateJam();                  // hitung ulang slot jam setelah form dikosongkan
            }).catch(gagal);                  // kalau server menolak, tampil toast error
        });
    }

    /* ---------- Login ---------- */
    function initLogin() {
        var roleInput = $('#login-role');

        var dd = $('#role-dropdown');
        var ddBtn = dd.querySelector('.dropdown-btn');
        var ddMenu = dd.querySelector('.dropdown-menu');

        function ddToggle(open) {
            ddMenu.hidden = !open;
            ddBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            dd.classList.toggle('open', open);
        }

        ddBtn.addEventListener('click', function () { ddToggle(ddMenu.hidden); });

        ddMenu.addEventListener('click', function (e) {
            var li = e.target.closest('li[data-role]');
            if (!li) return;
            roleInput.value = li.dataset.role;
            var dv = dd.querySelector('.dropdown-val');
            dv.textContent = li.textContent;
            dv.classList.remove('is-placeholder');
            dd.classList.remove('has-error');
            ddMenu.querySelectorAll('li').forEach(function (x) { x.classList.toggle('selected', x === li); });
            ddToggle(false);
        });

        document.addEventListener('click', function (e) { if (!dd.contains(e.target)) ddToggle(false); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') ddToggle(false); });

        var form = $('#login-form');

        form.addEventListener('submit', function (e) {
            var okRole = roleInput.value !== '';
            dd.classList.toggle('has-error', !okRole);
            if (!KK.validate(form) || !okRole) {
                e.preventDefault();
            }
        });

        var reset = $('#reset-form');

        reset.addEventListener('submit', function (e) {
            e.preventDefault();

            if (!KK.validate(reset)) return;

            var rf = new FormData(reset);
            kirim('guest/reset-password.php', {
                username: String(rf.get('username')).trim(), lama: rf.get('lama'), baru: rf.get('baru')
            }).then(function () {
                KK.closeModal('modal-reset');
                KK.success('Password berhasil diubah', 'Silakan masuk dengan kata sandi baru Anda.', 'Kembali');
                KK.resetForm(reset);
            }).catch(gagal);
        });
    }

    /* ---------- Jalankan sesuai halaman ---------- */
    document.addEventListener('DOMContentLoaded', function () {

        if (page === 'guest-kamar') {
            initKamar();
        }

        if (page === 'guest-detail') {
            initDetail();
        }

        if (page === 'guest-survey') {
            initSurvey();
        }

        if (page === 'guest-login') {
            initLogin();
        }
    });

})();