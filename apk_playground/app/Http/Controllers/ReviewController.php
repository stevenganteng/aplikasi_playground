<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Playground;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Playground $playground)
    {
        $user = Auth::user();

        // Hanya user yang pernah booking playground ini yang boleh review
        $hasBooking = Booking::where('user_id', $user->id)
            ->where('playground_id', $playground->id)
            ->whereIn('status', [Booking::STATUS_CONFIRMED, Booking::STATUS_PENDING])
            ->exists();

        if (! $hasBooking) {
            abort(403);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            [
                'user_id' => $user->id,
                'playground_id' => $playground->id,
            ],
            $data,
        );

        return back()->with('success', 'Terima kasih, review Anda berhasil disimpan.');
    }
}

