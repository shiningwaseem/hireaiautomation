@extends('layouts.admin')
@section('title', 'My profile')

@section('content')
<form method="POST" action="{{ route('admin.profile.update') }}" class="admin-card max-w-xl space-y-4">
    @csrf @method('PUT')
    <div><label class="label" for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required class="input"></div>
    <div><label class="label" for="email">Email (login)</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="input"></div>
    <hr class="border-line">
    <p class="text-sm font-semibold text-body">Change password</p>
    <div><label class="label" for="current_password">Current password</label><input id="current_password" type="password" name="current_password" class="input" autocomplete="current-password"></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="label" for="password">New password</label><input id="password" type="password" name="password" class="input" autocomplete="new-password"></div>
        <div><label class="label" for="password_confirmation">Confirm new password</label><input id="password_confirmation" type="password" name="password_confirmation" class="input" autocomplete="new-password"></div>
    </div>
    <button class="btn-primary">Save profile</button>
</form>
@endsection
