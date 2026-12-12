{{-- Cookie consent banner: only stores the visitor's consent choice. --}}
<div id="bsd-cookie-banner" class="bsd-cookie-banner" role="dialog" aria-modal="false" aria-labelledby="bsd-cookie-title" aria-describedby="bsd-cookie-description" hidden>
    <div class="bsd-cookie-card">
        <div class="bsd-cookie-icon" aria-hidden="true">🍃</div>
        <div class="bsd-cookie-copy">
            <p class="bsd-cookie-eyebrow">PRIVASI & KENYAMANAN</p>
            <h2 id="bsd-cookie-title">Kami menggunakan cookies</h2>
            <p id="bsd-cookie-description">Cookies yang diperlukan membantu menjaga sesi, keamanan, dan fungsi dasar Bank Sampah Digital. Kamu dapat mengatur pilihan cookies opsional kapan saja.</p>
            <a class="bsd-cookie-policy-link" href="{{ route('cookies.policy') }}">Pelajari Kebijakan Cookies</a>
        </div>
        <div class="bsd-cookie-actions">
            <button type="button" class="bsd-cookie-button bsd-cookie-button-quiet" data-cookie-reject>Hanya yang Wajib</button>
            <button type="button" class="bsd-cookie-button bsd-cookie-button-outline" data-cookie-settings>Atur Pilihan</button>
            <button type="button" class="bsd-cookie-button bsd-cookie-button-primary" data-cookie-accept>Terima Semua</button>
        </div>
    </div>
</div>

<div id="bsd-cookie-modal" class="bsd-cookie-modal" role="dialog" aria-modal="true" aria-labelledby="bsd-cookie-modal-title" hidden>
    <div class="bsd-cookie-modal-backdrop" data-cookie-close></div>
    <section class="bsd-cookie-modal-panel">
        <button type="button" class="bsd-cookie-close" data-cookie-close aria-label="Tutup pengaturan cookies">×</button>
        <p class="bsd-cookie-eyebrow">PREFERENSI PRIVASI</p>
        <h2 id="bsd-cookie-modal-title">Atur penggunaan cookies</h2>
        <p class="bsd-cookie-modal-intro">Pilih jenis cookies yang kamu izinkan. Cookies wajib selalu aktif karena diperlukan agar fitur inti dan keamanan aplikasi dapat berjalan.</p>

        <div class="bsd-cookie-option">
            <div><strong>Cookies wajib</strong><p>Digunakan untuk sesi login, keamanan, dan fungsi dasar aplikasi.</p></div>
            <span class="bsd-cookie-always">Selalu aktif</span>
        </div>
        <label class="bsd-cookie-option" for="bsd-cookie-preferences">
            <div><strong>Cookies preferensi</strong><p>Dapat digunakan untuk mengingat pilihan atau pengaturan yang kamu buat.</p></div>
            <input id="bsd-cookie-preferences" type="checkbox" class="bsd-cookie-toggle">
        </label>
        <label class="bsd-cookie-option" for="bsd-cookie-analytics">
            <div><strong>Cookies analitik</strong><p>Dapat digunakan untuk memahami penggunaan website apabila layanan analitik diaktifkan.</p></div>
            <input id="bsd-cookie-analytics" type="checkbox" class="bsd-cookie-toggle">
        </label>
        <p class="bsd-cookie-note">Saat ini aplikasi menyimpan pilihan persetujuan cookies ini. Kategori opsional tidak mengaktifkan layanan pelacakan pihak ketiga secara otomatis.</p>
        <div class="bsd-cookie-modal-actions">
            <button type="button" class="bsd-cookie-button bsd-cookie-button-quiet" data-cookie-reject>Hanya yang Wajib</button>
            <button type="button" class="bsd-cookie-button bsd-cookie-button-primary" data-cookie-save>Simpan Pilihan</button>
        </div>
        <a class="bsd-cookie-policy-link" href="{{ route('cookies.policy') }}">Baca Kebijakan Cookies lengkap</a>
    </section>
</div>

<style>
.bsd-cookie-banner[hidden],.bsd-cookie-modal[hidden]{display:none!important}
.bsd-cookie-banner{position:fixed;z-index:9998;left:22px;right:22px;bottom:22px;display:flex;justify-content:center;pointer-events:none;font-family:inherit;opacity:0;transform:translate3d(0,34px,0) scale(.975);filter:blur(7px);transition:opacity .52s ease,transform .68s cubic-bezier(.2,.85,.2,1),filter .52s ease}
.bsd-cookie-banner.is-visible{opacity:1;transform:translate3d(0,0,0) scale(1);filter:blur(0)}
.bsd-cookie-banner.is-leaving{opacity:0;transform:translate3d(0,28px,0) scale(.97);filter:blur(6px);pointer-events:none}
.bsd-cookie-card{transform:translateY(8px);transition:transform .68s cubic-bezier(.2,.85,.2,1),box-shadow .25s ease}
.bsd-cookie-banner.is-visible .bsd-cookie-card{transform:translateY(0)}
.bsd-cookie-banner.is-visible .bsd-cookie-icon{animation:bsd-cookie-pop .72s cubic-bezier(.18,.89,.32,1.28) both}
@keyframes bsd-cookie-pop{0%{opacity:0;transform:rotate(-18deg) scale(.55)}65%{opacity:1;transform:rotate(7deg) scale(1.12)}100%{transform:rotate(0) scale(1)}}
.bsd-cookie-card{width:min(100%,980px);display:grid;grid-template-columns:48px minmax(0,1fr) auto;align-items:center;gap:18px;padding:22px 24px;background:#fff;border:1px solid #dce9e1;border-radius:22px;box-shadow:0 18px 60px rgba(8,45,29,.2);pointer-events:auto}
.bsd-cookie-icon{width:46px;height:46px;border-radius:15px;display:grid;place-items:center;background:#ecfdf3;font-size:23px}
.bsd-cookie-eyebrow{margin:0 0 5px;color:#16834e;font-size:10px;font-weight:800;letter-spacing:.16em}
.bsd-cookie-copy h2,.bsd-cookie-modal-panel h2{margin:0 0 6px;color:#153b2a;font-size:19px;font-weight:800;letter-spacing:-.025em}
.bsd-cookie-copy p:not(.bsd-cookie-eyebrow){margin:0;color:#64756b;font-size:12px;line-height:1.65;max-width:560px}
.bsd-cookie-policy-link{display:inline-block;margin-top:7px;color:#16834e;font-size:12px;font-weight:700;text-decoration:underline;text-underline-offset:3px}
.bsd-cookie-actions{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px}
.bsd-cookie-button{border:0;border-radius:11px;padding:11px 14px;font:700 12px/1.2 inherit;cursor:pointer;transition:transform .18s ease,background .18s ease}
.bsd-cookie-button:hover{transform:translateY(-1px)}
.bsd-cookie-button-primary{background:#137a49;color:#fff;box-shadow:0 5px 14px rgba(19,122,73,.18)}
.bsd-cookie-button-primary:hover{background:#0e633a}
.bsd-cookie-button-outline{background:#f0f8f3;color:#17633e;border:1px solid #d5e9dc}
.bsd-cookie-button-quiet{background:transparent;color:#53675b}
.bsd-cookie-modal{position:fixed;z-index:9999;inset:0;display:grid;place-items:center;padding:20px;font-family:inherit;opacity:0;visibility:hidden;transition:opacity .28s ease,visibility .28s ease}
.bsd-cookie-modal.is-visible{opacity:1;visibility:visible}
.bsd-cookie-modal.is-leaving{opacity:0;visibility:visible}
.bsd-cookie-modal-backdrop{position:absolute;inset:0;background:rgba(8,27,18,.56);backdrop-filter:blur(4px);opacity:0;transition:opacity .3s ease}
.bsd-cookie-modal.is-visible .bsd-cookie-modal-backdrop{opacity:1}
.bsd-cookie-modal-panel{position:relative;width:min(100%,540px);max-height:min(90vh,760px);overflow:auto;padding:28px;background:#fff;border:1px solid #e0ebe4;border-radius:24px;box-shadow:0 24px 80px rgba(0,0,0,.24);opacity:0;transform:translateY(22px) scale(.96);transition:opacity .34s ease,transform .48s cubic-bezier(.2,.85,.2,1)}
.bsd-cookie-modal.is-visible .bsd-cookie-modal-panel{opacity:1;transform:translateY(0) scale(1)}
.bsd-cookie-modal.is-leaving .bsd-cookie-modal-panel{opacity:0;transform:translateY(12px) scale(.98)}
.bsd-cookie-close{position:absolute;top:15px;right:17px;width:34px;height:34px;border:0;border-radius:10px;background:#f1f5f2;color:#496154;font-size:24px;line-height:1;cursor:pointer}
.bsd-cookie-modal-intro{margin:0 0 18px;color:#64756b;font-size:13px;line-height:1.7}
.bsd-cookie-option{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:15px 0;border-top:1px solid #edf2ee;cursor:default}
.bsd-cookie-option strong{display:block;color:#183d2b;font-size:13px}
.bsd-cookie-option p{margin:4px 0 0;color:#718077;font-size:12px;line-height:1.55}
.bsd-cookie-always{flex:none;padding:7px 10px;border-radius:999px;background:#eaf7ef;color:#177345;font-size:11px;font-weight:800}
.bsd-cookie-toggle{width:42px;height:23px;flex:none;accent-color:#16834e;cursor:pointer}
.bsd-cookie-note{margin:14px 0 18px;padding:11px 13px;border-radius:12px;background:#f6faf7;color:#65756b;font-size:11px;line-height:1.6}
.bsd-cookie-modal-actions{display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap}
@media(max-width:760px){.bsd-cookie-banner{left:12px;right:12px;bottom:12px}.bsd-cookie-card{grid-template-columns:38px minmax(0,1fr);gap:12px;padding:17px;border-radius:18px}.bsd-cookie-icon{width:38px;height:38px;font-size:19px}.bsd-cookie-copy h2{font-size:16px}.bsd-cookie-copy p:not(.bsd-cookie-eyebrow){font-size:11px}.bsd-cookie-actions{grid-column:1/-1;display:grid;grid-template-columns:1fr 1fr}.bsd-cookie-actions [data-cookie-accept]{grid-column:1/-1}.bsd-cookie-button{padding:12px 10px}.bsd-cookie-modal-panel{padding:23px 19px;border-radius:20px}}
@media(prefers-reduced-motion:reduce){.bsd-cookie-banner,.bsd-cookie-card,.bsd-cookie-modal,.bsd-cookie-modal-backdrop,.bsd-cookie-modal-panel,.bsd-cookie-button{transition:none!important;animation:none!important;filter:none!important}.bsd-cookie-banner{transform:none}.bsd-cookie-modal-panel{transform:none}}
</style>

<script>
(function () {
    'use strict';
    const CONSENT_COOKIE = 'bsd_cookie_consent';
    const CONSENT_VERSION = '1';
    const banner = document.getElementById('bsd-cookie-banner');
    const modal = document.getElementById('bsd-cookie-modal');
    if (!banner || !modal || banner.dataset.initialized === 'true') return;
    banner.dataset.initialized = 'true';

    const analytics = document.getElementById('bsd-cookie-analytics');
    const preferences = document.getElementById('bsd-cookie-preferences');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const readCookie = () => document.cookie.split('; ').find(row => row.startsWith(CONSENT_COOKIE + '='));
    let bannerTimer = null;
    let modalTimer = null;

    const showBanner = () => {
        banner.hidden = false;
        banner.classList.remove('is-leaving', 'is-visible');
        requestAnimationFrame(() => requestAnimationFrame(() => banner.classList.add('is-visible')));
    };
    const hideBanner = () => new Promise(resolve => {
        if (banner.hidden) return resolve();
        banner.classList.remove('is-visible');
        banner.classList.add('is-leaving');
        window.clearTimeout(bannerTimer);
        bannerTimer = window.setTimeout(() => {
            banner.hidden = true;
            banner.classList.remove('is-leaving');
            resolve();
        }, reducedMotion ? 0 : 540);
    });
    const openModal = () => {
        window.clearTimeout(modalTimer);
        modal.hidden = false;
        modal.classList.remove('is-leaving', 'is-visible');
        requestAnimationFrame(() => requestAnimationFrame(() => modal.classList.add('is-visible')));
    };
    const closeModal = () => new Promise(resolve => {
        if (modal.hidden) return resolve();
        modal.classList.remove('is-visible');
        modal.classList.add('is-leaving');
        window.clearTimeout(modalTimer);
        modalTimer = window.setTimeout(() => {
            modal.hidden = true;
            modal.classList.remove('is-leaving');
            resolve();
        }, reducedMotion ? 0 : 360);
    });
    const writeConsent = async (choice) => {
        const payload = { version: CONSENT_VERSION, necessary: true, preferences: !!choice.preferences, analytics: !!choice.analytics, decidedAt: new Date().toISOString() };
        const secure = window.location.protocol === 'https:' ? '; Secure' : '';
        document.cookie = CONSENT_COOKIE + '=' + encodeURIComponent(JSON.stringify(payload)) + '; Max-Age=' + (180 * 24 * 60 * 60) + '; Path=/; SameSite=Lax' + secure;
        await Promise.all([hideBanner(), closeModal()]);
    };

    const existing = readCookie();
    let needsConsent = !existing;
    if (existing) {
        try {
            const value = JSON.parse(decodeURIComponent(existing.split('=').slice(1).join('=')));
            needsConsent = value.version !== CONSENT_VERSION;
        } catch (_) { needsConsent = true; }
    }
    if (needsConsent) showBanner();

    document.querySelectorAll('[data-cookie-accept]').forEach(button => button.addEventListener('click', () => writeConsent({ preferences: true, analytics: true })));
    document.querySelectorAll('[data-cookie-reject]').forEach(button => button.addEventListener('click', () => writeConsent({ preferences: false, analytics: false })));
    document.querySelectorAll('[data-cookie-settings]').forEach(button => button.addEventListener('click', () => {
        const current = readCookie();
        if (current) {
            try { const value = JSON.parse(decodeURIComponent(current.split('=').slice(1).join('='))); preferences.checked = !!value.preferences; analytics.checked = !!value.analytics; }
            catch (_) { preferences.checked = false; analytics.checked = false; }
        } else { preferences.checked = false; analytics.checked = false; }
        openModal();
    }));
    document.querySelectorAll('[data-cookie-save]').forEach(button => button.addEventListener('click', () => writeConsent({ preferences: preferences.checked, analytics: analytics.checked })));
    document.querySelectorAll('[data-cookie-close]').forEach(button => button.addEventListener('click', closeModal));
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.hidden) closeModal(); });
})();
</script>
