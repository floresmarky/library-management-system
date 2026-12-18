@extends('layouts.app')
@section('title','Sign in')
@section('content')
<section class="auth-layout" data-reveal>
    <div class="auth-intro"><span class="eyebrow">WELCOME BACK</span><h1>Your library,<br><em>beautifully organized.</em></h1><p>Sign in to manage your collection, keep borrowing on track, and help every reader find their next favorite book.</p><div class="auth-decoration"><span>01</span><span>Discover · Organize · Share</span></div></div>
    <div class="auth-card"><div class="auth-card-icon">✦</div><h2>Sign in</h2><p>Enter your account details to continue.</p>
        <form method="POST" action="{{ route('login.store') }}" data-loading>@csrf
            <label>Email address<input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="username" required></label>
            @error('email')<small class="field-error">{{ $message }}</small>@enderror
            <label class="password-field">Password<div class="password-input-wrap"><input type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required><button class="password-toggle" type="button" data-password-toggle aria-label="Show password" aria-pressed="false">Show</button></div></label>
            <button class="btn-primary btn-full" type="submit">Sign in to LibraryHub <span>→</span></button>
        </form>
        <small class="auth-footnote">New to the library? <a href="{{ route('register') }}">Create an account</a></small>
    </div>
</section>
@endsection
