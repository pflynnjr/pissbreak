@extends('layouts.app')

@section('title', 'Admin')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Admin / Operations</p>
            <h1>Admin</h1>
        </div>
        <p class="muted">Only the site owner can access this page.</p>
    </div>

    <section class="stats">
        <div class="stat">
            <span>{{ $pendingUsers->count() }}</span>
            <small>Pending accounts</small>
        </div>
        <div class="stat">
            <span>{{ $pendingRequests->count() }}</span>
            <small>Pending join requests</small>
        </div>
        <div class="stat">
            <span>{{ $users->count() }}</span>
            <small>Users</small>
        </div>
        <div class="stat">
            <span>{{ $teams->count() }}</span>
            <small>Teams</small>
        </div>
    </section>

    <div class="grid-2">
        <div class="card">
            <h2>Pending accounts</h2>
            @if ($pendingUsers->isEmpty())
                <p class="muted">None.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name / email</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingUsers as $user)
                            <tr>
                                <td>
                                    <strong>{{ $user->name }}</strong><br>
                                    <span class="muted">{{ $user->email }}</span>
                                </td>
                                <td>{{ $user->created_at->format('M j, Y') }}</td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                        @csrf
                                        <button class="btn ghost" type="submit">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.delete', $user) }}" onsubmit="return confirm('Delete this user?');">
                                        @csrf
                                        <button class="btn danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="card">
            <h2>Pending join requests</h2>
            @if ($pendingRequests->isEmpty())
                <p class="muted">None.</p>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th>User / team</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingRequests as $request)
                            <tr>
                                <td>
                                    {{ $request->user->name }} ({{ $request->user->email }})<br>
                                    <span class="muted">Wants to join {{ $request->team->name }}</span>
                                </td>
                                <td class="actions">
                                    <form method="POST" action="{{ route('admin.join-requests', $request) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button class="btn ghost" type="submit">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.join-requests', $request) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <button class="btn danger" type="submit">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h2>Create team</h2>
            <form method="POST" action="{{ route('admin.teams.store') }}">
                @csrf

                <label>
                    Team name
                    <input type="text" name="name" required maxlength="120">
                </label>

                <label>
                    Description
                    <textarea name="description" rows="2" maxlength="2000"></textarea>
                </label>

                <label>
                    Join password
                    <input type="password" name="password" required minlength="8" autocomplete="new-password">
                </label>

                <button class="btn" type="submit">Create team</button>
            </form>
        </div>

        <div class="card">
            <h2>Teams</h2>
            @if ($teams->isEmpty())
                <p class="muted">No teams yet.</p>
            @else
                <div class="stack">
                    @foreach ($teams as $team)
                        <div class="team-row">
                            <div>
                                <strong>{{ $team->name }}</strong>
                                <div class="muted">{{ $team->users_count }} members &middot; {{ $team->posts_count }} posts</div>
                            </div>
                            <form method="POST" action="{{ route('admin.teams.password', $team) }}" class="inline">
                                @csrf
                                <label>
                                    New password
                                    <input type="password" name="password" required minlength="8" autocomplete="new-password">
                                </label>
                                <button class="btn ghost" type="submit">Reset</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <h2>Create user</h2>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <label>
                    Name
                    <input type="text" name="name" required maxlength="255">
                </label>

                <label>
                    Email
                    <input type="email" name="email" required maxlength="255">
                </label>

                <label>
                    Password
                    <input type="password" name="password" required minlength="8" autocomplete="new-password">
                </label>

                <label class="check">
                    <input type="checkbox" name="is_active" value="1" checked>
                    Active immediately
                </label>

                <button class="btn" type="submit">Create user</button>
            </form>
        </div>

        <div class="card">
            <h2>Add user to team</h2>
            <form method="POST" action="{{ route('admin.users.teams') }}">
                @csrf

                <label>
                    User
                    <select name="user_id" required>
                        @foreach ($users as $user)
                            @if ($user->is_active)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endif
                        @endforeach
                    </select>
                </label>

                <label>
                    Team
                    <select name="team_id" required>
                        @foreach ($teams as $team)
                            <option value="{{ $team->id }}">{{ $team->name }}</option>
                        @endforeach
                    </select>
                </label>

                <button class="btn" type="submit">Add to team</button>
            </form>

            <p class="muted">Pending users must be approved first.</p>
        </div>
    </div>

    <div class="card">
        <h2>All users</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Name / email</th>
                    <th>Status</th>
                    <th>Teams</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong><br>
                            <span class="muted">{{ $user->email }}</span>
                        </td>
                        <td>{{ $user->is_active ? 'Active' : 'Pending' }}</td>
                        <td>
                            @if ($user->teams->isEmpty())
                                <span class="muted">None</span>
                            @else
                                {{ $user->teams->pluck('name')->implode(', ') }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Downloads</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>File</th>
                    <th>For</th>
                    <th>Size</th>
                    <th>SHA256</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($downloads as $download)
                    <tr>
                        <td>{{ $download->original_name }}</td>
                        <td>{{ $download->team?->name ?? 'Everyone' }}</td>
                        <td>{{ number_format($download->size / 1024, 1) }} KB</td>
                        <td class="mono">{{ $download->sha256 ? \Str::limit($download->sha256, 24) : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
