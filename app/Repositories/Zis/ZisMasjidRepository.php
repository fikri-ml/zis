<?php

namespace App\Repositories\Zis;

use App\Models\Masjid;
use App\Models\User;
use Illuminate\Support\Collection;

class ZisMasjidRepository
{
    /**
     * @return Collection<int, Masjid>
     */
    public function allOrdered(): Collection
    {
        return Masjid::orderBy('name')->get();
    }

    /**
     * Resolve masjids accessible by the given user, or all masjids for public UI testing.
     *
     * @return Collection<int, Masjid>
     */
    public function accessibleForUser(?User $user, bool $allowPublicFallback = false): Collection
    {
        if ($user) {
            if ($user->isSuperAdmin()) {
                return $this->allOrdered();
            }

            $assigned = $user->masjids()->orderBy('name')->get();
            if ($assigned->isNotEmpty() || ! $allowPublicFallback) {
                return $assigned;
            }

            return $this->allOrdered();
        }

        return $allowPublicFallback ? $this->allOrdered() : collect();
    }

    public function update(Masjid $masjid, array $attributes): Masjid
    {
        $masjid->update($attributes);

        return $masjid->refresh();
    }
}
