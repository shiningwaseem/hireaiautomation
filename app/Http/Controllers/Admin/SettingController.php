<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Media;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function edit(?string $group = null)
    {
        $schema = Settings::schema();
        $group = $group ?: array_key_first($schema);
        abort_unless(isset($schema[$group]), 404);

        return view('admin.settings.index', [
            'schema' => $schema,
            'group' => $group,
            'values' => Settings::all(),
        ]);
    }

    public function update(Request $request, string $group)
    {
        $schema = Settings::schema();
        abort_unless(isset($schema[$group]), 404);

        $rules = [];
        foreach ($schema[$group]['fields'] as $key => $f) {
            $rules[$key] = match ($f['type']) {
                'image' => 'nullable|image|max:4096',
                'number' => 'nullable|numeric|min:0',
                'color' => ['nullable', 'regex:/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'],
                'multicheck' => 'nullable|array',
                default => 'nullable|string|max:20000',
            };
        }
        $request->validate($rules);

        $save = [];
        foreach ($schema[$group]['fields'] as $key => $f) {
            switch ($f['type']) {
                case 'bool':
                    $save[$key] = $request->boolean($key) ? '1' : '0';
                    break;
                case 'image':
                    if ($request->hasFile($key)) {
                        $save[$key] = Media::store($request->file($key), 'brand');
                    } elseif ($request->boolean($key.'_remove')) {
                        $save[$key] = '';
                    }
                    break;
                case 'multicheck':
                    $save[$key] = implode(',', array_intersect(array_keys($f['options'] ?? []), (array) $request->input($key, [])));
                    break;
                case 'password':
                case 'secret':
                    // Keep the existing secret unless a new one is typed.
                    if ($request->filled($key)) {
                        $save[$key] = ! empty($f['encrypt'])
                            ? Crypt::encryptString(trim($request->input($key)))
                            : trim($request->input($key));
                    } elseif ($request->boolean($key.'_clear')) {
                        $save[$key] = '';
                    }
                    break;
                default:
                    $save[$key] = (string) $request->input($key, '');
            }
        }
        Settings::put($save);

        if (str_starts_with((string) $request->input('_back'), '/admin/')) {
            return redirect($request->input('_back'))->with('ok', $schema[$group]['label'].' saved.');
        }

        return redirect()->route('admin.settings.edit', $group)->with('ok', $schema[$group]['label'].' saved.');
    }

    /** Admin → Settings → Email (SMTP) → "Send test email". */
    public function testMail(Request $request)
    {
        $data = $request->validate(['to' => 'required|email']);

        if (! Settings::bool('mail_enabled')) {
            return back()->with('err', 'Turn on "Send emails through this SMTP mailbox" and save before sending a test.');
        }

        try {
            Mail::raw(
                "This is a test from ".Settings::get('site_name').".\n\nIf you can read this, new-lead alerts and form emails will reach you.\n\nSent ".now()->toDayDateTimeString().' (UTC)',
                fn ($m) => $m->to($data['to'])->subject('Test email from '.Settings::get('site_name'))
            );
        } catch (\Throwable $e) {
            return back()->with('err', 'The test email was not sent: '.Str::limit($e->getMessage(), 300));
        }

        return back()->with('ok', 'Test email sent to '.$data['to'].'. Check the inbox and the spam folder.');
    }

    public function testAlerts()
    {
        if (! \App\Support\Alerts::configured()) {
            return back()->with('err', 'Fill in Telegram (bot token and chat ID) or WhatsApp (number and API key) and save first.');
        }
        $result = \App\Support\Alerts::send('Test alert from '.Settings::get('site_name').".\nNew leads will arrive here the moment they come in.");
        $failed = array_filter($result, fn ($r) => $r !== 'sent');
        $summary = collect($result)->map(fn ($r, $ch) => $ch.': '.$r)->implode(' · ');

        return back()->with($failed ? 'err' : 'ok', $summary);
    }
}
