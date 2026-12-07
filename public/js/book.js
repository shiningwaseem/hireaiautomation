/* Built-in call booking: free slots come from the server in UTC and are shown in the visitor's time zone. */
(() => {
  const root = document.querySelector('[data-book]');
  if (!root) return;
  const $ = (s) => root.querySelector(s);
  const tz = (Intl.DateTimeFormat().resolvedOptions().timeZone) || 'UTC';
  const dur = parseInt(root.dataset.duration, 10) || 30;
  const daysEl = $('[data-book-days]'), timesEl = $('[data-book-times]'), emptyEl = $('[data-book-empty]');
  const pick = $('[data-step="pick"]'), form = $('[data-step="details"]'), err = $('[data-book-error]');
  const f = (n) => form.elements.namedItem(n);
  let slots = [];
  try { slots = JSON.parse($('[data-book-slots]').textContent || '[]'); } catch (e) {}
  let activeDay = null, chosen = null;

  $('[data-book-tz]').textContent = tz.replace(/_/g, ' ');
  const dayKey = new Intl.DateTimeFormat('en-CA', { timeZone: tz, year: 'numeric', month: '2-digit', day: '2-digit' });
  const fmtDow = new Intl.DateTimeFormat(undefined, { timeZone: tz, weekday: 'short' });
  const fmtDay = new Intl.DateTimeFormat(undefined, { timeZone: tz, day: 'numeric', month: 'short' });
  const fmtTime = new Intl.DateTimeFormat(undefined, { timeZone: tz, hour: 'numeric', minute: '2-digit' });
  const fmtLong = new Intl.DateTimeFormat(undefined, { timeZone: tz, weekday: 'long', month: 'long', day: 'numeric', hour: 'numeric', minute: '2-digit' });

  const group = () => {
    const g = new Map();
    slots.forEach((iso) => {
      const d = new Date(iso);
      const k = dayKey.format(d);
      if (!g.has(k)) g.set(k, []);
      g.get(k).push(d);
    });
    return g;
  };

  const renderTimes = (list) => {
    timesEl.innerHTML = '';
    list.forEach((d) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'hx-book-time';
      b.textContent = fmtTime.format(d);
      b.addEventListener('click', () => choose(d));
      timesEl.appendChild(b);
    });
  };

  const render = () => {
    const g = group();
    daysEl.innerHTML = '';
    emptyEl.hidden = g.size > 0;
    if (!g.size) { timesEl.innerHTML = ''; return; }
    if (!activeDay || !g.has(activeDay)) activeDay = g.keys().next().value;
    g.forEach((list, k) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'hx-book-day';
      b.setAttribute('role', 'tab');
      b.setAttribute('aria-selected', k === activeDay ? 'true' : 'false');
      b.innerHTML = '<span class="hx-dow"></span><span class="hx-dnum"></span><span class="hx-dcount"></span>';
      b.querySelector('.hx-dow').textContent = fmtDow.format(list[0]);
      b.querySelector('.hx-dnum').textContent = fmtDay.format(list[0]);
      b.querySelector('.hx-dcount').textContent = list.length + (list.length === 1 ? ' time' : ' times');
      b.addEventListener('click', () => { activeDay = k; render(); });
      daysEl.appendChild(b);
    });
    renderTimes(g.get(activeDay));
    const sel = daysEl.querySelector('[aria-selected="true"]');
    if (sel && sel.scrollIntoView) sel.scrollIntoView({ block: 'nearest', inline: 'nearest' });
  };

  const choose = (d) => {
    chosen = d;
    f('slot').value = d.toISOString().replace(/\.\d{3}Z$/, 'Z');
    f('timezone').value = tz;
    const end = new Date(d.getTime() + dur * 60000);
    $('[data-book-when]').textContent = fmtLong.format(d) + ' – ' + fmtTime.format(end) + ' (' + tz.replace(/_/g, ' ') + ')';
    pick.hidden = true;
    form.hidden = false;
    err.hidden = true;
    f('name').focus();
    if (window.gtag) gtag('event', 'booking_time_selected');
  };

  $('[data-book-back]').addEventListener('click', () => { form.hidden = true; pick.hidden = false; });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    err.hidden = true;
    if (!f('name').value.trim() || !f('email').checkValidity() || !f('email').value.trim()) {
      err.textContent = 'Please add your name and a valid email so we can send the invite.';
      err.hidden = false;
      (f('name').value.trim() ? f('email') : f('name')).focus();
      return;
    }
    const btn = form.querySelector('button[type="submit"]');
    btn.disabled = true; btn.style.opacity = '.7';
    try {
      const res = await fetch(root.dataset.endpoint, {
        method: 'POST',
        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') || {}).content || '' },
        body: new FormData(form),
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok && data.ok) {
        if (window.gtag) gtag('event', 'generate_lead', { source: 'book' });
        if (window.fbq) fbq('track', 'Schedule');
        location.href = data.redirect;
        return;
      }
      if (data.slots) { slots = data.slots; render(); form.hidden = true; pick.hidden = false; }
      const first = data.errors ? Object.values(data.errors)[0][0] : null;
      err.textContent = data.message && !first ? data.message : (first || 'Something went wrong. Please try again.');
      err.hidden = false;
      if (data.slots) { pick.prepend(err); }
    } catch (ex) {
      err.textContent = 'Network problem. Please try again.';
      err.hidden = false;
    }
    btn.disabled = false; btn.style.opacity = '';
  });

  render();
})();
