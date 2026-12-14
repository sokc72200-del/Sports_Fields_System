<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function processPayment(Request $request): JsonResponse
    {
        $role = strtolower((string) $request->user()->role);
        if (! in_array($role, ['staff', 'manager', 'admin', 'super_admin', 'superadmin'], true)) {
            abort(403, 'Only staff or administrators may process payments.');
        }

        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'payment_gateway_id' => ['required', 'integer', 'exists:payment_gateways,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:255'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $booking = \App\Models\Booking::findOrFail($validated['booking_id']);
        if (in_array($booking->status, ['cancelled', 'completed'], true)) {
            throw ValidationException::withMessages([
                'booking_id' => 'Payment cannot be processed for a cancelled or completed booking.',
            ]);
        }

        if ($role === 'staff' || $role === 'manager') {
            $centerId = $booking->facility()->value('sports_center_id');
            $assigned = $centerId !== null
                && $request->user()->sportsCenters()->whereKey($centerId)->exists();
            if (! $assigned) {
                abort(403, 'You cannot process payments for this sports center.');
            }
        }

        $gateway = PaymentGateway::findOrFail($validated['payment_gateway_id']);
        if (strtolower((string) $gateway->status) !== 'active') {
            throw ValidationException::withMessages([
                'payment_gateway_id' => 'The selected payment gateway is inactive.',
            ]);
        }

        $payment = DB::transaction(function () use ($validated, $booking): Payment {
            $payment = Payment::create([
                ...$validated,
                'payment_status' => 'completed',
                'paid_at' => now(),
            ]);

            $booking->update(['status' => 'confirmed']);

            return $payment;
        });

        return response()->json([
            'message' => 'Payment processed successfully',
            'payment' => $payment,
        ]);
    }
}
