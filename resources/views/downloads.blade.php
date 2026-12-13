@extends('layouts.app')

@section('title', 'Downloads')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Downloads / Gated</p>
            <h1>Downloads</h1>
        </div>
        <p class="muted">Files for your teams. <span class="tag">Members only</span></p>
    </div>

    @if ($downloads->isEmpty())
        <div class="card">
            <p class="eyebrow">No access</p>
            <p class="muted">No downloads for your teams. Join a team or ask an admin to add you.</p>
        </div>
    @else
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>What it is</th>
                        <th>For</th>
                        <th>Size</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($downloads as $download)
                        @php
                            $size = $download->size >= 1048576
                                ? number_format($download->size / 1048576, 1).' MB'
                                : max(1, (int) ceil($download->size / 1024)).' KB';
                        @endphp
                        <tr>
                            <td><span class="mono">{{ $download->original_name }}</span></td>
                            <td>{{ $download->description ?? '—' }}</td>
                            <td>{{ $download->team?->name ?? 'Everyone' }}</td>
                            <td>{{ $size }}</td>
                            <td><a class="btn" href="{{ route('downloads.download', $download) }}">Download</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
