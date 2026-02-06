<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    /**
     * Halaman log aktivitas (hanya Superadmin).
     */
    public function index(Request $request)
    {
        if (! Auth::user()->isSuperadmin()) {
            abort(403);
        }

        $logs = ActivityLog::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('superadmin.activity-logs.index', compact('logs'));
    }
}
