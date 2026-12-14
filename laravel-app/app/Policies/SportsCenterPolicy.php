<?php

namespace App\Policies;

use App\Models\SportsCenter;
use App\Models\User;

class SportsCenterPolicy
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
        return true;
    }

    public function view(User $user, SportsCenter $sportsCenter): bool
    {
        return $this->isAssignedToCenter($user, $sportsCenter);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, SportsCenter $sportsCenter): bool
    {
        return strtolower((string) $user->role) === 'manager'
            && $this->isAssignedToCenter($user, $sportsCenter);
    }

    public function delete(User $user, SportsCenter $sportsCenter): bool
    {
        return false;
    }

    public function restore(User $user, SportsCenter $sportsCenter): bool
    {
        return false;
    }

    public function forceDelete(User $user, SportsCenter $sportsCenter): bool
    {
        return false;
    }

    private function isAssignedToCenter(User $user, SportsCenter $sportsCenter): bool
    {
        return $user->sportsCenters()
            ->whereKey($sportsCenter->id)
            ->exists();
    }
}
