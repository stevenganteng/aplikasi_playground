<?php

namespace App\Http\Controllers;

use App\Models\OwnerPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OwnerPaymentController extends Controller
{
    public function edit()
    {
        if (! Auth::user()->canAccessPaymentSettings()) {
            abort(403, 'Fitur Pengaturan Pembayaran hanya untuk Owner.');
        }

        $user = Auth::user();
        $payment = $user->ownerPayment ?? new OwnerPayment(['user_id' => $user->id]);

        return view('owner.payments.edit', compact('payment'));
    }

    public function update(Request $request)
    {
        if (! Auth::user()->canAccessPaymentSettings()) {
            abort(403, 'Fitur Pengaturan Pembayaran hanya untuk Owner.');
        }

        $user = Auth::user();
        $payment = $user->ownerPayment;

        $rules = [
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account_number' => ['nullable', 'string', 'max:50', 'regex:/^[0-9\-]+$/'],
            'bank_account_holder' => ['nullable', 'string', 'max:100'],
            'ewallet_phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9\+]+$/'],
            'qris_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
        ];

        $data = $request->validate($rules);

        if ($request->hasFile('qris_image')) {
            if ($payment && $payment->qris_image) {
                Storage::disk('public')->delete($payment->qris_image);
            }
            $data['qris_image'] = $request->file('qris_image')->store('qris', 'public');
        } else {
            unset($data['qris_image']);
        }

        if ($payment) {
            $payment->update($data);
        } else {
            $data['user_id'] = $user->id;
            OwnerPayment::create($data);
        }

        return redirect()->route('owner.payments.edit')
            ->with('success', 'Pengaturan pembayaran berhasil disimpan.');
    }
}
