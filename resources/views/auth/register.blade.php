@extends('layouts.app')
@section('title','Create account')
@section('content')
<section class="auth-layout" data-reveal>
    <div class="auth-intro"><span class="eyebrow">JOIN THE TEAM</span><h1>Make room for<br><em>great stories.</em></h1><p>Create a staff account to help maintain the catalog and make borrowing simple for everyone.</p><div class="auth-decoration"><span>02</span><span>Every book has a place.</span></div></div>
    <div class="auth-card"><div class="auth-card-icon">✦</div><h2>Create account</h2><p>It only takes a moment to get started.</p>
        <form method="POST" action="{{ route('register.store') }}" data-loading>@csrf
            <label>Full name<input type="text" name="name" value="{{ old('name') }}" placeholder="Your name" autocomplete="name" required></label>
            @error('name')<small class="field-error">{{ $message }}</small>@enderror
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required></label>
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
            <label class="password-field">Password<div class="password-input-wrap"><input type="password" name="password" placeholder="At least 8 characters" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div></label>
            @error('password')<small class="field-error">{{ $message }}</small>@enderror
            <label class="password-field">Confirm password<div class="password-input-wrap"><input type="password" name="password_confirmation" placeholder="Enter password again" autocomplete="new-password" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div></label>
            <button class="btn-primary btn-full" type="submit">Create staff account <span>→</span></button>
        </form>
        <small class="auth-footnote">Already registered? <a href="{{ route('login') }}">Sign in</a></small>
    </div>
</section>
@endsection
