<?php

namespace App\Http\Controllers;

use App\Models\Download;
use App\Models\JoinRequest;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $pendingUsers = User::where('is_active', false)->orderBy('created_at')->get();
        $pendingRequests = JoinRequest::pending()->with(['user', 'team'])->orderBy('created_at')->get();
        $users = User::with('teams')->orderBy('email')->get();
        $teams = Team::withCount(['users', 'posts'])->orderBy('name')->get();
        $downloads = Download::with('team')->latest('id')->get();

        return view('admin.index', compact(
            'pendingUsers',
            'pendingRequests',
            'users',
            'teams',
            'downloads'
        ));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'is_active' => $request->boolean('is_active', true),
            'is_admin' => false,
        ]);

        return back()->with('status', 'User created.');
    }

    public function approveUser(User $user)
    {
        $user->update(['is_active' => true]);

        return back()->with('status', 'User approved.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();

        return back()->with('status', 'User deleted.');
    }

    public function storeTeam(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:teams,name'],
            'description' => ['nullable', 'string', 'max:2000'],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $team = Team::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']).'-'.Str::lower(Str::random(6)),
            'description' => $data['description'] ?? null,
            'password_hash' => Hash::make($data['password']),
            'created_by' => $request->user()->id,
        ]);

        $team->users()->attach($request->user()->id);

        return back()->with('status', 'Team created.');
    }

    public function resetTeamPassword(Request $request, Team $team)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        $team->update(['password_hash' => Hash::make($data['password'])]);

        return back()->with('status', "Password updated for {$team->name}.");
    }

    public function addUserToTeam(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'team_id' => ['required', 'integer', 'exists:teams,id'],
        ]);

        $user = User::findOrFail($data['user_id']);
        $team = Team::findOrFail($data['team_id']);

        if (! $user->is_active) {
            return back()->withErrors(['user_id' => 'Activate the user before adding them to a team.']);
        }

        $user->teams()->syncWithoutDetaching([$team->id]);

        return back()->with('status', "Added {$user->name} to {$team->name}.");
    }

    public function handleJoinRequest(JoinRequest $joinRequest, Request $request)
    {
        if ($joinRequest->status !== 'pending') {
            return back()->withErrors(['status' => 'This request is no longer pending.']);
        }

        if ($request->input('action') === 'approve') {
            $joinRequest->user->teams()->attach($joinRequest->team_id);
            $joinRequest->update(['status' => 'approved']);
            $status = 'Join request approved.';
        } else {
            $joinRequest->update(['status' => 'rejected']);
            $status = 'Join request rejected.';
        }

        return back()->with('status', $status);
    }
}
