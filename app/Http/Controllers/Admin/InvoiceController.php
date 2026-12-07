<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditOrder;
use App\Models\Invoice;
use App\Support\Settings;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::query()
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(25)->withQueryString();

        $totals = [
            'unpaid' => Invoice::where('status', 'sent')->sum('total_cents') / 100,
            'paid' => Invoice::where('status', 'paid')->sum('total_cents') / 100,
        ];

        return view('admin.invoices.index', compact('invoices', 'totals'));
    }

    public function create(Request $request)
    {
        $invoice = new Invoice([
            'issue_date' => now(),
            'due_date' => now()->addDays((int) (Settings::get('invoice_due_days') ?: 7)),
            'payment_link' => Settings::get('invoice_default_payment_link'),
            'currency' => 'usd',
            'items' => [['description' => '', 'qty' => 1, 'price' => '']],
        ]);

        if ($order = AuditOrder::find($request->query('order'))) {
            $invoice->fill([
                'audit_order_id' => $order->id,
                'lead_id' => $order->lead_id,
                'client_name' => $order->name,
                'client_email' => $order->email,
                'client_company' => $order->company,
                'items' => [[
                    'description' => (Settings::get('audit_title') ?: 'Workflow Audit').' ('.(Settings::get('audit_days') ?: 5).' business days)',
                    'qty' => 1,
                    'price' => $order->amount,
                ]],
            ]);
        }

        return view('admin.invoices.form', ['invoice' => $invoice]);
    }

    public function store(Request $request)
    {
        $invoice = Invoice::create($this->validated($request));

        return redirect()->route('admin.invoices.show', $invoice)->with('ok', 'Invoice '.$invoice->number.' created. Check it, then send it to the client.');
    }

    public function show(Invoice $invoice)
    {
        return view('invoices.document', ['invoice' => $invoice, 'admin' => true]);
    }

    public function edit(Invoice $invoice)
    {
        return view('admin.invoices.form', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $invoice->update($this->validated($request, $invoice));

        return redirect()->route('admin.invoices.show', $invoice)->with('ok', 'Invoice saved.');
    }

    /** Quick status change from the list or the invoice page. */
    public function status(Request $request, Invoice $invoice)
    {
        $status = $request->validate(['status' => 'required|in:'.implode(',', array_keys(Invoice::STATUSES))])['status'];
        $invoice->update([
            'status' => $status,
            'paid_at' => $status === 'paid' ? ($invoice->paid_at ?? now()) : null,
        ]);

        if ($status === 'paid' && $invoice->auditOrder && $invoice->auditOrder->status !== 'paid') {
            $invoice->auditOrder->update(['status' => 'paid', 'paid_at' => $invoice->auditOrder->paid_at ?? now()]);
        }

        return back()->with('ok', 'Invoice '.$invoice->number.' marked as '.strtolower(Invoice::STATUSES[$status]).'.');
    }

    public function send(Invoice $invoice)
    {
        if (! Settings::bool('mail_enabled') || ! Settings::get('smtp_host')) {
            return back()->with('err', 'Email is not set up yet. Turn it on in Settings → Email (SMTP), then send the invoice again. You can also copy the client link and send it yourself.');
        }
        if ($invoice->status === 'cancelled') {
            return back()->with('err', 'This invoice is cancelled. Change its status before sending it.');
        }

        try {
            Mail::html(view('emails.invoice', ['invoice' => $invoice])->render(), function ($m) use ($invoice) {
                $m->to($invoice->client_email, $invoice->client_name)
                    ->subject('Invoice '.$invoice->number.' from '.Settings::get('site_name'));
                if ($reply = Settings::get('notify_email')) {
                    $m->replyTo($reply, Settings::get('site_name'));
                }
            });
        } catch (\Throwable $e) {
            Log::warning('Invoice email failed: '.$e->getMessage());

            return back()->with('err', 'The invoice email was not sent: '.Str::limit($e->getMessage(), 250));
        }

        $invoice->update(['status' => $invoice->status === 'paid' ? 'paid' : 'sent', 'sent_at' => now()]);
        if ($invoice->auditOrder && $invoice->auditOrder->status === 'awaiting_invoice') {
            $invoice->auditOrder->update(['status' => 'pending']);
        }

        return back()->with('ok', 'Invoice '.$invoice->number.' emailed to '.$invoice->client_email.'.');
    }

    public function destroy(Invoice $invoice)
    {
        $number = $invoice->number;
        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('ok', 'Invoice '.$number.' deleted.');
    }

    protected function validated(Request $request, ?Invoice $invoice = null): array
    {
        $data = $request->validate([
            'client_name' => 'required|string|max:150',
            'client_email' => 'required|email|max:190',
            'client_company' => 'nullable|string|max:150',
            'client_address' => 'nullable|string|max:1000',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
            'payment_link' => 'nullable|url|max:500',
            'notes' => 'nullable|string|max:3000',
            'audit_order_id' => 'nullable|integer|exists:audit_orders,id',
            'lead_id' => 'nullable|integer|exists:leads,id',
            'items' => 'required|array|min:1',
            'items.*.description' => 'nullable|string|max:300',
            'items.*.qty' => 'nullable|numeric|min:0|max:100000',
            'items.*.price' => 'nullable|numeric|min:0|max:10000000',
        ], [
            'payment_link.url' => 'The payment link must be a full web address starting with https://',
        ]);

        [$items, $total] = Invoice::normaliseItems($data['items']);
        if (! $items) {
            throw new HttpResponseException(back()->withErrors(['items' => 'Add at least one line with a description.'])->withInput());
        }

        unset($data['items']);

        return $data + ['items' => $items, 'total_cents' => $total];
    }
}
