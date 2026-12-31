<?php

namespace App\Http\Middleware;

use App\Models\Menu;
use App\Services\Zis\ZisTenantService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    public function __construct(
        private readonly ZisTenantService $zisTenants,
    ) {}
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Use isolated mobile Blade layout for / and /zis routes (avoids Metronic CSS collision).
     */
    protected function isZisRoute(Request $request): bool
    {
        return $request->is('/', 'input', 'riwayat', 'pengaturan', 'zis', 'zis/*');
    }

    /**
     * Use isolated mobile Blade layout for ZIS routes (avoids Metronic CSS collision).
     */
    public function rootView(Request $request): string
    {
        if ($this->isZisRoute($request)) {
            return 'zis-mobile';
        }

        return $this->rootView;
    }

    protected function resolveZisSharedProps(Request $request): ?array
    {
        if (! $this->isZisRoute($request)) {
            return null;
        }

        $activeMasjid = $request->attributes->get('activeMasjid');
        $accessibleMasjids = $request->attributes->get('accessibleMasjids');

        if ($activeMasjid && $accessibleMasjids) {
            return $this->zisTenants->buildSharedProps($activeMasjid, $accessibleMasjids);
        }

        $context = $this->zisTenants->resolveForRequest($request, allowPublicFallback: true);

        return $this->zisTenants->buildSharedProps(
            $context['activeMasjid'],
            $context['accessibleMasjids']
        );
    }

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'appName' => config('app.name'),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'phone' => $user->phone,
                    'avatar' => $user->avatar,
                    'status' => $user->status,
                    'is_superadmin' => $user->isSuperAdmin(),
                    'permissions' => $user->getPermissionIds(),
                    'permission_names' => $user->getPermissionNames(),
                ] : null,
                'menus' => $user ? $this->getNavigationMenus($user) : [],
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'lastTransaction' => fn () => $request->session()->get('lastTransaction'),
            ],
            'zis' => fn () => $this->resolveZisSharedProps($request),
        ];
    }

    /**
     * Retrieve dynamic navigation menus accessible by the given user.
     */
    protected function getNavigationMenus($user): array
    {
        $rootMenus = Menu::with(['children' => function ($q) {
            $q->where('is_active', true)->orderBy('order', 'asc');
        }, 'permissions.action', 'children.permissions.action'])
        ->whereNull('parent_id')
        ->where('is_active', true)
        ->orderBy('order', 'asc')
        ->get();

        if ($user->isSuperAdmin()) {
            return $rootMenus->toArray();
        }

        $userPermissionIds = $user->getPermissionIds();

        $filtered = $rootMenus->filter(function ($menu) use ($userPermissionIds) {
            // Find the 'view' permission ID for this root menu
            $viewPermission = $menu->permissions->first(fn ($p) => $p->action && $p->action->code === 'view');
            $hasParentViewAccess = $viewPermission ? in_array($viewPermission->id, $userPermissionIds) : false;

            $validChildren = $menu->children->filter(function ($child) use ($userPermissionIds) {
                $childViewPerm = $child->permissions->first(fn ($p) => $p->action && $p->action->code === 'view');
                return $childViewPerm 
                    ? in_array($childViewPerm->id, $userPermissionIds)
                    : count(array_intersect($child->permissions->pluck('id')->toArray(), $userPermissionIds)) > 0;
            });

            if ($hasParentViewAccess || $validChildren->count() > 0) {
                $menu->setRelation('children', $validChildren->values());
                return true;
            }

            return false;
        });

        return $filtered->values()->toArray();
    }
}
