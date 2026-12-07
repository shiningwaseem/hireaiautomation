<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditOrder;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Subscriber;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $now = now();
        $since = $now->copy()->subDays(30);
        $prev = $now->copy()->subDays(60);

        $count = fn ($q, $from, $to) => (clone $q)->whereBetween('created_at', [$from, $to])->count();
        $delta = fn ($cur, $old) => $old ? (int) round(($cur - $old) / $old * 100) : ($cur ? 100 : 0);

        $leadsCur = $count(Lead::query(), $since, $now);
        $leadsOld = $count(Lead::query(), $prev, $since);
        $callsCur = $count(Lead::where('source', 'book'), $since, $now);
        $callsOld = $count(Lead::where('source', 'book'), $prev, $since);
        $subsCur = $count(Subscriber::query(), $since, $now);
        $subsOld = $count(Subscriber::query(), $prev, $since);
        $paid = ['paid', 'in_progress', 'delivered'];
        $revCur = AuditOrder::whereIn('status', $paid)->whereBetween('paid_at', [$since, $now])->sum('amount_cents') / 100
            + (float) Lead::where('status', 'won')->whereBetween('updated_at', [$since, $now])->sum('deal_value');
        $revOld = AuditOrder::whereIn('status', $paid)->whereBetween('paid_at', [$prev, $since])->sum('amount_cents') / 100
            + (float) Lead::where('status', 'won')->whereBetween('updated_at', [$prev, $since])->sum('deal_value');

        // Daily series (30 days)
        $rows = Lead::where('created_at', '>=', $since->copy()->startOfDay())->get(['created_at', 'source']);
        $days = collect(range(29, 0))->map(fn ($d) => Carbon::today()->subDays($d));
        $byDay = $rows->groupBy(fn ($l) => $l->created_at->format('Y-m-d'));
        $series = [
            'labels' => $days->map->format('M j')->values(),
            'leads' => $days->map(fn ($d) => ($byDay[$d->format('Y-m-d')] ?? collect())->count())->values(),
            'calls' => $days->map(fn ($d) => ($byDay[$d->format('Y-m-d')] ?? collect())->where('source', 'book')->count())->values(),
        ];

        // Revenue by month (6 months)
        $months = collect(range(5, 0))->map(fn ($m) => $now->copy()->startOfMonth()->subMonths($m));
        $revenue = [
            'labels' => $months->map->format('M')->values(),
            'audits' => $months->map(fn ($m) => AuditOrder::whereIn('status', $paid)->whereBetween('paid_at', [$m, $m->copy()->endOfMonth()])->sum('amount_cents') / 100)->values(),
            'deals' => $months->map(fn ($m) => (float) Lead::where('status', 'won')->whereBetween('updated_at', [$m, $m->copy()->endOfMonth()])->sum('deal_value'))->values(),
        ];

        $bySource = Lead::where('created_at', '>=', $since)->selectRaw('source, count(*) as c')->groupBy('source')->pluck('c', 'source');
        $byStatus = Lead::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');
        $byUtm = Lead::whereNotNull('utm_campaign')->where('created_at', '>=', $since)
            ->selectRaw('utm_source, utm_campaign, count(*) as c')->groupBy('utm_source', 'utm_campaign')->orderByDesc('c')->take(6)->get();
        $campaigns = Campaign::orderByDesc('leads_count')->take(6)->get();

        $kpis = [
            ['Leads', $leadsCur, $delta($leadsCur, $leadsOld), 'inbox', 'brand', route('admin.leads.index'), $series['leads']],
            ['Calls booked', $callsCur, $delta($callsCur, $callsOld), 'calendar-check', 'violet', route('admin.leads.index', ['source' => 'book']), $series['calls']],
            ['Revenue (audits + won)', '$'.number_format($revCur), $delta($revCur, $revOld), 'wallet', 'mint', route('admin.audits.index'), null],
            ['New subscribers', $subsCur, $delta($subsCur, $subsOld), 'mail', 'amber', route('admin.subscribers.index'), null],
        ];

        $pipeline = [
            'open' => (float) Lead::whereNotIn('status', ['won', 'lost'])->sum('deal_value'),
            'won' => (float) Lead::where('status', 'won')->sum('deal_value'),
            'new' => Lead::where('status', 'new')->count(),
            'winrate' => ($closed = Lead::whereIn('status', ['won', 'lost'])->count()) ? round(Lead::where('status', 'won')->count() / $closed * 100) : null,
        ];

        $recent = Lead::latest()->take(7)->get();

        return view('admin.dashboard', compact('kpis', 'series', 'revenue', 'bySource', 'byStatus', 'byUtm', 'campaigns', 'pipeline', 'recent'));
    }
}
