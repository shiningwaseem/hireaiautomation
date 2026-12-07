@use('App\Support\Icons')
@php
    $hourly = max(1, (int) ($s['planner_hourly'] ?: 30));
    $cmp = collect($s->lines('compare_tasks'))->map(function ($l) {
        $p = array_pad(array_map('trim', explode('|', $l, 7)), 7, '');
        return ['task' => $p[0], 'icon' => $p[1] ?: 'sparkles', 'hm' => max(0.1, (float) $p[2]), 'as' => max(1, (float) $p[3]),
            'hr' => $p[4], 'ar' => $p[5], 'ac' => max(0, (float) $p[6])];
    })->filter(fn ($t) => $t['task'] && $t['hm'] > 0)->values();
    $cmpVol = min(5000, max(50, (int) ($s['compare_volume'] ?: 500)));
    $cmpCalc = function ($t) use ($cmpVol, $hourly) {
        $hH = $t['hm'] * $cmpVol / 60; $aH = $t['as'] * $cmpVol / 3600;
        $hC = $hH * $hourly; $aC = $t['ac'] * $cmpVol;
        return compact('hH', 'aH', 'hC', 'aC');
    };
    $c0 = $cmp->count() ? $cmpCalc($cmp[0]) : null;
    $fmtH = fn ($h) => $h < 1 ? round($h * 60).' min' : number_format(round($h)).' h';
    $fmtM = fn ($m) => '$'.number_format($m < 100 ? round($m) : round($m / 10) * 10);
    $ctaTarget = $ctaTarget ?? '#planner';
@endphp
{{-- ================= PERSON vs AI AGENT (interactive comparison) ================= --}}
@if($cmp->count())
    <section class="hx-cmp-sec" id="compare">
        <div class="mx-auto max-w-[1240px] px-5 py-24 lg:px-8 lg:py-28">
            <div class="max-w-2xl">
                <p class="kicker">{!! Icons::svg('scale', 'h-4 w-4') !!}{{ $s['compare_eyebrow'] }}</p>
                <h2 class="t-h2 mt-3">{{ $s['compare_title'] }}</h2>
                <p class="t-lead mt-4">{{ $s['compare_subtitle'] }}</p>
            </div>

            <div class="hx-cmp" data-cmp data-rate="{{ $hourly }}" data-tasks='@json($cmp)'>
                <div class="hx-cmp-controls">
                    <div class="hx-cmp-tabs" role="tablist" aria-label="Choose a task">
                        @foreach($cmp as $i => $t)
                            <button type="button" role="tab" class="hx-cmp-tab" data-cmp-tab="{{ $i }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}">{!! Icons::svg($t['icon'], 'h-4 w-4') !!}{{ $t['task'] }}</button>
                        @endforeach
                    </div>
                    <div class="hx-cmp-vol">
                        <label for="cmp-vol" class="hx-cmp-vol-lbl">Tasks per month <output data-cmp-vol-out>{{ number_format($cmpVol) }}</output></label>
                        <input id="cmp-vol" type="range" min="50" max="5000" step="50" value="{{ $cmpVol }}" class="hx-range" data-cmp-vol>
                    </div>
                </div>

                <div class="hx-cmp-grid">
                    <div class="hx-cmp-card hx-cmp-human">
                        <div class="hx-cmp-card-head"><span class="hx-cmp-av">{!! Icons::svg('user', 'h-5 w-5') !!}</span><div><p class="hx-cmp-who">Done by a person</p><p class="hx-cmp-sub">${{ $hourly }}/hour, office hours</p></div></div>
                        <dl class="hx-cmp-list">
                            <div><dt>Time per task</dt><dd data-c="h-per">{{ rtrim(rtrim(number_format($cmp[0]['hm'], 1), '0'), '.') }} min</dd></div>
                            <div><dt>First reply</dt><dd data-c="h-reply">{{ $cmp[0]['hr'] }}</dd></div>
                            <div><dt>Available</dt><dd>About 40 h a week</dd></div>
                            <div><dt>Team time a month</dt><dd data-c="h-hours">{{ $fmtH($c0['hH']) }}</dd></div>
                        </dl>
                        <div class="hx-cmp-total"><p>Cost a month</p><p class="hx-cmp-money" data-c="h-cost">{{ $fmtM($c0['hC']) }}</p></div>
                    </div>

                    <div class="hx-cmp-vs" aria-hidden="true">vs</div>

                    <div class="hx-cmp-card hx-cmp-agent">
                        <div class="hx-cmp-card-head"><span class="hx-cmp-av">{!! Icons::svg('bot', 'h-5 w-5') !!}</span><div><p class="hx-cmp-who">Done by an AI agent</p><p class="hx-cmp-sub">Your team checks the exceptions</p></div></div>
                        <dl class="hx-cmp-list">
                            <div><dt>Time per task</dt><dd data-c="a-per">{{ (int) $cmp[0]['as'] }} sec</dd></div>
                            <div><dt>First reply</dt><dd data-c="a-reply">{{ $cmp[0]['ar'] }}</dd></div>
                            <div><dt>Available</dt><dd>24/7, 365 days</dd></div>
                            <div><dt>Processing time a month</dt><dd data-c="a-hours">{{ $fmtH($c0['aH']) }}</dd></div>
                        </dl>
                        <div class="hx-cmp-total"><p>Running cost a month</p><p class="hx-cmp-money" data-c="a-cost">{{ $fmtM($c0['aC']) }}</p></div>
                    </div>
                </div>

                <div class="hx-cmp-bars">
                    <div class="hx-cmp-bar-group">
                        <p class="hx-cmp-bar-title">{!! Icons::svg('timer', 'h-4 w-4') !!}Time a month</p>
                        <div class="hx-cmp-bar"><span class="hx-cmp-bar-lbl">Person</span><span class="hx-cmp-track"><span class="hx-cmp-fill is-human" style="width:100%"></span></span><span class="hx-cmp-val" data-c="h-hours2">{{ $fmtH($c0['hH']) }}</span></div>
                        <div class="hx-cmp-bar"><span class="hx-cmp-bar-lbl">Agent</span><span class="hx-cmp-track"><span class="hx-cmp-fill is-agent" data-c-bar="time" style="width:{{ max(1.5, $c0['aH'] / max(0.01, $c0['hH']) * 100) }}%"></span></span><span class="hx-cmp-val" data-c="a-hours2">{{ $fmtH($c0['aH']) }}</span></div>
                    </div>
                    <div class="hx-cmp-bar-group">
                        <p class="hx-cmp-bar-title">{!! Icons::svg('dollar-sign', 'h-4 w-4') !!}Cost a month</p>
                        <div class="hx-cmp-bar"><span class="hx-cmp-bar-lbl">Person</span><span class="hx-cmp-track"><span class="hx-cmp-fill is-human" style="width:100%"></span></span><span class="hx-cmp-val" data-c="h-cost2">{{ $fmtM($c0['hC']) }}</span></div>
                        <div class="hx-cmp-bar"><span class="hx-cmp-bar-lbl">Agent</span><span class="hx-cmp-track"><span class="hx-cmp-fill is-agent" data-c-bar="cost" style="width:{{ max(1.5, $c0['aC'] / max(0.01, $c0['hC']) * 100) }}%"></span></span><span class="hx-cmp-val" data-c="a-cost2">{{ $fmtM($c0['aC']) }}</span></div>
                    </div>
                </div>

                <div class="hx-cmp-save" aria-live="polite">
                    <div class="hx-cmp-save-figs">
                        <div><p class="hx-cmp-save-num" data-c="save-cost">{{ $fmtM(max(0, $c0['hC'] - $c0['aC'])) }}</p><p class="hx-cmp-save-lbl">saved a month</p></div>
                        <div><p class="hx-cmp-save-num" data-c="save-hours">{{ $fmtH(max(0, $c0['hH'] - $c0['aH'])) }}</p><p class="hx-cmp-save-lbl">of team time back</p></div>
                        <div><p class="hx-cmp-save-num" data-c="faster">{{ number_format(round($cmp[0]['hm'] * 60 / $cmp[0]['as'])) }}x</p><p class="hx-cmp-save-lbl">faster per task</p></div>
                    </div>
                    <a href="{{ $ctaTarget }}" class="btn-primary" data-cmp-cta>{!! Icons::svg('sparkles', 'h-4 w-4') !!}Get my real numbers</a>
                </div>
            </div>

            <div class="hx-cmp-pc">
                <div class="hx-cmp-pc-col is-win">
                    <p class="hx-cmp-pc-title">{!! Icons::svg('circle-check', 'h-5 w-5') !!}Where the agent wins</p>
                    <ul>@foreach($s->lines('compare_wins') as $w)@if(trim($w))<li>{!! Icons::svg('check', 'h-4 w-4 shrink-0') !!}<span>{{ $w }}</span></li>@endif @endforeach</ul>
                </div>
                <div class="hx-cmp-pc-col is-limit">
                    <p class="hx-cmp-pc-title">{!! Icons::svg('user-check', 'h-5 w-5') !!}Where you still want a person</p>
                    <ul>@foreach($s->lines('compare_limits') as $w)@if(trim($w))<li>{!! Icons::svg('info', 'h-4 w-4 shrink-0') !!}<span>{{ $w }}</span></li>@endif @endforeach</ul>
                </div>
            </div>
            <p class="hx-cmp-note">{{ $s['compare_note'] }}</p>
        </div>
    </section>
@endif

