@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Pipeline')

@section('content')
@php
    $colColors = ['new' => '#0ea5e9', 'contacted' => '#6366f1', 'call_booked' => '#8b5cf6', 'audit' => '#f59e0b', 'proposal' => '#f97316', 'won' => '#10b981', 'lost' => '#94a3b8'];
@endphp

<div class="mb-5 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.leads.index', ['attention' => 1]) }}" class="hx-attn-pill {{ $attention ? 'is-hot' : '' }}">{!! Icons::svg('bell', 'h-4 w-4') !!}{{ $attention }} need a reply or follow-up</a>
        <span class="text-sm text-muted">Drag a card to change its stage. On a phone, use the stage menu on the card.</span>
    </div>
    <form class="flex gap-2" method="GET">
        <input name="q" value="{{ request('q') }}" placeholder="Search name, email, company" class="input input-sm w-64" aria-label="Search the pipeline">
        <button class="btn-secondary btn-sm" style="white-space:nowrap">{!! Icons::svg('search', 'h-4 w-4') !!}Search</button>
        <a href="{{ route('admin.leads.index') }}" class="btn-secondary btn-sm" style="white-space:nowrap">{!! Icons::svg('list', 'h-4 w-4') !!}List view</a>
    </form>
</div>

<div class="hx-board" data-board data-move-url="{{ url('admin/leads/__ID__/move') }}" data-follow-url="{{ url('admin/leads/__ID__/follow-up') }}">
    @foreach($columns as $status => $col)
        <section class="hx-col" data-col="{{ $status }}" style="--col: {{ $colColors[$status] ?? '#94a3b8' }}" aria-label="{{ $col['label'] }}">
            <header class="hx-col-head">
                <span class="hx-col-dot"></span>
                <h3>{{ $col['label'] }}</h3>
                <span class="hx-col-count" data-count>{{ $col['total'] }}</span>
            </header>
            @if($col['value'] > 0)<p class="hx-col-value">{{ $s->money($col['value']) }}</p>@endif
            <div class="hx-col-body" data-drop>
                @foreach($col['leads'] as $lead)
                    @php $why = $lead->attentionReason(); @endphp
                    <article class="hx-card {{ $why ? 'is-due' : '' }}" draggable="true" data-lead="{{ $lead->id }}">
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ route('admin.leads.show', $lead) }}" class="hx-card-name">{{ $lead->name }}</a>
                            @if($lead->deal_value)<span class="hx-card-value">{{ $s->money($lead->deal_value) }}</span>@endif
                        </div>
                        @if($lead->company)<p class="hx-card-co">{{ $lead->company }}</p>@endif
                        @if($lead->service_interest)<p class="hx-card-int">{{ \Illuminate\Support\Str::limit($lead->service_interest, 70) }}</p>@endif
                        @if($lead->booked_at)
                            <p class="hx-card-call">{!! Icons::svg('calendar-check', 'h-3.5 w-3.5') !!}{{ $lead->booked_at->copy()->setTimezone($s['booking_timezone'] ?: 'UTC')->format('D j M, g:i A') }}</p>
                        @endif
                        @if($why)<p class="hx-card-due">{!! Icons::svg('bell', 'h-3.5 w-3.5') !!}{{ $why }}</p>@endif
                        <div class="hx-card-meta">
                            <span>{{ \App\Models\Lead::SOURCES[$lead->source] ?? $lead->source }}</span>
                            <span>{{ $lead->created_at->diffForHumans(null, true) }}</span>
                        </div>
                        <div class="hx-card-actions">
                            <label class="sr-only" for="st-{{ $lead->id }}">Stage</label>
                            <select id="st-{{ $lead->id }}" data-stage>
                                @foreach(\App\Models\Lead::STATUSES as $k => $label)<option value="{{ $k }}" @selected($lead->status === $k)>{{ $label }}</option>@endforeach
                            </select>
                            <label class="sr-only" for="fu-{{ $lead->id }}">Follow up</label>
                            <select id="fu-{{ $lead->id }}" data-follow>
                                <option value="">{{ $lead->follow_up_at ? 'Follow up '.$lead->follow_up_at->format('M j') : 'Follow up…' }}</option>
                                <option value="1">Tomorrow</option>
                                <option value="3">In 3 days</option>
                                <option value="7">Next week</option>
                                <option value="clear">No follow-up</option>
                            </select>
                        </div>
                    </article>
                @endforeach
                <p class="hx-col-empty">Drop a lead here</p>
            </div>
            @if(in_array($status, ['won', 'lost']) && $col['total'] > $col['leads']->count())
                <a href="{{ route('admin.leads.index', ['status' => $status]) }}" class="hx-col-more">See all {{ $col['total'] }}</a>
            @endif
        </section>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
(() => {
  const board = document.querySelector('[data-board]');
  if (!board) return;
  const csrf = document.querySelector('meta[name="csrf-token"]').content;
  const post = (url, data) => fetch(url, { method: 'POST', headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }, body: JSON.stringify(data) })
    .then((r) => { if (!r.ok) throw new Error('Save failed'); return r.json(); });
  const counts = () => board.querySelectorAll('[data-col]').forEach((c) => { c.querySelector('[data-count]').textContent = c.querySelectorAll('[data-lead]').length; });
  const flash = (card, ok) => { card.classList.add(ok ? 'is-saved' : 'is-error'); setTimeout(() => card.classList.remove('is-saved', 'is-error'), 900); };

  const moveTo = (card, status) => {
    const from = card.closest('[data-col]').dataset.col;
    if (from === status) return;
    const target = board.querySelector('[data-col="' + status + '"] [data-drop]');
    target.prepend(card);
    card.querySelector('[data-stage]').value = status;
    counts();
    post(board.dataset.moveUrl.replace('__ID__', card.dataset.lead), { status })
      .then(() => flash(card, true))
      .catch(() => { board.querySelector('[data-col="' + from + '"] [data-drop]').prepend(card); card.querySelector('[data-stage]').value = from; counts(); flash(card, false); alert('Could not save. Please refresh and try again.'); });
  };

  let dragged = null;
  board.addEventListener('dragstart', (e) => {
    const card = e.target.closest('[data-lead]');
    if (!card) return;
    dragged = card;
    card.classList.add('is-dragging');
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', card.dataset.lead);
  });
  board.addEventListener('dragend', () => { if (dragged) dragged.classList.remove('is-dragging'); dragged = null; board.querySelectorAll('.is-over').forEach((c) => c.classList.remove('is-over')); });
  board.querySelectorAll('[data-col]').forEach((col) => {
    col.addEventListener('dragover', (e) => { if (!dragged) return; e.preventDefault(); col.classList.add('is-over'); });
    col.addEventListener('dragleave', (e) => { if (!col.contains(e.relatedTarget)) col.classList.remove('is-over'); });
    col.addEventListener('drop', (e) => { e.preventDefault(); col.classList.remove('is-over'); if (dragged) moveTo(dragged, col.dataset.col); });
  });

  board.addEventListener('change', (e) => {
    const card = e.target.closest('[data-lead]');
    if (!card) return;
    if (e.target.matches('[data-stage]')) moveTo(card, e.target.value);
    if (e.target.matches('[data-follow]')) {
      const v = e.target.value;
      if (!v) return;
      post(board.dataset.followUrl.replace('__ID__', card.dataset.lead), v === 'clear' ? { date: null } : { days: parseInt(v, 10) })
        .then((d) => {
          e.target.options[0].textContent = d.follow_up_at ? 'Follow up ' + d.follow_up_at : 'Follow up…';
          e.target.value = '';
          flash(card, true);
        })
        .catch(() => { e.target.value = ''; flash(card, false); });
    }
  });
})();
</script>
@endpush
