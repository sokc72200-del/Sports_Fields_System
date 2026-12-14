<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function processPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'payment_gateway_id' => ['required', 'integer', 'exists:payment_gateways,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'max:255'],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = DB::transaction(function () use ($validated): Payment {
            $payment = Payment::create([
                ...$validated,
                'payment_status' => 'completed',
                'paid_at' => now(),
            ]);

            $payment->booking->update(['status' => 'confirmed']);

            return $payment;
        });

        return response()->json([
            'message' => 'Payment processed successfully',
            'payment' => $payment,
        ]);
    }
}
