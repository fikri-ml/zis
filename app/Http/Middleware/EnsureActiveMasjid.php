<?php

namespace App\Http\Middleware;

use App\Models\Masjid;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveMasjid
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user) {
            abort(401);
        }

        $accessibleMasjids = $user->isSuperAdmin()
            ? Masjid::orderBy('name')->get()
            : $user->masjids()->orderBy('name')->get();

        if ($accessibleMasjids->isEmpty()) {
            abort(403, 'Akun amil belum ditugaskan ke masjid mana pun.');
        }

        $sessionMasjidId = $request->session()->get('active_masjid_id');
        $activeMasjid = $sessionMasjidId
            ? $accessibleMasjids->firstWhere('id', $sessionMasjidId)
            : null;

        if (! $activeMasjid) {
            $activeMasjid = $accessibleMasjids->first();
            $request->session()->put('active_masjid_id', $activeMasjid->id);
        }

        $request->attributes->set('activeMasjid', $activeMasjid);
        $request->attributes->set('accessibleMasjids', $accessibleMasjids);

        return $next($request);
    }
}
