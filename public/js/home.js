/* Home page: automation planner + agent demo. */
(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = (n) => n.toLocaleString('en-US');

  /* ---------- Planner ---------- */
  const planner = $('[data-planner]');
  if (planner) {
    const hourly = parseFloat(planner.dataset.hourly) || 30;
    const share = (parseFloat(planner.dataset.share) || 60) / 100;
    const range = $('[data-p-hours]', planner);
    const out = $('[data-p-hours-out]', planner);
    const time = $('[data-p-time]', planner);
    const money = $('[data-p-money]', planner);
    const form = $('[data-planner-form]', planner);
    const taskSel = $('[data-p-task]', planner);
    const other = $('[data-p-other]', planner);
    const tasks = () => {
      if (!taskSel || !taskSel.value) return [];
      if (taskSel.value === '__other') {
        const t = (other.value || '').trim();
        return t ? ['Other: ' + t] : [];
      }
      return [taskSel.value];
    };

    const update = () => {
      const h = parseInt(range.value, 10) || 0;
      const monthly = Math.round(h * 4.33 * share);
      out.textContent = h + ' h';
      time.textContent = fmt(monthly) + ' h';
      money.textContent = '$' + fmt(Math.round(monthly * hourly / 10) * 10);
    };
    range.addEventListener('input', update);
    taskSel?.addEventListener('change', () => {
      taskSel.classList.remove('is-error');
      const isOther = taskSel.value === '__other';
      other.style.display = isOther ? '' : 'none';
      other.required = isOther;
      if (isOther) other.focus();
    });
    update();

    form.addEventListener('submit', (e) => {
      const picked = tasks();
      if (!picked.length) {
        e.preventDefault();
        const needOther = taskSel.value === '__other';
        (needOther ? other : taskSel).classList.add('is-error');
        (needOther ? other : taskSel).focus();
        taskSel.closest('.hx-select-wrap').animate?.([{ transform: 'translateX(0)' }, { transform: 'translateX(-6px)' }, { transform: 'translateX(6px)' }, { transform: 'translateX(0)' }], { duration: 260 });
        return;
      }
      $('[data-p-interest]', form).value = picked.join(', ').slice(0, 150);
      $('[data-p-message]', form).value =
        'Automation planner\n' +
        'Wants help with: ' + picked.join(', ') + '\n' +
        'Team hours per week on this: ' + range.value + '\n' +
        'Estimate shown: ' + time.textContent + ' back a month, ' + money.textContent + ' of team time a month';
      const btn = $('button', form);
      btn.disabled = true;
      btn.style.opacity = '.75';
      if (window.gtag) gtag('event', 'planner_submit', { tasks: picked.length, hours: range.value });
    });
  }

  /* ---------- Person vs AI agent comparison ---------- */
  const cmp = $('[data-cmp]');
  if (cmp) {
    let data = [];
    try { data = JSON.parse(cmp.dataset.tasks || '[]'); } catch (e) { data = []; }
    const rate = parseFloat(cmp.dataset.rate) || 30;
    const vol = $('[data-cmp-vol]', cmp);
    const volOut = $('[data-cmp-vol-out]', cmp);
    const tabs = $$('[data-cmp-tab]', cmp);
    const set = (k, v) => $$('[data-c="' + k + '"]', cmp).forEach((el) => { el.textContent = v; });
    const hrs = (h) => (h < 1 ? Math.round(h * 60) + ' min' : fmt(Math.round(h)) + ' h');
    const usd = (m) => '$' + fmt(m < 100 ? Math.round(m) : Math.round(m / 10) * 10);
    const num = (n) => String(Math.round(n * 10) / 10);
    let cur = 0;

    const render = () => {
      const t = data[cur];
      if (!t) return;
      const v = parseInt(vol.value, 10) || 0;
      const hH = t.hm * v / 60, aH = t.as * v / 3600;
      const hC = hH * rate, aC = t.ac * v;
      volOut.textContent = fmt(v);
      set('h-per', num(t.hm) + ' min');
      set('a-per', Math.round(t.as) + ' sec');
      set('h-reply', t.hr);
      set('a-reply', t.ar);
      set('h-hours', hrs(hH)); set('h-hours2', hrs(hH));
      set('a-hours', hrs(aH)); set('a-hours2', hrs(aH));
      set('h-cost', usd(hC)); set('h-cost2', usd(hC));
      set('a-cost', usd(aC)); set('a-cost2', usd(aC));
      set('save-cost', usd(Math.max(0, hC - aC)));
      set('save-hours', hrs(Math.max(0, hH - aH)));
      set('faster', fmt(Math.round(t.hm * 60 / t.as)) + 'x');
      $('[data-c-bar="time"]', cmp).style.width = Math.max(1.5, aH / Math.max(0.01, hH) * 100) + '%';
      $('[data-c-bar="cost"]', cmp).style.width = Math.max(1.5, aC / Math.max(0.01, hC) * 100) + '%';
    };

    tabs.forEach((b) => b.addEventListener('click', () => {
      cur = parseInt(b.dataset.cmpTab, 10) || 0;
      tabs.forEach((x) => x.setAttribute('aria-selected', x === b ? 'true' : 'false'));
      render();
    }));
    vol.addEventListener('input', render);

    // "Get my real numbers" pre-selects the same task in the hero planner when it exists there.
    const cta = $('[data-cmp-cta]', cmp);
    cta?.addEventListener('click', () => {
      const sel = $('[data-p-task]');
      const t = data[cur];
      if (!sel || !t) return;
      const word = t.task.toLowerCase().split(' ')[0].replace(/ing$/, '');
      const match = [...sel.options].find((o) => o.value && o.value !== '__other' && o.value.toLowerCase().includes(word));
      if (match) { sel.value = match.value; sel.dispatchEvent(new Event('change')); }
      if (window.gtag) gtag('event', 'compare_cta', { task: t.task, volume: vol.value });
    });
    render();
  }

  /* ---------- Agent demo: messages appear one by one, then the events tick ---------- */
  const chat = $('[data-demo-chat]');
  if (chat) {
    const msgs = $$('[data-msg]', chat);
    const typing = $('[data-typing]', chat);
    const events = $$('[data-event]');
    const wait = (ms) => new Promise((r) => setTimeout(r, ms));
    let running = false;

    const showAll = () => { msgs.forEach((m) => m.classList.add('is-in')); events.forEach((e) => e.classList.add('is-done')); };

    const play = async () => {
      if (running) return;
      running = true;
      for (;;) {
        msgs.forEach((m) => m.classList.remove('is-in'));
        events.forEach((e) => e.classList.remove('is-done'));
        for (const m of msgs) {
          const bot = m.classList.contains('hx-msg-bot');
          if (bot) {
            typing.classList.add('is-on');
            m.before(typing);
            await wait(900 + Math.min(1400, m.textContent.length * 12));
            typing.classList.remove('is-on');
          } else {
            await wait(700);
          }
          m.classList.add('is-in');
          await wait(bot ? 900 : 500);
        }
        for (const e of events) { e.classList.add('is-done'); await wait(650); }
        await wait(5000);
      }
    };

    if (reduce || !('IntersectionObserver' in window)) {
      showAll();
    } else {
      const io = new IntersectionObserver((entries) => {
        if (entries.some((en) => en.isIntersecting)) { io.disconnect(); play(); }
      }, { threshold: 0.35 });
      io.observe(chat);
    }
  }
})();
