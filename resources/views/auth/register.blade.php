@extends('layouts.app')

@section('title', 'Create account')

@section('content')
    <div class="auth">
        <div class="card auth-card">
            <p class="eyebrow">Create account</p>
            <h1>Create account</h1>
            <p class="auth-lede">Request an account. An admin will approve it before you can join a team.</p>

            <form method="POST" action="{{ route('register.attempt') }}">
                @csrf

                <label>
                    Name
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                </label>

                <label>
                    Email
                    <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                </label>

                <label>
                    Password
                    <input type="password" name="password" required minlength="8" autocomplete="new-password">
                </label>

                <label>
                    Confirm password
                    <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
                </label>

                <button class="btn" type="submit">Create account</button>
            </form>

            <p class="muted auth-foot">Already approved? <a href="{{ route('login') }}">Back to login</a>.</p>
        </div>
    </div>
@endsection