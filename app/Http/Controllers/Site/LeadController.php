<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\Subscriber;
use App\Support\Alerts;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot: bots fill the hidden "company_site" field.
        if ($request->filled('company_site')) {
            return $this->done($request);
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:150',
            'website' => 'nullable|string|max:190',
            'country' => 'nullable|string|max:100',
            'service_interest' => 'nullable|string|max:150',
            'budget' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:5000',
            'preferred_date' => 'nullable|date|after_or_equal:today',
            'preferred_time' => 'nullable|string|max:50',
            'timezone' => 'nullable|string|max:80',
            'source' => 'nullable|in:'.implode(',', array_keys(Lead::SOURCES)),
            'campaign_id' => 'nullable|integer|exists:campaigns,id',
        ]);

        $lead = Lead::create(array_merge($data, self::attribution($request), [
            'source' => $data['source'] ?? 'contact',
            'status' => ($data['source'] ?? null) === 'book' ? 'call_booked' : 'new',
        ]));

        if ($lead->campaign_id) {
            Campaign::whereKey($lead->campaign_id)->increment('leads_count');
        }

        self::notify($lead);

        return $this->done($request, $lead);
    }

    public function subscribe(Request $request)
    {
        if ($request->filled('company_site')) {
            return back();
        }
        $data = $request->validate(['email' => 'required|email|max:190']);
        Subscriber::firstOrCreate(['email' => strtolower($data['email'])], [
            'source' => $request->input('source', 'footer'),
            'utm_campaign' => $request->session()->get('utm.utm_campaign'),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('subscribed', true)->withFragment('newsletter');
    }

    /** UTM + landing data captured by the CaptureUtm middleware. */
    public static function attribution(Request $request): array
    {
        $utm = (array) $request->session()->get('utm', []);

        return [
            'utm_source' => $utm['utm_source'] ?? null,
            'utm_medium' => $utm['utm_medium'] ?? null,
            'utm_campaign' => $utm['utm_campaign'] ?? null,
            'utm_term' => $utm['utm_term'] ?? null,
            'utm_content' => $utm['utm_content'] ?? null,
            'landing_page' => $request->session()->get('landing_page'),
            'referrer' => $request->session()->get('referrer'),
            'ip' => $request->ip(),
        ];
    }

    public static function notify(Lead $lead, ?string $headline = null, bool $email = true): void
    {
        Alerts::lead($lead, $headline);

        $to = Settings::get('notify_email');
        if (! $to || ! $email) {
            return;
        }
        try {
            $lines = collect($lead->only(['name', 'email', 'phone', 'company', 'website', 'country', 'service_interest', 'budget', 'preferred_date', 'preferred_time', 'timezone', 'source', 'utm_source', 'utm_campaign', 'message']))
                ->filter()->map(fn ($v, $k) => ucfirst(str_replace('_', ' ', $k)).': '.(is_object($v) ? $v->format('Y-m-d') : $v))->implode("\n");
            Mail::raw($lines."\n\nOpen in admin: ".route('admin.leads.show', $lead), function ($m) use ($to, $lead) {
                $m->to($to)->subject('New lead: '.$lead->name.' ('.(Lead::SOURCES[$lead->source] ?? $lead->source).')')->replyTo($lead->email, $lead->name);
            });
        } catch (\Throwable $e) {
            Log::warning('Lead notification failed: '.$e->getMessage());
        }
    }

    protected function done(Request $request, ?Lead $lead = null)
    {
        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('thanks')->with('lead_converted', $lead?->source ?? 'contact');
    }
}
