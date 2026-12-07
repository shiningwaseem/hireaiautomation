<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\AuditOrder;
use App\Models\Lead;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Paid workflow audit via Stripe Checkout (plain HTTPS API — no SDK needed).
 */
class AuditController extends Controller
{
    public function checkout(Request $request)
    {
        abort_unless(Settings::bool('audit_enabled'), 404);
        if ($request->filled('company_site')) {
            return redirect()->route('audit');
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:190',
            'company' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'workflow' => 'required|string|max:3000',
        ]);

        $price = (float) Settings::get('audit_price', 0);
        $cents = (int) round($price * 100);

        $lead = Lead::create([
            'name' => $data['name'], 'email' => $data['email'], 'company' => $data['company'] ?? null,
            'phone' => $data['phone'] ?? null, 'message' => $data['workflow'],
            'service_interest' => Settings::get('audit_title'), 'source' => 'audit', 'status' => 'audit',
        ] + LeadController::attribution($request));

        $order = AuditOrder::create([
            'lead_id' => $lead->id, 'name' => $data['name'], 'email' => $data['email'],
            'company' => $data['company'] ?? null, 'workflow' => $data['workflow'],
            'amount_cents' => $cents, 'currency' => 'usd', 'status' => 'pending',
        ]);

        LeadController::notify($lead);

        $secret = Settings::get('stripe_secret_key');
        if (! $secret || $cents < 50) {
            $order->update(['status' => 'awaiting_invoice']);

            return redirect()->route('thanks')->with('lead_converted', 'audit')
                ->with('thanks_note', 'We received your audit request and will email you an invoice within one business day.');
        }

        $response = Http::withToken($secret)->asForm()->post('https://api.stripe.com/v1/checkout/sessions', [
            'mode' => 'payment',
            'customer_email' => $data['email'],
            'success_url' => route('audit.success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('audit').'?cancelled=1',
            'line_items[0][quantity]' => 1,
            'line_items[0][price_data][currency]' => 'usd',
            'line_items[0][price_data][unit_amount]' => $cents,
            'line_items[0][price_data][product_data][name]' => Settings::get('site_name').' – '.Settings::get('audit_title'),
            'line_items[0][price_data][product_data][description]' => Settings::get('audit_credit_note'),
            'metadata[audit_order_id]' => $order->id,
            'client_reference_id' => (string) $order->id,
        ]);

        if (! $response->successful() || ! $response->json('url')) {
            Log::error('Stripe checkout failed', ['body' => $response->body()]);
            $order->update(['status' => 'awaiting_invoice', 'notes' => 'Stripe error: '.$response->json('error.message')]);

            return redirect()->route('thanks')->with('lead_converted', 'audit')
                ->with('thanks_note', 'Online payment is unavailable right now, so we will email you an invoice within one business day.');
        }

        $order->update(['stripe_session_id' => $response->json('id')]);

        return redirect()->away($response->json('url'));
    }

    public function success(Request $request)
    {
        $sessionId = (string) $request->query('session_id');
        $order = AuditOrder::where('stripe_session_id', $sessionId)->first();

        if ($order && $order->status === 'pending' && ($secret = Settings::get('stripe_secret_key'))) {
            $session = Http::withToken($secret)->get('https://api.stripe.com/v1/checkout/sessions/'.urlencode($sessionId));
            if ($session->successful() && $session->json('payment_status') === 'paid') {
                $this->markPaid($order);
            }
        }

        return redirect()->route('thanks')->with('lead_converted', 'audit_paid')
            ->with('thanks_note', 'Payment received. We will reply within one business day to schedule your audit kickoff.');
    }

    public function webhook(Request $request)
    {
        $secret = Settings::get('stripe_webhook_secret');
        $payload = $request->getContent();

        if (! $secret) {
            return response('Webhook secret not configured', 400);
        }
        if (! $this->validSignature($payload, (string) $request->header('Stripe-Signature'), $secret)) {
            return response('Invalid signature', 400);
        }

        $event = json_decode($payload, true);
        if (($event['type'] ?? '') === 'checkout.session.completed') {
            $obj = $event['data']['object'] ?? [];
            $order = AuditOrder::where('stripe_session_id', $obj['id'] ?? '')->first()
                ?? AuditOrder::find($obj['metadata']['audit_order_id'] ?? 0);
            if ($order && ($obj['payment_status'] ?? '') === 'paid' && $order->status === 'pending') {
                $this->markPaid($order);
            }
        }

        return response('ok');
    }

    protected function markPaid(AuditOrder $order): void
    {
        $order->update(['status' => 'paid', 'paid_at' => now()]);
        $order->lead?->update(['deal_value' => $order->amount]);
    }

    protected function validSignature(string $payload, string $header, string $secret): bool
    {
        $parts = [];
        foreach (explode(',', $header) as $kv) {
            [$k, $v] = array_pad(explode('=', trim($kv), 2), 2, '');
            $parts[$k][] = $v;
        }
        $t = $parts['t'][0] ?? null;
        if (! $t || abs(time() - (int) $t) > 600) {
            return false;
        }
        $expected = hash_hmac('sha256', $t.'.'.$payload, $secret);
        foreach ($parts['v1'] ?? [] as $sig) {
            if (hash_equals($expected, $sig)) {
                return true;
            }
        }

        return false;
    }
}
