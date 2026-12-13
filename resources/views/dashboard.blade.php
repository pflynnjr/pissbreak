@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Dashboard / Overview</p>
            <h1>Dashboard</h1>
        </div>
        <p class="muted">Welcome, {{ auth()->user()->name }}. <span class="tag">Member</span></p>
    </div>

    @if ($pendingRequests->isNotEmpty())
        <div class="alert warn">
            <strong>Pending join requests:</strong>
            @foreach ($pendingRequests as $request)
                {{ $request->team->name }}@if (! $loop->last), @endif
            @endforeach
        </div>
    @endif

    <section class="grid-2">
        <div class="card">
            <h2>Your teams</h2>
            @if ($teams->isEmpty())
                <p class="muted">You are not in a team yet.</p>
            @else
                <div class="stack">
                    @foreach ($teams as $team)
                        <div class="team">
                            <h3>{{ $team->name }}</h3>
                            @if ($team->description)
                                <p>{{ $team->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Join a team</h2>
            <form method="POST" action="{{ route('teams.join') }}">
                @csrf

                <label>
                    Team name
                    <input type="text" name="team_name" value="{{ old('team_name') }}" required>
                </label>

                <label>
                    Team password
                    <input type="password" name="team_password" required autocomplete="off">
                </label>

                <button class="btn" type="submit">Request to join</button>
            </form>

            <p class="muted">Ask your admin for the team name and password. Requests need approval.</p>
        </div>
    </section>

    @if ($teams->isEmpty())
        <section class="card">
            <h2>New post</h2>
            <p class="muted">Join a team before posting.</p>
        </section>
    @else
        <section class="card">
            <h2>New post</h2>
            <form method="POST" action="{{ route('posts.store') }}">
                @csrf

                <label>
                    Team
                    <select name="team_id" required>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Title
                    <input type="text" name="title" maxlength="120" required>
                </label>

                <label>
                    Message
                    <textarea name="body" rows="4" required></textarea>
                </label>

                <button class="btn" type="submit">Post</button>
            </form>
        </section>
    @endif

    <section class="card">
        <h2>Recent posts</h2>

        @if ($teams->isEmpty())
            <p class="muted">No posts yet.</p>
        @else
            @foreach ($teams as $team)
                <h3>{{ $team->name }}</h3>
                @if ($team->posts->isEmpty())
                    <p class="muted">No posts.</p>
                @else
                    @foreach ($team->posts as $post)
                        <article class="post">
                            <h4>{{ $post->title }}</h4>
                            <p class="muted">{{ $post->user->name }} <span class="mono">/ {{ $post->created_at->format('M j, Y H:i') }}</span></p>
                            <div>{!! nl2br(e($post->body)) !!}</div>
                        </article>
                    @endforeach
                @endif
            @endforeach
        @endif
    </section>
@endsection
