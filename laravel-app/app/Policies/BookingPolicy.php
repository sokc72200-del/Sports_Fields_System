<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if (in_array(strtolower((string) $user->role), ['admin', 'super_admin', 'superadmin'], true)) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return in_array(strtolower((string) $user->role), [
            'customer',
            'staff',
            'manager',
            'admin',
            'super_admin',
            'superadmin',
        ], true);
    }

    public function view(User $user, Booking $booking): bool
    {
        return $this->ownsBooking($user, $booking) || $this->managesBookingCenter($user, $booking);
    }

    public function create(User $user): bool
    {
        return in_array(strtolower((string) $user->role), [
            'customer',
            'staff',
            'manager',
            'admin',
            'super_admin',
            'superadmin',
        ], true);
    }

    public function update(User $user, Booking $booking): bool
    {
        if (in_array($booking->status, ['cancelled', 'completed'], true)) {
            return false;
        }

        if ($this->ownsBooking($user, $booking)) {
            return true;
        }

        return $this->managesBookingCenter($user, $booking);
    }

    public function delete(User $user, Booking $booking): bool
    {
        if (in_array($booking->status, ['cancelled', 'completed'], true)) {
            return false;
        }

        if ($this->ownsBooking($user, $booking)) {
            return true;
        }

        return $this->managesBookingCenter($user, $booking);
    }

    public function restore(User $user, Booking $booking): bool
    {
        return false;
    }

    public function forceDelete(User $user, Booking $booking): bool
    {
        return false;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if (in_array($booking->status, ['cancelled', 'completed'], true)) {
            return false;
        }

        return $this->ownsBooking($user, $booking) || $this->managesBookingCenter($user, $booking);
    }

    public function confirm(User $user, Booking $booking): bool
    {
        return $booking->status !== 'completed'
            && $this->managesBookingCenter($user, $booking);
    }

    private function ownsBooking(User $user, Booking $booking): bool
    {
        if ((int) $booking->created_by === (int) $user->id) {
            return true;
        }

        $customer = $booking->customer;

        return $customer !== null && (int) $customer->user_id === (int) $user->id;
    }

    private function managesBookingCenter(User $user, Booking $booking): bool
    {
        $role = strtolower((string) $user->role);
        if (! in_array($role, ['staff', 'manager'], true)) {
            return false;
        }

        $centerId = $booking->facility()->value('sports_center_id');

        return $centerId !== null
            && $user->sportsCenters()
                ->whereKey($centerId)
                ->exists();
    }
}
