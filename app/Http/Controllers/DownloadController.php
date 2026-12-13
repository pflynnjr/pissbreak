<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->teams()->exists()) {
            return redirect()->route('dashboard')->withErrors(['team' => 'Join a team to access downloads.']);
        }

        $downloads = Download::query()
            ->whereIn('team_id', $user->teams()->select('teams.id'))
            ->with('team')
            ->latest('id')
            ->get();

        return view('downloads', compact('downloads'));
    }

    public function download(Request $request, Download $download): BinaryFileResponse
    {
        $user = $request->user();

        if ($download->team_id === null || ! $user->teams()->where('teams.id', $download->team_id)->exists()) {
            abort(403);
        }

        $path = storage_path('app/private/'.$download->path);

        if (! is_file($path)) {
            abort(404);
        }

        return response()->download($path, $download->original_name);
    }
}
