<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Booking::class);

        $user = request()->user();
        $role = strtolower((string) $user->role);

        $bookings = Booking::query()
            ->with(['customer', 'facility'])
            ->latest();

        if (in_array($role, ['staff', 'manager'], true)) {
            $centerIds = $user->sportsCenters()->pluck('sports_centers.id');
            $bookings->whereHas('facility', fn ($query) => $query->whereIn('sports_center_id', $centerIds));
        } elseif ($role === 'customer') {
            $customerId = $user->customer()->value('id');
            $bookings->where(function ($query) use ($user, $customerId) {
                $query->where('created_by', $user->id);
                if ($customerId !== null) {
                    $query->orWhere('customer_id', $customerId);
                }
            });
        }

        $bookings = $bookings->get();

        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user !== null) {
            $this->authorize('create', Booking::class);
        }

        $validated = $request->validate([
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'customer_name' => ['required_without:customer_id', 'nullable', 'string', 'max:255'],
            'customer_email' => ['required_without:customer_id', 'nullable', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'facility_id' => [
                'required',
                'integer',
                Rule::exists('facilities', 'id')->where('status', 'active'),
            ],
            'booking_channel' => ['sometimes', 'string', Rule::in(['web', 'mobile', 'admin'])],
            'start_at' => ['required', 'date', 'after_or_equal:now'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['sometimes', 'string', Rule::in(['pending', 'confirmed', 'cancelled', 'completed'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking = DB::transaction(function () use ($request, $validated): Booking {
            \App\Models\Facility::whereKey($validated['facility_id'])->lockForUpdate()->firstOrFail();

            $customerId = $validated['customer_id'] ?? null;

            if ($request->user() !== null
                && strtolower((string) $request->user()->role) === 'customer') {
                $customerId = $request->user()->customer()->value('id');

                if ($customerId === null) {
                    $customer = Customer::query()->firstOrCreate(
                        ['email' => $request->user()->email],
                        [
                            'name' => $request->user()->name,
                            'phone' => null,
                            'user_id' => $request->user()->id,
                        ],
                    );
                    $customerId = $customer->id;
                }
            } elseif (! $customerId) {
                $customer = Customer::query()->firstOrCreate(
                    ['email' => $validated['customer_email']],
                    [
                        'name' => $validated['customer_name'],
                        'phone' => $validated['customer_phone'] ?? null,
                    ],
                );
                $customerId = $customer->id;
            }

            $overlap = Booking::query()
                ->where('facility_id', $validated['facility_id'])
                ->whereNotIn('status', ['cancelled'])
                ->where('start_at', '<', $validated['end_at'])
                ->where('end_at', '>', $validated['start_at'])
                ->exists();

            if ($overlap) {
                throw ValidationException::withMessages([
                    'start_at' => 'The selected facility is already booked for this time range.',
                ]);
            }

            return Booking::create([
                'customer_id' => $customerId,
                'facility_id' => $validated['facility_id'],
                'booking_reference' => 'BK-'.Str::upper(Str::random(10)),
                'created_by' => $request->user()?->id,
                'booking_channel' => $validated['booking_channel'] ?? 'web',
                'start_at' => $validated['start_at'],
                'end_at' => $validated['end_at'],
                'status' => $validated['status'] ?? 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return response()->json($booking, 201);
    }

    public function show(Booking $booking): JsonResponse
    {
        $this->authorize('view', $booking);

        return response()->json($booking->load(['customer', 'facility', 'user']));
    }

    public function update(Request $request, Booking $booking): JsonResponse
    {
        $this->authorize('update', $booking);

        $role = strtolower((string) $request->user()->role);
        if ($role === 'customer') {
            $rules = [
                'start_at' => ['sometimes', 'date'],
                'end_at' => ['sometimes', 'date'],
                'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            ];
        } else {
            $rules = [
                'customer_id' => ['sometimes', 'integer', 'exists:customers,id'],
                'facility_id' => [
                    'sometimes',
                    'integer',
                    Rule::exists('facilities', 'id')->where('status', 'active'),
                ],
                'booking_channel' => ['sometimes', 'string', Rule::in(['web', 'mobile', 'admin'])],
                'start_at' => ['sometimes', 'date'],
                'end_at' => ['sometimes', 'date'],
                'status' => ['sometimes', 'string', Rule::in(['pending', 'confirmed', 'cancelled', 'completed'])],
                'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            ];
        }

        $validated = $request->validate($rules);

        $facilityId = $validated['facility_id'] ?? $booking->facility_id;
        \App\Models\Facility::whereKey($facilityId)->lockForUpdate()->firstOrFail();
        $startAt = $validated['start_at'] ?? $booking->start_at;
        $endAt = $validated['end_at'] ?? $booking->end_at;

        if (strtotime((string) $endAt) <= strtotime((string) $startAt)) {
            throw ValidationException::withMessages([
                'end_at' => 'The end time must be after the start time.',
            ]);
        }

        $overlap = Booking::query()
            ->where('id', '!=', $booking->id)
            ->where('facility_id', $facilityId)
            ->whereNotIn('status', ['cancelled'])
            ->where('start_at', '<', $endAt)
            ->where('end_at', '>', $startAt)
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_at' => 'The selected facility is already booked for this time range.',
            ]);
        }

        $booking->update($validated);

        return response()->json($booking);
    }

    public function destroy(Booking $booking): JsonResponse
    {
        $this->authorize('delete', $booking);

        $booking->delete();

        return response()->json(null, 204);
    }
}
