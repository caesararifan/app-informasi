<?php
$old = (array) $this->session->flashdata('old');
$value = static function ($key) use ($old) {
    $raw = $old[$key] ?? set_value($key, '', false);
    return htmlspecialchars(is_scalar($raw) ? (string) $raw : '', ENT_QUOTES, 'UTF-8');
};
$error = static function ($key) {
    return form_error($key, '<small class="tq-error">', '</small>');
};
$products = [
    'Sapi Bali' => ['Sapi Bali', '200–600 kg'],
    'Sapi Jenis Ekonomis' => ['Sapi Ekonomis', '250–500 kg'],
    'Sapi Jenis Medium' => ['Sapi Medium', '525–750 kg'],
    'Sapi Jenis Premium' => ['Sapi Premium', '775–1.000 kg ke atas'],
    'Domba' => ['Domba', '25–80 kg'],
    'Kambing' => ['Kambing', '25–60 kg'],
];
$selected = $value('jenis_pembelian');
$csrf = $this->config->item('csrf_protection');
?>
<style>
.tq {--ink:#24342b;--muted:#54645b;--line:#d6dfd8;--green:#246044;max-width:680px;margin:24px auto 56px;padding:0 14px;color:var(--ink);font:16px/1.5 system-ui,sans-serif}
.tq *, .tq *::before, .tq *::after {box-sizing:border-box}
.tq header {margin-bottom:20px}
.tq .brands {display:flex;align-items:center;gap:20px;margin-bottom:20px}
.tq .brands img {width:auto;height:38px;max-width:42%;object-fit:contain}
.tq h1 {font-size:clamp(24px,5vw,34px);line-height:1.2;margin:0}
.tq h2,.tq legend {font-size:19px;font-weight:700;margin:0 0 14px;color:var(--ink)}
.tq section,.tq .receipt {border:1px solid var(--line);border-radius:14px;background:white;padding:20px;margin-bottom:14px}
.tq label,.tq .field-title {display:block;font-size:15px;font-weight:600;margin:0 0 5px}
.tq input:not([type=checkbox]):not([type=radio]),.tq textarea {width:100%;min-height:46px;padding:10px 12px;border:1px solid #aebdb3;border-radius:8px;background:white;color:var(--ink);font:inherit}
.tq textarea {resize:vertical}
.tq :focus-visible {outline:3px solid #237452;outline-offset:2px}
.tq .field+.field,.tq .grid,.tq .after {margin-top:16px}
.tq .grid,.tq .choices {display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.tq .grid .field {margin:0}
.tq fieldset {margin:0;padding:0;border:0;min-width:0}
.tq .choices label {display:flex;align-items:center;gap:8px;border:1px solid var(--line);border-radius:8px;padding:10px;margin:0;cursor:pointer}
.tq input[type=radio],.tq input[type=checkbox] {accent-color:var(--green);flex:none;width:18px;height:18px;margin:0}
.tq .choices label:has(input:checked) {background:#edf6ee;border-color:var(--green)}
.tq small {display:block;font-size:13px;color:var(--muted);font-weight:400}
.tq .status:not(:empty) {margin-top:6px}
.tq .money {position:relative}
.tq .money span {position:absolute;left:12px;top:11px;color:var(--muted)}
.tq .money input:not([type=radio]) {padding-left:42px}
.tq .consent {display:flex;align-items:center;gap:10px;min-height:42px;cursor:pointer}
.tq button,.tq .button {display:inline-block;min-height:46px;border:0;border-radius:8px;padding:11px 16px;font:600 16px/1.5 system-ui,sans-serif;text-decoration:none;cursor:pointer;text-align:center}
.tq .primary {background:var(--green);color:white}
.tq .secondary {background:#eaf0eb;color:var(--ink)}
.tq button:disabled {opacity:.65;cursor:wait}
.tq .submit {width:100%;margin-top:8px}
.tq .tq-error {color:#992e21}
.tq [hidden] {display:none!important}
.tq .receipt h2 {color:var(--green)}
.tq dl {display:grid;grid-template-columns:auto 1fr;gap:6px 16px;margin:14px 0}
.tq dd {margin:0;overflow-wrap:anywhere}
.tq .actions {display:flex;gap:8px;flex-wrap:wrap;margin-top:16px}
@media(max-width:520px){.tq {margin-top:16px}.tq section,.tq .receipt {padding:16px}.tq .grid {grid-template-columns:1fr}.tq .choices label {font-size:14px}.tq .brands img {height:32px}}
</style>
<div class="tq" id="tq-app">
<header>
    <div class="brands">
        <img src="<?= base_url('assets/img/nusaqu.png') ?>" alt="NusaQu">
        <img src="<?= base_url('assets/img/pospayagen.png') ?>" alt="Pospay Agen">
    </div>
    <h1>Pendaftaran Tabungan Qurban</h1>
</header>
<form method="post" action="<?= base_url('formtabqur/createtabungan') ?>" data-lookup="<?= base_url('formtabqur/cek_sales') ?>">
    <?php if ($csrf): ?>
    <input type="hidden" data-csrf data-cookie="<?= html_escape($this->config->item('cookie_prefix') . ($this->config->item('csrf_cookie_name') ?: 'csrf_cookie_name')) ?>" name="<?= html_escape($this->security->get_csrf_token_name()) ?>" value="<?= html_escape($this->security->get_csrf_hash()) ?>">
    <?php endif; ?>
    <?= $this->session->flashdata('message') ?>
    <section>
        <h2>Agen</h2>
        <label for="tq-agent">Kode agen</label>
        <input id="tq-agent" name="kode_sales" value="<?= $value('kode_sales') ?>" autocomplete="off" aria-describedby="tq-agent-status">
        <small class="status" id="tq-agent-status" role="status"></small>
        <?= $error('kode_sales') ?>
    </section>
    <section>
        <h2>Data konsumen</h2>
        <div class="field">
            <label for="tq-name">Nama lengkap</label>
            <input id="tq-name" name="nama_konsumen" autocomplete="name" value="<?= $value('nama_konsumen') ?>">
            <?= $error('nama_konsumen') ?>
        </div>
        <div class="grid">
            <div class="field">
                <label for="tq-phone">Nomor telepon / WhatsApp</label>
                <input id="tq-phone" name="no_konsumen" type="tel" autocomplete="tel" placeholder="08…" value="<?= $value('no_konsumen') ?>">
                <?= $error('no_konsumen') ?>
            </div>
            <div class="field">
                <label for="tq-email">Email</label>
                <input id="tq-email" name="email_konsumen" type="email" autocomplete="email" value="<?= $value('email_konsumen') ?>">
                <?= $error('email_konsumen') ?>
            </div>
        </div>
    </section>
    <section>
        <h2>Rencana qurban</h2>
        <fieldset>
            <legend class="field-title">Pilih jenis hewan</legend>
            <div class="choices">
            <?php foreach ($products as $key => $product): ?>
                <label><input type="radio" name="jenis_pembelian" value="<?= $key ?>" <?= strcasecmp($selected, $key) === 0 ? 'checked' : '' ?>>
                    <span><?= $product[0] ?><small><?= $product[1] ?></small></span>
                </label>
            <?php endforeach; ?>
            </div>
            <?= $error('jenis_pembelian') ?>
        </fieldset>
        <div class="field after">
            <label for="tq-estimate">Target bobot atau anggaran</label>
            <textarea id="tq-estimate" name="estimasi" rows="2" placeholder="Contoh: sekitar 450 kg atau Rp25 juta"><?= $value('estimasi') ?></textarea>
            <?= $error('estimasi') ?>
        </div>
        <div class="field">
            <label for="tq-dp">Uang muka (DP)</label>
            <div class="money"><span aria-hidden="true">Rp</span><input id="tq-dp" name="jumlah_dp" inputmode="numeric" placeholder="0" value="<?= $value('jumlah_dp') ?>"></div>
            <?= $error('jumlah_dp') ?>
        </div>
    </section>
    <label class="consent"><input type="checkbox" required name="checkbox" value="Yes">Saya sudah memeriksa data konsumen dan rencana qurban.</label>
    <?= $this->session->flashdata('checkbox') ?>
    <p class="tq-error" id="tq-error" role="alert" hidden></p>
    <button class="primary submit" type="submit">Simpan pendaftaran</button>
</form>
<section class="receipt" id="tq-receipt" aria-labelledby="tq-done" hidden>
    <h2 id="tq-done" tabindex="-1">Pendaftaran berhasil</h2>
    <dl>
        <dt>ID transaksi</dt><dd data-result="id_transaksi"></dd>
        <dt>Nama konsumen</dt><dd data-result="nama_customer"></dd>
        <dt>Nomor konsumen</dt><dd data-result="no_customer"></dd>
        <dt>Kode bayar</dt><dd data-result="kode_bayar"></dd>
    </dl>
    <p><a id="tq-pay" target="_blank" rel="noopener noreferrer" hidden>Buka tautan pembayaran</a></p>
    <p><a href="https://app.nusaqu.id/auth" target="_blank" rel="noopener noreferrer">Masuk ke akun konsumen</a></p>
    <details id="tq-access" hidden><summary>Lihat kata sandi awal</summary><strong id="tq-password"></strong><small>Segera ganti setelah masuk.</small></details>
    <div class="actions">
        <a class="button primary" id="tq-wa" target="_blank" rel="noopener noreferrer" hidden>Buka WhatsApp konsumen</a>
        <button class="secondary" id="tq-next" type="button">Daftarkan konsumen berikutnya</button>
    </div>
</section>
</div>
<script>
(() => {
    const root = document.getElementById('tq-app');
    const get = selector => root.querySelector(selector);
    const form = get('form');
    const agent = get('#tq-agent');
    const status = get('#tq-agent-status');
    const dp = get('#tq-dp');
    const submit = get('[type=submit]');
    const error = get('#tq-error');
    const receipt = get('#tq-receipt');
    const csrf = get('[data-csrf]');
    let timer, lookup = Promise.resolve(), revision = 0, saving = false;

    function addToken(data) {
        if (!csrf) return;
        const cookie = document.cookie.split('; ').find(pair => pair.startsWith(csrf.dataset.cookie + '='));
        if (cookie) csrf.value = decodeURIComponent(cookie.slice(cookie.indexOf('=') + 1));
        data.set(csrf.name, csrf.value);
    }
    async function post(url, data) {
        addToken(data);
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), url === form.dataset.lookup ? 6000 : 30000);
        try {
            const response = await fetch(url, {method:'POST', credentials:'same-origin', signal:controller.signal,
                headers:{'X-Requested-With':'XMLHttpRequest'}, body:data});
            let result;
            try { result = await response.json(); } catch (_) { throw new Error('Respons server belum terbaca.'); }
            if (!response.ok) throw new Error(result?.message || 'Server belum dapat memproses permintaan.');
            return result;
        } catch (failure) {
            if (failure.name === 'AbortError' || failure instanceof TypeError) throw new Error('Koneksi ke server terputus.');
            throw failure;
        } finally { clearTimeout(timeout); }
    }
    function scheduleLookup() {
        clearTimeout(timer);
        const version = ++revision;
        const code = agent.value.trim();
        status.textContent = '';
        if (saving || code.length < 3) return;
        timer = setTimeout(() => {
            lookup = lookup.then(async () => {
                if (version !== revision || saving) return;
                status.textContent = 'Memeriksa kode agen…';
                try {
                    const result = await post(form.dataset.lookup, new URLSearchParams({kode_sales:code}));
                    if (version === revision) status.textContent = result.status === 'ada'
                        ? 'Agen ditemukan · ' + result.nama : 'Kode baru. Agen akan dibuat saat pendaftaran disimpan.';
                } catch (_) {
                    if (version === revision) status.textContent = 'Kode agen belum dapat diperiksa. Pastikan kodenya benar.';
                }
            });
        }, 350);
    }
    function formatDp() {
        const raw = dp.value;
        dp.setCustomValidity('');
        if (!/^[\d.]*$/.test(raw)) {
            dp.setCustomValidity('Masukkan nominal rupiah dalam angka bulat.');
            return;
        }
        const caret = dp.selectionStart ?? raw.length;
        let digitsBefore = raw.slice(0, caret).replace(/\D/g, '').length;
        const formatted = raw.replace(/\./g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        if (formatted !== raw) {
            dp.value = formatted;
            let pos = 0;
            while (digitsBefore && pos < formatted.length) {
                if (/\d/.test(formatted[pos++])) digitsBefore--;
            }
            dp.setSelectionRange(pos, pos);
        }
    }
    function paymentLink(value) {
        try {
            const url = new URL(value);
            return ['https:', 'http:'].includes(url.protocol) ? url.href : '';
        } catch (_) { return ''; }
    }
    function showReceipt(result) {
        for (const node of root.querySelectorAll('[data-result]')) node.textContent = result[node.dataset.result] ?? '—';
        const pay = get('#tq-pay');
        const link = paymentLink(result.payment_url);
        pay.hidden = !link;
        if (link) pay.href = link; else pay.removeAttribute('href');
        get('#tq-password').textContent = result.password ?? '';
        get('#tq-access').open = false;
        get('#tq-access').hidden = !result.password;
        const phone = String(result.no_customer ?? '').replace(/\D/g,'').replace(/^0/,'62').replace(/^8/,'628');
        const wa = get('#tq-wa');
        wa.hidden = !/^\d{7,15}$/.test(phone);
        const lines = ['Halo ' + (result.nama_customer || '') + ', berikut detail Tabungan Qurban NusaQu.',
            'ID transaksi: ' + (result.id_transaksi ?? '—'), 'Kode bayar: ' + (result.kode_bayar ?? '—')];
        if (link) lines.push('Tautan pembayaran: ' + link);
        lines.push('Akun konsumen: https://app.nusaqu.id/auth');
        if (!wa.hidden) wa.href = 'https://wa.me/' + phone + '?text=' + encodeURIComponent(lines.join('\n'));
        else wa.removeAttribute('href');
        form.hidden = true;
        receipt.hidden = false;
        get('#tq-done').focus();
    }
    dp.addEventListener('input', formatDp);
    formatDp();
    agent.addEventListener('input', scheduleLookup);
    scheduleLookup();
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (saving || !form.reportValidity()) return;
        saving = true;
        clearTimeout(timer);
        revision++;
        if (status.textContent === 'Memeriksa kode agen…') status.textContent = '';
        submit.disabled = true;
        submit.textContent = 'Menyimpan…';
        error.hidden = true;
        const data = new URLSearchParams(new FormData(form));
        data.set('jumlah_dp', dp.value.replace(/\./g, ''));
        data.set('kode_sales', agent.value.trim());
        if (!data.has('jenis_pembelian')) data.set('jenis_pembelian', 'Pilih');
        try {
            await lookup;
            const result = await post(form.action, data);
            if (result.status === 'success') showReceipt(result);
            else {
                error.textContent = result.message || 'Periksa kembali data pendaftaran.';
                error.hidden = false;
            }
        } catch (failure) {
            error.textContent = (failure.message || 'Koneksi terputus.') + ' Periksa status transaksi sebelum mengirim ulang.';
            error.hidden = false;
        } finally {
            saving = false;
            submit.disabled = false;
            submit.textContent = 'Simpan pendaftaran';
        }
    });
    get('#tq-next').addEventListener('click', () => {
        const code = agent.value.trim();
        form.reset();
        for (const field of form.querySelectorAll('input:not([type=hidden]),textarea')) {
            if (field.type === 'radio' || field.type === 'checkbox') field.checked = false;
            else field.value = '';
        }
        agent.value = code;
        formatDp();
        get('#tq-password').textContent = '';
        get('#tq-wa').removeAttribute('href');
        get('#tq-pay').removeAttribute('href');
        for (const node of root.querySelectorAll('[data-result]')) node.textContent = '';
        receipt.hidden = true;
        form.hidden = false;
        for (const node of form.querySelectorAll('small.tq-error')) node.hidden = true;
        scheduleLookup();
        get('#tq-name').focus();
    });
})();
</script>