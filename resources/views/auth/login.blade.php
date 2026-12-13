@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="auth">
        <div class="card auth-card">
            <p class="eyebrow">Members only</p>
            <h1>Login</h1>
            <p class="auth-lede">Sign in with your approved account.</p>

            <form method="POST" action="{{ route('login.attempt') }}">
                @csrf

                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                </label>

                <label>
                    Password
                    <input type="password" name="password" required autocomplete="current-password">
                </label>

                <button class="btn" type="submit">Login</button>
            </form>

            <p class="muted auth-foot">No account? <a href="{{ route('register') }}">Create one</a>. Accounts need admin approval.</p>
        </div>
    </div>
@endsection