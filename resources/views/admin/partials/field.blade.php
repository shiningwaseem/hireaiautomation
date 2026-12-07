{{-- One admin form field. Expects: $name, $f (field config), $value; optional $full --}}
@php
    $id = 'f_'.$name;
    $type = $f['type'];
    $options = match ($f['options'] ?? null) {
        'icons' => \App\Support\Icons::options(),
        'services' => \App\Models\Service::orderBy('sort_order')->pluck('title', 'slug')->all(),
        default => $f['options'] ?? [],
    };
    $wide = !empty($full) || in_array($type, ['markdown', 'textarea', 'lines', 'multicheck', 'checklist', 'secret', 'seo_description']);
@endphp
<div class="{{ $wide ? 'sm:col-span-2' : '' }}">
    @if($type === 'bool')
        <label class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-line bg-white px-4 py-3 transition has-[:checked]:border-brand/40 has-[:checked]:bg-brand/[0.03]">
            <span class="text-sm font-medium">{{ $f['label'] }}</span>
            <input type="hidden" name="{{ $name }}" value="0">
            <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $value)) class="peer sr-only">
            <span class="relative h-6 w-11 shrink-0 rounded-full bg-line transition after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:bg-brand peer-checked:after:translate-x-5 peer-focus-visible:ring-4 peer-focus-visible:ring-brand/20"></span>
        </label>
    @elseif($type === 'multicheck')
        <p class="label">{{ $f['label'] }}</p>
        @php $sel = array_filter(explode(',', (string) old($name, $value))); @endphp
        <div class="grid gap-2 sm:grid-cols-2">
            @foreach($options as $ok => $ol)
                @php $isBots = $name === 'ai_blocked_bots'; @endphp
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-line px-3 py-2.5 text-sm transition {{ $isBots ? 'has-[:checked]:border-rose-300 has-[:checked]:bg-rose-50' : 'has-[:checked]:border-brand/40 has-[:checked]:bg-brand/[0.03]' }}">
                    <input type="checkbox" name="{{ $name }}[]" value="{{ $ok }}" @checked(in_array((string) $ok, array_map('strval', $sel), true)) class="h-4 w-4 rounded border-line {{ $isBots ? 'text-rose-500 focus:ring-rose-300' : 'text-brand' }}">
                    {!! \App\Support\Icons::svg($isBots ? 'bot' : 'calendar', 'h-4 w-4 text-muted') !!}<span>{{ $ol }}</span>
                </label>
            @endforeach
        </div>
    @elseif($type === 'checklist')
        <p class="label">{{ $f['label'] }}</p>
        @php $sel = (array) old($name, is_array($value) ? $value : []); @endphp
        <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($options as $ok => $ol)
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-line px-3 py-2.5 text-sm transition has-[:checked]:border-brand/40 has-[:checked]:bg-brand/[0.04]">
                    <input type="checkbox" name="{{ $name }}[]" value="{{ $ok }}" @checked(in_array($ok, $sel, true)) class="h-4 w-4 rounded border-line text-brand focus:ring-brand/30">
                    <span>{{ $ol }}</span>
                </label>
            @endforeach
        </div>
        @if(!empty($f['help']))<p class="mt-1.5 text-xs text-muted">{{ $f['help'] }}</p>@endif
    @else
        <div class="mb-1.5 flex items-center justify-between gap-3">
            <label class="text-sm font-medium" for="{{ $id }}">{{ $f['label'] }}@if(str_contains($f['rules'] ?? '', 'required')) <span class="text-rose-500">*</span>@endif</label>
            @if(in_array($type, ['seo_title', 'seo_description']))
                <span class="flex items-center gap-2 text-xs text-muted" data-meter="{{ $name }}"><span>0</span><b class="block h-1.5 w-16 overflow-hidden rounded-full bg-mist"><i class="block h-full rounded-full transition-all"></i></b></span>
            @endif
        </div>

        @switch($type)
            @case('textarea')
            @case('seo_description')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $type === 'seo_description' ? 3 : 4 }}" class="input">{{ old($name, $value) }}</textarea>
                @break
            @case('markdown')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="14" class="input font-mono text-sm" data-markdown>{{ old($name, $value) }}</textarea>
                <p class="mt-1 text-xs text-muted">Markdown: ## Heading, **bold**, - list, [link](https://…)</p>
                @break
            @case('lines')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="5" class="input">{{ old($name, is_array($value) ? implode("\n", $value) : $value) }}</textarea>
                @break
            @case('number')
                <input id="{{ $id }}" type="number" step="any" name="{{ $name }}" value="{{ old($name, $value) }}" class="input">
                @break
            @case('select')
                <select id="{{ $id }}" name="{{ $name }}" class="input">
                    @foreach($options as $ok => $ol)<option value="{{ $ok }}" @selected((string) old($name, $value) === (string) $ok)>{{ $ol }}</option>@endforeach
                </select>
                @if(($f['options'] ?? null) === 'icons')<p class="mt-2 flex flex-wrap gap-1.5">@foreach(array_slice(array_keys($options), 1) as $ic)<button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg bg-mist text-muted transition hover:bg-brand/10 hover:text-brand {{ (string) old($name, $value) === $ic ? 'bg-brand/10 text-brand ring-1 ring-brand' : '' }}" title="{{ $options[$ic] }}" aria-label="Use {{ $options[$ic] }} icon" onclick="var s=document.getElementById('{{ $id }}');s.value='{{ $ic }}';this.parentNode.querySelectorAll('button').forEach(function(b){b.classList.remove('ring-1','ring-brand','bg-brand/10','text-brand')});this.classList.add('ring-1','ring-brand','bg-brand/10','text-brand')">{!! \App\Support\Icons::svg($ic, 'h-4 w-4') !!}</button>@endforeach</p>@endif
                @break
            @case('datetime')
                <input id="{{ $id }}" type="datetime-local" name="{{ $name }}" value="{{ old($name, $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d\TH:i') : '') }}" class="input">
                @break
            @case('color')
                <div class="flex items-center gap-3"><input id="{{ $id }}" type="color" name="{{ $name }}" value="{{ old($name, $value) }}" class="h-11 w-16 cursor-pointer rounded-xl border border-line bg-white p-1"><code class="text-sm text-muted">{{ $value }}</code></div>
                @break
            @case('image')
                <div class="flex items-center gap-4 rounded-2xl border border-dashed border-line p-3">
                    @if($value)
                        <img src="{{ \App\Support\Media::url($value) }}" alt="" class="h-16 w-16 rounded-xl border border-line bg-mist object-contain">
                    @else
                        <span class="flex h-16 w-16 items-center justify-center rounded-xl bg-mist text-muted">{!! \App\Support\Icons::svg('image', 'h-6 w-6') !!}</span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <input id="{{ $id }}" type="file" name="{{ $name }}" accept="image/*" class="block w-full text-sm text-muted file:mr-3 file:rounded-full file:border-0 file:bg-brand/10 file:px-3.5 file:py-1.5 file:text-sm file:font-semibold file:text-brand hover:file:bg-brand/15">
                        @if($value)<label class="mt-2 flex items-center gap-2 text-xs text-muted"><input type="checkbox" name="{{ $name }}_remove" value="1" class="rounded border-line"> Remove current image</label>@endif
                    </div>
                </div>
                @break
            @case('password')
                <input id="{{ $id }}" type="password" name="{{ $name }}" value="" autocomplete="new-password" placeholder="{{ $value ? '•••••••• saved. Type to replace' : '' }}" class="input">
                @if($value)<label class="mt-2 flex items-center gap-2 text-xs text-muted"><input type="checkbox" name="{{ $name }}_clear" value="1" class="rounded border-line"> Clear saved value</label>@endif
                @break
            @case('secret')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="4" autocomplete="off" spellcheck="false" placeholder="{{ $value ? 'Saved. Paste a new key to replace it.' : 'Paste the full JSON file contents' }}" class="input font-mono text-xs"></textarea>
                @if($value)<label class="mt-2 flex items-center gap-2 text-xs text-muted"><input type="checkbox" name="{{ $name }}_clear" value="1" class="rounded border-line"> Remove saved key</label>@endif
                @break
            @default
                <input id="{{ $id }}" type="text" name="{{ $name }}" value="{{ old($name, $value) }}" class="input">
        @endswitch
    @endif
    @if(!empty($f['help']))<p class="mt-1.5 text-xs leading-5 text-muted">{{ $f['help'] }}</p>@endif
</div>
