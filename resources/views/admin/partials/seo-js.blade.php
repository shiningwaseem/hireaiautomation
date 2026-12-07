<script>
(function () {
    const form = document.querySelector('[data-seo-form]');
    if (!form) return;
    const q = (n) => form.querySelector('[name="' + n + '"]');
    const titleIn = q('meta_title') || q('title');
    const descIn = q('meta_description') || q('description');
    const fallbackTitle = form.dataset.fallbackTitle || '';
    const fallbackDesc = form.dataset.fallbackDesc || '';
    const tpl = @json($s['seo_title_template'] ?? '{title} | {site}'), site = @json($s['site_name']);
    const pageTitle = () => (q('title') && q('title') !== titleIn ? q('title').value : '') || (q('headline') ? q('headline').value : '') || (q('question') ? q('question').value : '');
    const plainDesc = () => (q('summary') || q('excerpt') || q('subheadline') || q('subtitle') || {}).value || fallbackDesc;

    function meter(input) {
        const box = form.querySelector('[data-meter="' + input.name + '"]');
        if (!box) return;
        const [min, max] = input.name.includes('desc') || input.name === 'description' ? [70, 160] : [30, 60];
        const len = input.value.trim().length;
        const pct = Math.min(100, len / (max * 1.15) * 100);
        const ok = len >= min && len <= max, empty = len === 0;
        box.querySelector('span').textContent = len + ' / ' + max;
        const bar = box.querySelector('i');
        bar.style.width = pct + '%';
        bar.style.background = empty ? '#cbd5e1' : ok ? 'rgb(var(--mint))' : '#f59e0b';
    }
    function preview() {
        const t = (titleIn && titleIn.value.trim()) || (pageTitle() ? tpl.replace('{title}', pageTitle()).replace('{site}', site) : fallbackTitle);
        const d = (descIn && descIn.value.trim()) || plainDesc();
        const st = form.querySelector('[data-serp-title]'), sd = form.querySelector('[data-serp-desc]');
        if (st) st.textContent = t || 'Page title';
        if (sd) sd.textContent = (d || 'Add a meta description so Google shows your own summary here.').slice(0, 170);
        const su = form.querySelector('[data-serp-url]'), slug = q('slug');
        if (su && slug && slug.value) su.textContent = su.textContent.replace(/[^/]*$/, slug.value);
    }
    form.querySelectorAll('[data-meter]').forEach((m) => { const i = q(m.dataset.meter); if (i) { i.addEventListener('input', () => { meter(i); preview(); }); meter(i); } });
    form.addEventListener('input', preview);
    preview();

    const btn = form.querySelector('[data-ai-generate]');
    if (btn) btn.addEventListener('click', async () => {
        const content = Array.from(form.querySelectorAll('textarea, input[type=text]')).filter((el) => !/meta_|focus_|og_|slug|keywords|canonical/.test(el.name || '')).map((el) => el.value).join('\n').slice(0, 15000);
        const title = pageTitle() || fallbackTitle || (titleIn && titleIn.value) || site;
        const label = btn.innerHTML;
        btn.disabled = true; btn.innerHTML = '<span class="h-4 w-4 animate-spin rounded-full border-2 border-brand border-t-transparent"></span>Writing…';
        try {
            const res = await fetch(btn.dataset.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }, body: JSON.stringify({ title, content, kind: form.dataset.kind || 'page' }) });
            const j = await res.json();
            if (!j.ok) throw new Error(j.message || 'Could not generate.');
            if (titleIn) titleIn.value = j.title;
            if (descIn) descIn.value = j.description;
            const kw = q('focus_keyword'); if (kw && j.keyword) kw.value = j.keyword;
            [titleIn, descIn].forEach((i) => i && meter(i)); preview();
            btn.innerHTML = '✓ Done — review and save';
            setTimeout(() => { btn.innerHTML = label; btn.disabled = false; }, 2500);
        } catch (e) { alert(e.message); btn.innerHTML = label; btn.disabled = false; }
    });
})();
</script>
