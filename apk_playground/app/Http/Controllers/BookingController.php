<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Playground;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('playground')
            ->where('user_id', Auth::id())
            ->orderByDesc('booking_date')
            ->orderBy('start_time')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Playground $playground)
    {
        if (! Auth::user()->isCustomer()) {
            abort(403, 'Hanya customer yang dapat melakukan booking.');
        }

        $playground->load('owner.ownerPayment');

        $ownerPayment = $playground->owner->ownerPayment;
        if (! $ownerPayment || ! $ownerPayment->isComplete()) {
            return redirect()
                ->route('playgrounds.show', $playground)
                ->with('error', 'Playground ini belum dapat menerima booking. Owner belum melengkapi data pembayaran.');
        }

        return view('bookings.create', [
            'playground' => $playground,
        ]);
    }

    public function store(Request $request, Playground $playground)
    {
        if (! Auth::user()->isCustomer()) {
            abort(403, 'Hanya customer yang dapat melakukan booking.');
        }

        $playground->load('owner.ownerPayment');
        $ownerPayment = $playground->owner->ownerPayment;
        if (! $ownerPayment || ! $ownerPayment->isComplete()) {
            return redirect()
                ->route('playgrounds.show', $playground)
                ->with('error', 'Playground ini belum dapat menerima booking. Owner belum melengkapi data pembayaran.');
        }

        $data = $request->validate([
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ]);

        $openTime = Carbon::parse($playground->open_time)->format('H:i');
        $closeTime = Carbon::parse($playground->close_time)->format('H:i');
        if ($data['start_time'] < $openTime || $data['end_time'] > $closeTime) {
            return back()->withErrors([
                'start_time' => 'Jam booking harus dalam jam operasional playground ('.$openTime.' - '.$closeTime.').',
            ])->withInput();
        }

        $hasOverlap = Booking::where('playground_id', $playground->id)
            ->where('booking_date', $data['booking_date'])
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])
            ->where(function ($query) use ($data) {
                $query->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                    ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                    ->orWhere(function ($q) use ($data) {
                        $q->where('start_time', '<=', $data['start_time'])
                            ->where('end_time', '>=', $data['end_time']);
                    });
            })
            ->exists();

        if ($hasOverlap) {
            return back()->withErrors([
                'booking_date' => 'Slot waktu sudah dibooking user lain. Silakan pilih jam lain.',
            ])->withInput();
        }

        $durationInHours = (strtotime($data['end_time']) - strtotime($data['start_time'])) / 3600;
        $totalPrice = $durationInHours * (float) $playground->price_per_hour;

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'playground_id' => $playground->id,
            'booking_date' => $data['booking_date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'status' => Booking::STATUS_PENDING,
            'total_price' => $totalPrice,
            'payment_status' => Booking::PAYMENT_STATUS_PENDING,
        ]);

        return redirect()->route('customer.bookings.payment', $booking)
            ->with('success', 'Booking berhasil dibuat. Silakan pilih metode pembayaran.');
    }

    public function payment(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($booking->status, [Booking::STATUS_CANCELED], true)) {
            return redirect()->route('customer.bookings.index');
        }

        $booking->load('playground.owner.ownerPayment');
        $ownerPayment = $booking->playground->owner->ownerPayment;

        if (! $ownerPayment || ! $ownerPayment->isComplete()) {
            return redirect()->route('customer.bookings.index')
                ->with('error', 'Data pembayaran owner tidak lengkap.');
        }

        return view('bookings.payment', [
            'booking' => $booking,
            'ownerPayment' => $ownerPayment,
        ]);
    }

    public function storePayment(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($booking->status, [Booking::STATUS_CANCELED], true)) {
            return redirect()->route('customer.bookings.index');
        }

        $booking->load('playground.owner.ownerPayment');
        $ownerPayment = $booking->playground->owner->ownerPayment;
        if (! $ownerPayment || ! $ownerPayment->isComplete()) {
            return redirect()->route('customer.bookings.index')->with('error', 'Data pembayaran owner tidak lengkap.');
        }

        $validMethods = [];
        if ($ownerPayment->hasQris()) {
            $validMethods[] = Booking::PAYMENT_METHOD_QRIS;
        }
        if ($ownerPayment->hasBank()) {
            $validMethods[] = Booking::PAYMENT_METHOD_BANK;
        }
        if ($ownerPayment->hasEwallet()) {
            $validMethods[] = Booking::PAYMENT_METHOD_EWALLET;
        }

        if (empty($validMethods)) {
            return redirect()->route('customer.bookings.index')
                ->with('error', 'Metode pembayaran owner tidak tersedia.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:'.implode(',', $validMethods)],
        ]);

        $booking->payment_method = $data['payment_method'];
        $booking->payment_status = Booking::PAYMENT_STATUS_PENDING;
        $booking->payment_rejected_reason = null;
        $booking->save();

        return redirect()->route('customer.bookings.payment', $booking)
            ->with('success', 'Metode pembayaran telah dipilih. Silakan lakukan pembayaran lalu unggah bukti di bawah.');
    }

    public function storePaymentProof(Request $request, Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (in_array($booking->status, [Booking::STATUS_CANCELED], true)) {
            return redirect()->route('customer.bookings.index');
        }

        if (! $booking->payment_method) {
            return redirect()->route('customer.bookings.payment', $booking)
                ->with('error', 'Pilih metode pembayaran terlebih dahulu.');
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ]);

        if ($booking->payment_proof_path) {
            Storage::disk('public')->delete($booking->payment_proof_path);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $booking->payment_proof_path = $path;
        $booking->payment_status = Booking::PAYMENT_STATUS_WAITING_CONFIRMATION;
        $booking->payment_rejected_reason = null;
        $booking->save();

        return redirect()->route('customer.bookings.payment', $booking)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi owner.');
    }

    public function rejectPayment(Request $request, Booking $booking)
    {
        if (Auth::user()->isOwner() && $booking->playground->owner_id !== Auth::id()) {
            abort(403);
        }
        if (Auth::user()->isAdmin()) {
            // admin can reject any
        } elseif (! Auth::user()->isOwner()) {
            abort(403);
        }

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $booking->payment_status = Booking::PAYMENT_STATUS_REJECTED;
        $booking->payment_rejected_reason = $data['rejection_reason'];
        $booking->save();

        return back()->with('success', 'Pembayaran ditolak. Alasan telah disimpan dan akan tampil untuk customer.');
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->status === Booking::STATUS_CANCELED) {
            return back();
        }

        $booking->update([
            'status' => Booking::STATUS_CANCELED,
            'payment_status' => Booking::PAYMENT_STATUS_CANCELED,
        ]);

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }

    public function ownerBookings()
    {
        $bookings = Booking::with(['playground', 'user'])
            ->whereHas('playground', function ($q) {
                $q->where('owner_id', Auth::id());
            })
            ->orderByDesc('booking_date')
            ->orderBy('start_time')
            ->paginate(15);

        return view('bookings.owner_index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        // Owner: hanya booking playground miliknya. Admin: semua booking.
        if (Auth::user()->isOwner()) {
            if ($booking->playground->owner_id !== Auth::id()) {
                abort(403);
            }
        }

        $data = $request->validate([
            'status' => ['nullable', 'in:pending,confirmed,canceled'],
            'payment_status' => ['nullable', 'in:pending,waiting_confirmation,paid,canceled'],
        ]);

        if (isset($data['payment_status'])) {
            $booking->payment_status = $data['payment_status'];
            if ($data['payment_status'] === 'paid') {
                $booking->status = Booking::STATUS_CONFIRMED;
            }
        }
        if (isset($data['status'])) {
            $booking->status = $data['status'];
            if ($data['status'] === 'canceled') {
                $booking->payment_status = Booking::PAYMENT_STATUS_CANCELED;
            }
        }
        $booking->save();

        return back()->with('success', 'Status booking berhasil diupdate.');
    }
}
