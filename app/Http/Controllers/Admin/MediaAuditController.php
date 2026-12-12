<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ChatLog;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaAuditController extends Controller
{
    public function chatLogs(): View
    {
        $logs = ChatLog::latest()->paginate(20);
        return view('admin.chat-logs.index', compact('logs'));
    }

    public function media(): View
    {
        $files = collect(Storage::disk('public')->allFiles())
            ->filter(fn ($f) => ! str_starts_with(basename($f), '.'))
            ->map(fn ($path) => [
                'path' => $path,
                'url' => asset('storage/' . ltrim($path, '/')),
                'size' => round(Storage::disk('public')->size($path) / 1024, 1),
                'modified' => date('Y-m-d H:i', Storage::disk('public')->lastModified($path)),
            ])
            ->values();

        return view('admin.media.index', compact('files'));
    }

    public function uploadMedia(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'image', 'max:4096'],
            'folder' => ['nullable', 'in:media,portfolios,blog,partners'],
        ]);

        $folder = $request->input('folder', 'media');
        $path = $request->file('file')->store($folder, 'public');
        AuditService::record('media.uploaded', 'Media', null, ['path' => $path]);

        return back()->with('success', 'Image uploaded to Media Library.');
    }

    public function deleteMedia(Request $request): RedirectResponse
    {
        $path = (string) $request->input('path');
        if ($path !== '' && ! str_contains($path, '..') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            AuditService::record('media.deleted', 'Media', null, ['path' => $path]);
        }

        return back()->with('success', 'Media file deleted.');
    }

    public function auditLogs(): View
    {
        $logs = AuditLog::with('user')->latest()->paginate(25);
        return view('admin.audit-logs.index', compact('logs'));
    }
}
