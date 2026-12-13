<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\Team;
use Illuminate\Database\Seeder;

class DownloadSeeder extends Seeder
{
    public function run(): void
    {
        $dir = storage_path('app/private/downloads');

        if (! is_dir($dir)) {
            return;
        }

        $team = Team::orderBy('id')->first();

        if (! $team) {
            return;
        }

        foreach (scandir($dir) as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }

            $absolute = $dir.'/'.$file;

            if (! is_file($absolute)) {
                continue;
            }

            if (Download::where('filename', $file)->exists()) {
                continue;
            }

            Download::create([
                'team_id' => $team->id,
                'filename' => $file,
                'original_name' => $file,
                'mime_type' => mime_content_type($absolute) ?: 'application/octet-stream',
                'size' => (int) filesize($absolute),
                'path' => 'downloads/'.$file,
                'sha256' => hash_file('sha256', $absolute),
                'description' => $this->descriptionFor($file),
            ]);
        }
    }

    private function descriptionFor(string $file): string
    {
        return match ($file) {
            'hermes-mesh-setup-linux.tar.gz' => 'Linux mesh installer for Debian/Ubuntu.',
            'hermes-mesh-setup-windows.zip' => 'Windows mesh installer for Windows 10/11.',
            'mesh-join-windows.txt' => 'Windows mesh join runbook.',
            'SHA256SUMS' => 'SHA256 checksums for the mesh installers.',
            default => 'Mesh setup file.',
        };
    }
}
