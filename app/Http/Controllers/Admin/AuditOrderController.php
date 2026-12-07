<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditOrder;
use Illuminate\Http\Request;

class AuditOrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = AuditOrder::with(['lead', 'invoices'])
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.audits.index', compact('orders'));
    }

    public function update(Request $request, AuditOrder $order)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', array_keys(AuditOrder::STATUSES)),
            'notes' => 'nullable|string|max:5000',
        ]);
        if ($data['status'] === 'paid' && ! $order->paid_at) {
            $data['paid_at'] = now();
        }
        $order->update($data);

        return back()->with('ok', 'Audit order updated.');
    }
}
