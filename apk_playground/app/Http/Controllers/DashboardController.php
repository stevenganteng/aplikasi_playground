<?php

namespace App\Http\Controllers;

use App\Models\Playground;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard utama bersama: daftar playground aktif (root /).
     * Hanya playground yang tidak terhapus (SoftDeletes mengecualikan deleted_at otomatis).
     */
    public function public()
    {
        $playgrounds = Playground::query()
            ->whereNotNull('image')
            ->where('image', '!=', '')
            ->withAvg('reviews as avg_rating', 'rating')
            ->orderBy('name')
            ->paginate(12);

        return view('dashboard.public', compact('playgrounds'));
    }

    /**
     * Satu dashboard untuk semua role: redirect ke root / (Daftar Playground).
     */
    public function index()
    {
        return redirect()->route('home');
    }

    /**
     * Dashboard Superadmin.
     */
    public function superadmin()
    {
        if (! auth()->user()->isSuperadmin()) {
            abort(403);
        }

        return view('superadmin.dashboard');
    }

    /**
     * Halaman induk Soft Delete: dua submenu (Playground & User).
     */
    public function softDeleteIndex()
    {
        if (! auth()->user()->isSuperadmin()) {
            abort(403);
        }

        return view('superadmin.soft_delete.index');
    }
}

