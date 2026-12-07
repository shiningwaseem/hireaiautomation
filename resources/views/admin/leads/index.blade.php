@extends('layouts.admin')
@use('App\Support\Icons')
@section('title', 'Leads')

@section('content')
<div class="mb-5 flex flex-wrap items-center gap-2">
    <a href="{{ route('admin.leads.board') }}" class="btn-secondary btn-sm mr-2">{!! Icons::svg('layout-dashboard', 'h-4 w-4') !!}Pipeline board</a>
    @php $attn = \App\Models\Lead::needsAttention()->count(); @endphp
    <a href="{{ route('admin.leads.index', ['attention' => 1]) }}" class="hx-attn-pill {{ $attn ? 'is-hot' : '' }} {{ request('attention') ? 'is-active' : '' }}">{!! Icons::svg('bell', 'h-4 w-4') !!}Needs reply or follow-up ({{ $attn }})</a>
    <a href="{{ route('admin.leads.index', request()->except('status', 'page', 'attention')) }}" class="filter-pill {{ !request('status') ? 'filter-pill-active' : '' }}">All ({{ $counts->sum() }})</a>
    @foreach(\App\Models\Lead::STATUSES as $k => $label)
        <a href="{{ route('admin.leads.index', array_merge(request()->except('page'), ['status' => $k])) }}" class="filter-pill {{ request('status') === $k ? 'filter-pill-active' : '' }}">{{ $label }} ({{ $counts[$k] ?? 0 }})</a>
    @endforeach
</div>

<form class="admin-card mb-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-6" method="GET">
    @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <input name="q" value="{{ request('q') }}" placeholder="Search name, email, company…" class="input lg:col-span-2">
    <select name="source" class="input">
        <option value="">All sources</option>
        @foreach(\App\Models\Lead::SOURCES as $k => $label)<option value="{{ $k }}" @selected(request('source') === $k)>{{ $label }}</option>@endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="input" aria-label="From">
    <input type="date" name="to" value="{{ request('to') }}" class="input" aria-label="To">
    <div class="flex gap-2">
        <button class="btn-primary flex-1">{!! Icons::svg('filter', 'h-4 w-4') !!}Filter</button>
        <a href="{{ route('admin.leads.export', request()->query()) }}" class="btn-secondary" title="Export CSV">{!! Icons::svg('download', 'h-4 w-4') !!}CSV</a>
    </div>
    @if(request('utm'))<input type="hidden" name="utm" value="{{ request('utm') }}"><p class="text-sm text-muted lg:col-span-6">Filtered by UTM campaign: <strong>{{ request('utm') }}</strong> · <a class="text-brand" href="{{ route('admin.leads.index') }}">clear</a></p>@endif
</form>

<div class="admin-card overflow-x-auto p-0">
    @include('admin.leads.table', ['leads' => $leads])
</div>
<div class="mt-5">{{ $leads->links() }}</div>
@endsection
