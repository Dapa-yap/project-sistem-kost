<?php /** Modal verifikasi bukti pembayaran (dipakai dashboard & pembayaran admin). Diisi lewat admin.js */ ?>
<div class="modal-overlay" id="modal-verif">
    <div class="modal is-wide" role="dialog" aria-modal="true" aria-labelledby="mv-title">
        <div class="modal-head">
            <div><h3 id="mv-title">Verifikasi pembayaran</h3><p id="mv-sub">-</p></div>
            <button class="modal-x" type="button" data-close aria-label="Tutup"><?= icon('x', 16) ?></button>
        </div>
        <div class="proof"><strong>Bukti transfer</strong><span id="mv-file">-</span></div>
        <div class="modal-info">
            <div><span>Periode</span><strong id="mv-periode">-</strong></div>
            <div><span>Jumlah</span><strong id="mv-jumlah">-</strong></div>
            <div><span>Dikirim</span><strong id="mv-dikirim">-</strong></div>
            <div><span>Status</span><strong id="mv-status">-</strong></div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" type="button" data-close id="mv-tutup">Tutup</button>
            <button class="btn btn-outline" type="button" id="mv-tolak">Tolak Bukti</button>
            <button class="btn btn-accent" type="button" id="mv-terima">Terima Pembayaran</button>
        </div>
    </div>
</div>
<div class="modal-overlay" id="modal-tolak-bayar">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="tb-title">
        <div class="modal-head">
            <div><h3 id="tb-title">Tolak bukti pembayaran</h3><p>Penghuni akan melihat alasan ini dan diminta kirim ulang.</p></div>
            <button class="modal-x" type="button" data-close aria-label="Tutup"><?= icon('x', 16) ?></button>
        </div>
        <form id="tolak-bayar-form" novalidate>
            <div class="field"><label for="tb-alasan">Alasan penolakan</label>
                <textarea class="textarea" id="tb-alasan" name="alasan" placeholder="Contoh: nominal transfer tidak sesuai / foto buram" required></textarea>
            </div>
            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-close>Batal</button>
                <button class="btn btn-danger" type="submit">Tolak Bukti</button>
            </div>
        </form>
    </div>
</div>
