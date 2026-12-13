@extends('layouts.app')

@section('title', 'Pissbreak')

@section('content')
    <section class="hero">
        <div class="hero-inner">
            <div class="hero-copy">
                <p class="eyebrow">Team site / 2026</p>
                <h1>Posts, teams, and downloads in one place.</h1>
                <p class="lead">A simple place for your team to share updates and get the files it needs.</p>
                <div class="actions">
                    <a class="btn" href="{{ route('login') }}">Login</a>
                    <a class="btn ghost" href="{{ route('register') }}">Create account</a>
                </div>
            </div>

            <aside class="hero-index" aria-label="Site contents">
                <div class="index-head">
                    <span>Contents</span>
                    <span>Gated</span>
                </div>
                <ol>
                    <li>
                        <span class="index-num">01</span>
                        <span class="index-name">Teams</span>
                        <span class="index-note">Password-protected</span>
                    </li>
                    <li>
                        <span class="index-num">02</span>
                        <span class="index-name">Posts</span>
                        <span class="index-note">Shared updates</span>
                    </li>
                    <li>
                        <span class="index-num">03</span>
                        <span class="index-name">Downloads</span>
                        <span class="index-note">Members only</span>
                    </li>
                </ol>
                <p class="index-foot">Join a team to access downloads.</p>
            </aside>
        </div>
    </section>

    <section class="spec-list" aria-label="Site features">
        <div class="spec">
            <span class="spec-num">01</span>
            <div>
                <h2>Teams</h2>
                <p>Password-protected teams with shared posts.</p>
            </div>
        </div>
        <div class="spec">
            <span class="spec-num">02</span>
            <div>
                <h2>Posts</h2>
                <p>Keep your team updated in one place.</p>
            </div>
        </div>
        <div class="spec">
            <span class="spec-num">03</span>
            <div>
                <h2>Downloads</h2>
                <p>Access files for the teams you belong to.</p>
            </div>
        </div>
    </section>

    <section class="note-band">
        <div>
            <p class="eyebrow">Onboarding</p>
            <h2>New here?</h2>
        </div>
        <div class="note-body">
            <p>Create an account and an admin will approve it. Team requests also need admin approval.</p>
            <a class="btn ghost" href="{{ route('register') }}">Create account</a>
        </div>
    </section>
@endsection