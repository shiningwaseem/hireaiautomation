@use('App\Support\Icons')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Set up admin · {{ $s['site_name'] }}</title>
    <link rel="preload" href="{{ asset('fonts/bricolage-grotesque.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/instrument-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v=3">
    <style>:root{ {{ $s->cssVars() }} }</style>
</head>
<body class="ink flex min-h-screen items-center justify-center p-4">
    <div class="lanes pointer-events-none fixed inset-0 -z-10"></div>
    <div class="glow-a pointer-events-none fixed inset-0 -z-10"></div>
    <div class="w-full max-w-sm">
        <div class="mb-8 flex justify-center">@include('partials.logo', ['dark' => true])</div>
        <form method="POST" action="{{ route('admin.setup.post') }}" class="panel space-y-4 p-8 text-body shadow-lift">
            @csrf
            <div>
                <h1 class="text-2xl font-semibold">Create your admin account</h1>
                <p class="mt-1 text-sm text-muted">This form works once. After you save, it is closed and you sign in normally.</p>
            </div>
            @if($errors->any())<p class="flex items-center gap-2 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{!! Icons::svg('triangle-alert', 'h-4 w-4 shrink-0') !!}{{ $errors->first() }}</p>@endif
            <div>
                <label class="label" for="name">Your name</label>
                <div class="relative"><span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">{!! Icons::svg('user', 'h-4 w-4') !!}</span><input id="name" name="name" value="{{ old('name') }}" required autofocus class="input pl-10" autocomplete="name"></div>
            </div>
            <div>
                <label class="label" for="email">Email</label>
                <div class="relative"><span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">{!! Icons::svg('mail', 'h-4 w-4') !!}</span><input id="email" type="email" name="email" value="{{ old('email') }}" required class="input pl-10" autocomplete="username"></div>
            </div>
            <div>
                <label class="label" for="password">Password <span class="font-normal text-muted">(10+ characters)</span></label>
                <div class="relative"><span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">{!! Icons::svg('lock', 'h-4 w-4') !!}</span><input id="password" type="password" name="password" required minlength="10" class="input pl-10" autocomplete="new-password"></div>
            </div>
            <div>
                <label class="label" for="password_confirmation">Repeat password</label>
                <div class="relative"><span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">{!! Icons::svg('lock', 'h-4 w-4') !!}</span><input id="password_confirmation" type="password" name="password_confirmation" required minlength="10" class="input pl-10" autocomplete="new-password"></div>
            </div>
            <button class="btn-primary btn-lg w-full">{!! Icons::svg('check', 'h-4 w-4') !!}Create admin account</button>
        </form>
    </div>
</body>
</html>
