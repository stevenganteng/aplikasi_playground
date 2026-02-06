<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Playground;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'usersCount' => User::count(),
            'playgroundsCount' => Playground::count(),
            'bookingsCount' => Booking::count(),
        ]);
    }

    public function users()
    {
        $users = User::orderBy('name')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => ['required', 'in:customer,owner,admin'],
        ]);

        $user->update(['role' => $data['role']]);

        return back()->with('success', 'Role user berhasil diupdate.');
    }

    public function playgrounds()
    {
        $playgrounds = Playground::with('owner')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.playgrounds.index', compact('playgrounds'));
    }

    public function bookings()
    {
        $bookings = Booking::with(['user', 'playground'])
            ->orderByDesc('booking_date')
            ->orderBy('start_time')
            ->paginate(20);

        return view('admin.bookings.index', compact('bookings'));
    }
}

