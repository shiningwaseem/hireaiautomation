<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    protected function filtered(Request $request)
    {
        return Lead::query()
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('source'), fn ($q, $v) => $q->where('source', $v))
            ->when($request->query('attention'), fn ($q) => $q->needsAttention())
            ->when($request->query('utm'), fn ($q, $v) => $q->where('utm_campaign', $v))
            ->when($request->query('from'), fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->query('to'), fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when(trim((string) $request->query('q')), function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%$term%")->orWhere('email', 'like', "%$term%")
                    ->orWhere('company', 'like', "%$term%")->orWhere('message', 'like', "%$term%"));
            })
            ->latest();
    }

    public function index(Request $request)
    {
        $leads = $this->filtered($request)->with('campaign')->paginate(25)->withQueryString();
        $counts = Lead::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.leads.index', compact('leads', 'counts'));
    }

    public function show(Lead $lead)
    {
        return view('admin.leads.show', ['lead' => $lead->load('campaign', 'auditOrders', 'chat')]);
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($request->validate([
            'status' => 'required|in:'.implode(',', array_keys(Lead::STATUSES)),
            'deal_value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:10000',
            'follow_up_at' => 'nullable|date',
        ]));

        return back()->with('ok', 'Lead updated.');
    }

    /** Kanban board: one column per status. Won and lost show the latest 25. */
    public function board(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $columns = collect(Lead::STATUSES)->map(function ($label, $status) use ($q) {
            $query = Lead::where('status', $status)
                ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%")->orWhere('company', 'like', "%$q%")));
            $closed = in_array($status, ['won', 'lost'], true);
            $total = (clone $query)->count();
            $leads = $query->orderByRaw('follow_up_at is null')->orderBy('follow_up_at')->latest()->limit($closed ? 25 : 200)->get();

            return ['label' => $label, 'leads' => $leads, 'total' => $total, 'value' => (float) (clone $query)->sum('deal_value')];
        });
        $attention = Lead::needsAttention()->count();

        return view('admin.leads.board', compact('columns', 'attention'));
    }

    /** Drag-and-drop on the board. */
    public function move(Request $request, Lead $lead)
    {
        $data = $request->validate(['status' => 'required|in:'.implode(',', array_keys(Lead::STATUSES))]);
        $lead->update($data);

        return response()->json(['ok' => true, 'status' => $lead->status]);
    }

    /** Quick follow-up date from the board or the lead page. */
    public function followUp(Request $request, Lead $lead)
    {
        $data = $request->validate(['days' => 'nullable|integer|min:0|max:365', 'date' => 'nullable|date']);
        $lead->follow_up_at = isset($data['days']) ? today()->addDays((int) $data['days']) : ($data['date'] ?? null);
        $lead->save();

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'follow_up_at' => optional($lead->follow_up_at)->format('M j')])
            : back()->with('ok', $lead->follow_up_at ? 'Follow-up set for '.$lead->follow_up_at->format('D, M j').'.' : 'Follow-up cleared.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('ok', 'Lead deleted.');
    }

    public function export(Request $request)
    {
        $cols = ['id', 'created_at', 'name', 'email', 'phone', 'company', 'website', 'country', 'service_interest', 'budget', 'source', 'status', 'deal_value', 'follow_up_at', 'booked_at', 'preferred_date', 'preferred_time', 'timezone', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'landing_page', 'referrer', 'message', 'notes'];
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query, $cols) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $cols);
            $query->chunk(500, function ($rows) use ($out, $cols) {
                foreach ($rows as $r) {
                    fputcsv($out, array_map(fn ($c) => (string) $r->{$c}, $cols));
                }
            });
            fclose($out);
        }, 'leads-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }
}
