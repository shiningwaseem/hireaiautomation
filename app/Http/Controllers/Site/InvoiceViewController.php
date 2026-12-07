<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Invoice;

class InvoiceViewController extends Controller
{
    /** The client's private invoice page (link sent by email). Never indexed. */
    public function show(string $token)
    {
        $invoice = Invoice::where('token', $token)->where('status', '!=', 'draft')->firstOrFail();

        return response()->view('invoices.document', ['invoice' => $invoice, 'admin' => false])
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
