{{-- Cookie consent banner. Shown to visitors in Europe/UK until they choose; anyone can reopen it from "Cookie settings" in the footer. --}}
<div class="hx-cc" data-cc role="dialog" aria-live="polite" aria-label="Cookie choices" hidden>
    <p class="hx-cc-text">
        We use cookies to see how people use this site and to measure our ads. Is that OK?
        You can change this any time from <strong>Cookie settings</strong> at the bottom of the page.
        <a href="{{ url('/privacy-policy') }}">Privacy Policy</a>
    </p>
    <div class="hx-cc-actions">
        <button type="button" class="hx-cc-btn" data-cc-choice="denied">Reject</button>
        <button type="button" class="hx-cc-btn hx-cc-btn--yes" data-cc-choice="granted">Allow cookies</button>
    </div>
</div>
<script>
(function () {
    var box = document.querySelector('[data-cc]');
    if (!box) return;
    function show() { box.hidden = false; }
    function choose(v) {
        try { localStorage.setItem('hx_consent', v); } catch (e) {}
        window.hxConsent = v;
        if (window.gtag) gtag('consent', 'update', {ad_storage: v, analytics_storage: v, ad_user_data: v, ad_personalization: v});
        if (v === 'granted' && window.hxLoadPixels) hxLoadPixels();
        box.hidden = true;
    }
    box.querySelectorAll('[data-cc-choice]').forEach(function (b) {
        b.addEventListener('click', function () { choose(b.getAttribute('data-cc-choice')); });
    });
    document.querySelectorAll('[data-cookie-settings]').forEach(function (b) {
        b.addEventListener('click', show);
    });
    if (window.hxEU && !window.hxConsent) show();
})();
</script>
