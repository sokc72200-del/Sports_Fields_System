<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $data = [
            'totalUsers' => User::count(),
            'totalBookings' => Booking::count(),
            'totalRevenue' => (float) Payment::query()
                ->where('payment_status', 'completed')
                ->sum('amount'),
            'bookingsByStatus' => Booking::query()
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->pluck('total', 'status'),
        ];

        return response()->json($data);
    }
}
