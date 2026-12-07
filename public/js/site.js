(function () {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  // Mobile nav
  $$('[data-toggle="mobile-nav"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const nav = $('#mobile-nav');
      const open = nav.classList.toggle('hidden') === false;
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });

  // Header: compact + solid once the page scrolls; close dropdowns on Escape
  const header = $('[data-header]');
  if (header) {
    const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && header.contains(document.activeElement)) document.activeElement.blur();
    });
  }

  // Fill visitor timezone into lead forms
  try {
    const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
    $$('[data-tz]').forEach((i) => (i.value = tz));
  } catch (e) {}

  // Prevent double submit
  $$('form:not([data-no-lock])').forEach((f) => f.addEventListener('submit', () => {
    const b = f.querySelector('button[type="submit"], button:not([type])');
    if (b) { setTimeout(() => { b.disabled = true; b.classList.add('opacity-70'); }, 0); }
  }));

  // Chat widget: AI agent when enabled in admin, otherwise a short lead form.
  const widget = $('#chat-widget');
  if (widget) {
    const panel = $('#chat-panel'), body = $('#chat-body'), form = $('#chat-form');
    const compose = $('#chat-compose'), input = $('#chat-input');
    const openBtn = $('[data-chat-open]', widget), closeBtn = $('[data-chat-close]', widget);
    const csrf = () => ($('meta[name="csrf-token"]') || {}).content || '';
    let ai = widget.dataset.ai === '1';
    const KEY = 'hx_chat_v1';
    let state = { token: '', msgs: [], lead: false };
    try { state = Object.assign(state, JSON.parse(sessionStorage.getItem(KEY) || '{}')); } catch (e) {}
    const save = () => { try { sessionStorage.setItem(KEY, JSON.stringify(state)); } catch (e) {} };

    // Text with clickable links, without using innerHTML on model output.
    const fill = (el, text) => {
      const parts = String(text).split(/(https?:\/\/[^\s)]+)/g);
      parts.forEach((p, i) => {
        if (i % 2) {
          const a = document.createElement('a');
          const clean = p.replace(/[.,;:!?]+$/, '');
          a.href = clean; a.textContent = clean.replace(/^https?:\/\/(www\.)?/, '');
          a.className = 'underline font-semibold';
          if (!clean.startsWith(location.origin)) { a.target = '_blank'; a.rel = 'noopener'; }
          el.appendChild(a);
          if (clean.length < p.length) el.appendChild(document.createTextNode(p.slice(clean.length)));
        } else if (p) {
          p.split('\n').forEach((line, j) => { if (j) el.appendChild(document.createElement('br')); el.appendChild(document.createTextNode(line)); });
        }
      });
    };
    const bubble = (text, who) => {
      const d = document.createElement('div');
      d.className = who === 'user' ? 'chat-user' : 'chat-bot';
      fill(d, text);
      body.appendChild(d);
      body.scrollTop = body.scrollHeight;
      return d;
    };
    const dropQuick = () => { const q = $('#chat-quick'); if (q) q.remove(); };
    const showForm = (interest) => {
      if (interest) form.querySelector('[name="service_interest"]').value = interest.slice(0, 150);
      form.classList.remove('hidden');
      body.scrollTop = body.scrollHeight;
    };
    const markLead = () => {
      if (state.lead) return;
      state.lead = true; save();
      if (window.gtag) gtag('event', 'generate_lead', { source: 'chat' });
      if (window.fbq) fbq('track', 'Lead');
    };

    // Restore the conversation when the visitor moves to another page.
    if (ai && state.msgs.length) {
      dropQuick();
      state.msgs.forEach((m) => bubble(m.t, m.r));
    }

    const toggle = (open) => {
      panel.classList.toggle('hidden', !open);
      if (open && ai && input) setTimeout(() => input.focus(), 50);
    };
    openBtn.addEventListener('click', () => toggle(panel.classList.contains('hidden')));
    closeBtn.addEventListener('click', () => toggle(false));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.classList.contains('hidden')) toggle(false); });

    let busy = false;
    const ask = async (text) => {
      text = text.trim();
      if (!text || busy) return;
      busy = true;
      dropQuick();
      bubble(text, 'user');
      state.msgs.push({ r: 'user', t: text }); save();
      const typing = document.createElement('div');
      typing.className = 'chat-bot hx-chat-typing';
      typing.innerHTML = '<span></span><span></span><span></span>';
      body.appendChild(typing);
      body.scrollTop = body.scrollHeight;
      try {
        const fd = new FormData();
        fd.append('message', text);
        fd.append('token', state.token || '');
        fd.append('page', location.pathname);
        const res = await fetch(widget.dataset.chatEndpoint, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() }, body: fd });
        const data = await res.json().catch(() => ({}));
        typing.remove();
        if (data.fallback) {
          ai = false;
          if (compose) compose.classList.add('hidden');
          bubble("Thanks! Leave your name and email and we'll reply within one business day.", 'bot');
          showForm(text);
          return;
        }
        if (!res.ok || !data.reply) throw new Error('bad');
        state.token = data.token || state.token;
        bubble(data.reply, 'bot');
        state.msgs.push({ r: 'bot', t: data.reply });
        if (state.msgs.length > 60) state.msgs = state.msgs.slice(-60);
        save();
        if (data.lead_saved) markLead();
        if (data.form) showForm(text);
      } catch (err) {
        typing.remove();
        bubble('Sorry, that did not go through. You can leave your details below instead.', 'bot');
        showForm(text);
      } finally {
        busy = false;
      }
    };

    $$('[data-quick]', widget).forEach((b) => b.addEventListener('click', () => {
      const choice = b.dataset.quick;
      if (ai) { ask(choice); return; }
      dropQuick();
      bubble(choice, 'user');
      form.querySelector('[name="service_interest"]').value = choice;
      setTimeout(() => {
        bubble("Great choice. Leave your name and email and we'll get back to you within one business day with ideas and a price range.", 'bot');
        showForm();
        form.querySelector('[name="name"]').focus();
      }, 400);
    }));

    if (compose) {
      compose.addEventListener('submit', (e) => { e.preventDefault(); const t = input.value; input.value = ''; input.style.height = ''; ask(t); });
      input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); compose.requestSubmit(); } });
      input.addEventListener('input', () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 120) + 'px'; });
    }
    const details = $('[data-chat-details]', widget);
    if (details) details.addEventListener('click', () => { showForm(state.msgs.length ? state.msgs.filter((m) => m.r === 'user').map((m) => m.t).join(' / ') : ''); form.querySelector('[name="name"]').focus(); });

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = form.querySelector('button');
      btn.disabled = true;
      try {
        const fd = new FormData(form);
        if (state.msgs.length) {
          const t = state.msgs.map((m) => (m.r === 'user' ? 'Visitor: ' : 'Agent: ') + m.t).join('\n');
          fd.set('message', ((fd.get('message') || '') + '\n\n— Chat so far —\n' + t).trim().slice(0, 4900));
        }
        const res = await fetch(form.dataset.endpoint, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf() }, body: fd });
        if (!res.ok) throw new Error('bad');
        form.classList.add('hidden');
        bubble('Thanks ' + (form.querySelector('[name="name"]').value.split(' ')[0] || '') + '! We got your message and will reply by email shortly. 🙌', 'bot');
        markLead();
      } catch (err) {
        btn.disabled = false;
        bubble('Hmm, that did not go through. Please check your email address or use the contact page.', 'bot');
      }
    });
  }

  // Hero: workflow pipeline (Intake → AI agent → Human review → Done)
  const pipe = $('[data-pipeline]');
  if (pipe) {
    const root = pipe.parentElement;
    const data = JSON.parse($('[data-tickets]', root).textContent || '[]');
    const stateIcons = JSON.parse($('[data-state-icons]', root).textContent || '{}');
    const tpl = $('[data-ticket-tpl]', root);
    const lanes = [0, 1, 2, 3].map((i) => $('[data-lane="' + i + '"]', pipe));
    const counter = $('[data-pipe-count]', pipe);
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const narrow = () => window.innerWidth < 640;
    let next = 0;
    const live = [];
    const render = (t) => {
      const st = $('[data-t-state]', t.el);
      st.className = '';
      st.innerHTML = '';
      if (t.stage === 1) { st.className = 'bar'; }
      if (t.stage === 2) { st.className = 'mt-2 inline-flex items-center gap-1 rounded-full bg-amber-400/15 px-2 py-0.5 text-[11px] font-medium text-amber-200'; st.innerHTML = (stateIcons.review || '') + 'Awaiting approval'; }
      if (t.stage === 3) { st.className = 'mt-2 inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-semibold'; st.style.background = 'rgb(var(--mint) / .16)'; st.style.color = 'rgb(var(--mint))'; st.innerHTML = (stateIcons.done || '') + 'Approved'; t.el.style.opacity = '.78'; }
    };
    const make = () => {
      const d = data[next++ % data.length];
      const el = tpl.content.firstElementChild.cloneNode(true);
      $('[data-t-icon]', el).innerHTML = d.svg;
      $('[data-t-kind]', el).textContent = d.kind;
      $('[data-t-ref]', el).textContent = d.ref;
      return { el, stage: 0 };
    };
    const place = (t, animate) => {
      const lane = narrow() && t.stage > 1 ? null : lanes[t.stage];
      if (!lane) { t.el.remove(); return; }
      const head = lane.firstElementChild;
      head.after(t.el);
      render(t);
      if (animate) { t.el.classList.add('ticket-enter'); requestAnimationFrame(() => requestAnimationFrame(() => t.el.classList.remove('ticket-enter'))); }
    };
    // initial board
    [[3], [3], [2], [1], [0], [0]].forEach(([stage]) => { const t = make(); t.stage = stage; live.push(t); place(t, false); });
    if (!reduce) {
      let count = parseInt(counter.textContent, 10) || 0;
      setInterval(() => {
        if (document.hidden) return;
        // advance the oldest ticket in each lane from right to left
        for (let stage = 3; stage >= 0; stage--) {
          const inLane = live.filter((t) => t.stage === stage);
          const max = stage === 3 ? 3 : 2;
          if (stage === 3 && inLane.length >= max) { const old = inLane[inLane.length - 1]; old.el.remove(); live.splice(live.indexOf(old), 1); count++; counter.textContent = count; }
          else if (stage < 3 && inLane.length && live.filter((t) => t.stage === stage + 1).length < (stage + 1 === 3 ? 3 : 2)) {
            const mv = inLane[inLane.length - 1]; mv.stage++; place(mv, true);
          }
        }
        if (live.filter((t) => t.stage === 0).length < 2) { const t = make(); live.push(t); place(t, true); }
      }, 1700);
    }
  }

  // Testimonials: one at a time
  const quotes = $('[data-quotes]');
  if (quotes) {
    const dots = $$('[data-quote-dot]', quotes);
    let cur = 0, timer;
    const show = (i) => {
      $$('[data-quote]', quotes).forEach((q) => q.classList.toggle('hidden', q.dataset.quote !== String(i)));
      dots.forEach((d) => { const on = d.dataset.quoteDot === String(i); d.classList.toggle('w-8', on); d.classList.toggle('bg-brand', on); d.classList.toggle('w-2.5', !on); d.classList.toggle('bg-line', !on); });
      cur = i;
    };
    dots.forEach((d) => d.addEventListener('click', () => { clearInterval(timer); show(parseInt(d.dataset.quoteDot, 10)); }));
    if (dots.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(() => show((cur + 1) % dots.length), 7000);
  }

  // ROI calculator
  const roi = $('[data-roi]');
  if (roi) {
    const fmt = (n) => '$' + Math.round(n).toLocaleString('en-US');
    const val = (k) => parseFloat($('[data-in="' + k + '"]', roi).value);
    const calc = () => {
      ['people', 'hours', 'rate', 'auto', 'cost'].forEach((k) => {
        const v = val(k);
        $('[data-out="' + k + '"]', roi).textContent = (k === 'rate' || k === 'cost') ? fmt(v) : v;
      });
      const yearlyHours = val('people') * val('hours') * 48;
      const current = yearlyHours * val('rate');
      const savedHours = yearlyHours * val('auto') / 100;
      const savings = savedHours * val('rate');
      const months = savings > 0 ? (val('cost') / (savings / 12)) : null;
      const roi3 = savings > 0 ? ((savings * 3 - val('cost')) / val('cost')) * 100 : null;
      $('[data-res="savings"]', roi).textContent = fmt(savings);
      $('[data-res="hours"]', roi).textContent = Math.round(savedHours).toLocaleString('en-US');
      $('[data-res="current"]', roi).textContent = fmt(current);
      $('[data-res="payback"]', roi).textContent = months ? (months < 1 ? '< 1 month' : months.toFixed(1) + ' months') : '–';
      $('[data-res="roi"]', roi).textContent = roi3 !== null ? Math.round(roi3) + '%' : '–';
      const summary = $('[data-roi-summary]', roi);
      if (summary) {
        summary.value = 'ROI calculator: ' + val('people') + ' people × ' + val('hours') + ' h/week at $' + val('rate') +
          '/h, ' + val('auto') + '% automatable, build budget ' + fmt(val('cost')) + ' → est. savings ' + fmt(savings) + '/yr.';
      }
    };
    $$('[data-in]', roi).forEach((i) => i.addEventListener('input', calc));
    calc();
  }
})();
