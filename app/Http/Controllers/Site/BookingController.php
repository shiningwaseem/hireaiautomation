<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Support\Booking;
use App\Support\Settings;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function slots()
    {
        return response()->json(['slots' => Booking::slots(), 'duration' => Booking::duration()]);
    }

    public function store(Request $request)
    {
        if ($request->filled('company_site')) {
            return response()->json(['ok' => true, 'redirect' => route('thanks')]);
        }

        $data = $request->validate([
            'slot' => ['required', 'string', 'regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:00Z$/'],
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:190',
            'company' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:50',
            'service_interest' => 'nullable|string|max:150',
            'message' => 'nullable|string|max:3000',
            'timezone' => 'nullable|string|max:80',
        ]);

        // One booking at a time, so two visitors cannot take the same slot.
        $lock = Cache::lock('booking-slot', 10);
        try {
            $lock->block(5);
            if (! Booking::isFree($data['slot'])) {
                return response()->json(['ok' => false, 'taken' => true, 'message' => 'Sorry, that time was just taken. Please pick another.', 'slots' => Booking::slots()], 409);
            }
            $start = Carbon::parse($data['slot'])->utc();
            $local = $start->copy()->setTimezone(Booking::tz());
            $lead = Lead::create(array_merge(LeadController::attribution($request), [
                'name' => $data['name'],
                'email' => strtolower($data['email']),
                'company' => $data['company'] ?? null,
                'phone' => $data['phone'] ?? null,
                'service_interest' => $data['service_interest'] ?? null,
                'message' => $data['message'] ?? null,
                'timezone' => $data['timezone'] ?? null,
                'source' => 'book',
                'status' => 'call_booked',
                'booked_at' => $start,
                'preferred_date' => $local->toDateString(),
                'preferred_time' => $local->format('g:i A').' ('.Booking::tz().')',
            ]));
        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            return response()->json(['ok' => false, 'message' => 'Busy, please try again in a moment.'], 503);
        } finally {
            optional($lock)->release();
        }

        $mailed = $this->sendInvites($lead);
        LeadController::notify($lead, 'Call booked', ! $mailed);

        $vtz = $lead->timezone && in_array($lead->timezone, \DateTimeZone::listIdentifiers(), true) ? $lead->timezone : Booking::tz();
        $when = $lead->booked_at->copy()->setTimezone($vtz)->format('l, F j \a\t g:i A');
        $request->session()->flash('lead_converted', 'book');
        $request->session()->flash('thanks_note', 'Your call is booked for '.$when.' ('.str_replace('_', ' ', $vtz).').'
            .($mailed ? ' A calendar invite is on its way to '.$lead->email.'.' : ' We will confirm by email shortly.'));

        return response()->json(['ok' => true, 'redirect' => route('thanks', ['booked' => 1])]);
    }

    /** Confirmation with a calendar invite to the visitor, and a copy to the owner. */
    protected function sendInvites(Lead $lead): bool
    {
        if (! Settings::bool('mail_enabled')) {
            return false;
        }
        $ics = Booking::ics($lead);
        $owner = Settings::get('notify_email');
        $site = Settings::get('site_name');
        try {
            $visitorTz = $lead->timezone && in_array($lead->timezone, \DateTimeZone::listIdentifiers(), true) ? $lead->timezone : 'UTC';
            Mail::html(view('emails.booking', ['lead' => $lead, 'forOwner' => false, 'tz' => $visitorTz])->render(), function ($m) use ($lead, $ics, $owner, $site) {
                $m->to($lead->email, $lead->name)->subject('Your call with '.$site.' is booked')
                    ->attachData($ics, 'call.ics', ['mime' => 'text/calendar; charset=utf-8; method=PUBLISH']);
                if ($owner) {
                    $m->replyTo($owner);
                }
            });
            if ($owner) {
                Mail::html(view('emails.booking', ['lead' => $lead, 'forOwner' => true, 'tz' => Booking::tz()])->render(), function ($m) use ($lead, $ics, $owner) {
                    $m->to($owner)->subject('Call booked: '.$lead->name.' · '.$lead->booked_at->copy()->setTimezone(Booking::tz())->format('D j M, g:i A'))
                        ->replyTo($lead->email, $lead->name)
                        ->attachData($ics, 'call.ics', ['mime' => 'text/calendar; charset=utf-8; method=PUBLISH']);
                });
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Booking email failed: '.$e->getMessage());

            return false;
        }
    }
}
