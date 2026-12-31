<?php

namespace App\Http\Middleware;

use App\Services\Zis\ZisTenantService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveMasjid
{
    public function __construct(
        private readonly ZisTenantService $tenants,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            abort(401);
        }

        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: false);

        if ($context['accessibleMasjids']->isEmpty() || ! $context['activeMasjid']) {
            abort(403, 'Akun amil belum ditugaskan ke masjid mana pun.');
        }

        return $next($request);
    }
}
