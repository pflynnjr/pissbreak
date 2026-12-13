<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $teams = $user->teams()
            ->with(['posts' => fn ($query) => $query->latest()->limit(5)])
            ->get();

        $pendingRequests = $user->joinRequests()
            ->pending()
            ->with('team')
            ->get();

        return view('dashboard', compact('teams', 'pendingRequests'));
    }

    public function storePost(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $team = $user->teams()->where('teams.id', $data['team_id'])->first();

        if (! $team) {
            return back()->withErrors(['team_id' => 'You are not a member of that team.']);
        }

        $team->posts()->create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'body' => $data['body'],
        ]);

        return redirect()->route('dashboard')->with('status', 'Post added.');
    }

    public function joinTeam(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'team_name' => ['required', 'string', 'max:120'],
            'team_password' => ['required', 'string', 'max:255'],
        ]);

        $team = Team::where('name', $data['team_name'])->first();

        if (! $team || ! \Hash::check($data['team_password'], $team->password_hash)) {
            return back()->withErrors(['team_password' => 'Team name or password is incorrect.']);
        }

        if ($user->teams()->where('teams.id', $team->id)->exists()) {
            return back()->withErrors(['team_name' => 'You are already a member of that team.']);
        }

        $existing = $user->joinRequests()
            ->where('team_id', $team->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['team_name' => 'Your request for that team is already being reviewed.']);
        }

        $user->joinRequests()->create([
            'team_id' => $team->id,
            'status' => 'pending',
            'message' => 'Joined via team password.',
        ]);

        return redirect()->route('dashboard')->with('status', 'Join request sent. An admin must approve it.');
    }
}
