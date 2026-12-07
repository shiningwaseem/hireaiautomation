<?php

namespace App\Support;

use App\Models\Lead;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;

/**
 * Built-in call booking: free slots from the owner's weekly hours, minus calls already booked.
 * All slots are stored and sent as UTC; the browser shows them in the visitor's own time zone.
 */
class Booking
{
    public static function tz(): string
    {
        $tz = trim((string) Settings::get('booking_timezone', 'UTC'));

        return in_array($tz, \DateTimeZone::listIdentifiers(), true) ? $tz : 'UTC';
    }

    public static function duration(): int
    {
        return min(180, max(10, (int) Settings::get('booking_duration', 30)));
    }

    public static function mode(): string
    {
        $mode = Settings::get('booking_mode', 'calendar');
        if ($mode === 'calendly' && ! Settings::get('calendly_url')) {
            return 'calendar';
        }

        return in_array($mode, ['calendar', 'calendly', 'form'], true) ? $mode : 'calendar';
    }

    protected static function time(string $key, string $fallback): array
    {
        $v = trim((string) Settings::get($key, $fallback));
        if (! preg_match('/^(\d{1,2})(?::(\d{2}))?$/', $v, $m)) {
            preg_match('/^(\d{1,2})(?::(\d{2}))?$/', $fallback, $m);
        }

        return [min(24, (int) $m[1]), min(59, (int) ($m[2] ?? 0))];
    }

    /** @return list<string> ISO-8601 UTC start times that are still free. */
    public static function slots(): array
    {
        $tz = static::tz();
        $len = static::duration();
        $days = array_filter(explode(',', (string) Settings::get('booking_days', '1,2,3,4,5')), fn ($d) => $d !== '');
        [$sh, $sm] = static::time('booking_start', '15:00');
        [$eh, $em] = static::time('booking_end', '23:00');
        $ahead = min(60, max(1, (int) Settings::get('booking_days_ahead', 14)));
        $earliest = CarbonImmutable::now('UTC')->addHours(max(0, (int) Settings::get('booking_notice_hours', 12)));

        $taken = Lead::whereNotNull('booked_at')
            ->where('booked_at', '>=', now()->subDay())
            ->where('status', '!=', 'lost')
            ->pluck('booked_at')
            ->map(fn ($d) => $d->copy()->utc()->format('Y-m-d H:i'))
            ->flip();

        $out = [];
        $today = CarbonImmutable::now($tz)->startOfDay();
        for ($i = 0; $i <= $ahead; $i++) {
            $day = $today->addDays($i);
            if (! in_array((string) $day->dayOfWeek, $days, true)) {
                continue;
            }
            $start = $day->setTime($sh, $sm);
            $end = $eh >= 24 ? $day->addDay()->startOfDay() : $day->setTime($eh, $em);
            for ($t = $start; $t->addMinutes($len)->lte($end); $t = $t->addMinutes($len)) {
                $utc = $t->utc();
                if ($utc->lt($earliest) || isset($taken[$utc->format('Y-m-d H:i')])) {
                    continue;
                }
                $out[] = $utc->format('Y-m-d\TH:i:s\Z');
            }
        }

        return $out;
    }

    public static function isFree(string $iso): bool
    {
        return in_array($iso, static::slots(), true);
    }

    public static function meetingLink(): string
    {
        return trim((string) Settings::get('booking_meeting_link', ''));
    }

    /** Calendar invite (.ics) for a booked call. */
    public static function ics(Lead $lead): string
    {
        $site = (string) Settings::get('site_name', config('app.name'));
        $start = $lead->booked_at->copy()->utc();
        $end = $start->copy()->addMinutes(static::duration());
        $link = static::meetingLink();
        $esc = fn ($v) => str_replace(["\\", "\r\n", "\n", ',', ';'], ["\\\\", '\\n', '\\n', '\\,', '\\;'], (string) $v);
        $desc = 'Call with '.$site.' about: '.Str::limit((string) ($lead->service_interest ?: 'your project'), 200)
            ."\n".($link ? 'Join: '.$link : 'We will email the meeting link before the call.')
            ."\nNeed to change the time? Reply to the confirmation email.";
        $lines = [
            'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//'.$esc($site).'//Booking//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:call-'.$lead->id.'-'.$start->format('YmdHis').'@'.parse_url(url('/'), PHP_URL_HOST),
            'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:'.$start->format('Ymd\THis\Z'),
            'DTEND:'.$end->format('Ymd\THis\Z'),
            'SUMMARY:'.$esc($site.' x '.$lead->name),
            'DESCRIPTION:'.$esc($desc),
            'LOCATION:'.$esc($link ?: 'Online'),
            $link ? 'URL:'.$link : null,
            'STATUS:CONFIRMED',
            'BEGIN:VALARM', 'TRIGGER:-PT15M', 'ACTION:DISPLAY', 'DESCRIPTION:Call in 15 minutes', 'END:VALARM',
            'END:VEVENT', 'END:VCALENDAR',
        ];

        // RFC 5545: fold long lines at 75 octets.
        $fold = function (string $line): string {
            $out = '';
            while (strlen($line) > 73) {
                $cut = 73;
                while ($cut > 0 && (ord($line[$cut]) & 0xC0) === 0x80) {
                    $cut--; // never split a UTF-8 character
                }
                $out .= substr($line, 0, $cut)."\r\n ";
                $line = substr($line, $cut);
            }

            return $out.$line;
        };

        return implode("\r\n", array_map($fold, array_filter($lines)))."\r\n";
    }
}
