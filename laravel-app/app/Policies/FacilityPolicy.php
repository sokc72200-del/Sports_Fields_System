<?php

namespace App\Policies;

use App\Models\Facility;
use App\Models\SportsCenter;
use App\Models\User;

class FacilityPolicy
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

    public function view(User $user, Facility $facility): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return strtolower((string) $user->role) === 'manager';
    }

    public function createForCenter(User $user, SportsCenter $sportsCenter): bool
    {
        return strtolower((string) $user->role) === 'manager'
            && $this->isAssignedToCenter($user, $sportsCenter);
    }

    public function update(User $user, Facility $facility): bool
    {
        return strtolower((string) $user->role) === 'manager'
            && $this->isAssignedToFacilityCenter($user, $facility);
    }

    public function delete(User $user, Facility $facility): bool
    {
        return strtolower((string) $user->role) === 'manager'
            && $this->isAssignedToFacilityCenter($user, $facility);
    }

    public function restore(User $user, Facility $facility): bool
    {
        return false;
    }

    public function forceDelete(User $user, Facility $facility): bool
    {
        return false;
    }

    private function isAssignedToCenter(User $user, SportsCenter $sportsCenter): bool
    {
        return $user->sportsCenters()
            ->whereKey($sportsCenter->id)
            ->exists();
    }

    private function isAssignedToFacilityCenter(User $user, Facility $facility): bool
    {
        return $user->sportsCenters()
            ->whereKey($facility->sports_center_id)
            ->exists();
    }
}
