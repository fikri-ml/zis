<?php

namespace Modules\Administrator\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\NotificationTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Administrator\Requests\Notification\NotificationTemplateUpdateRequest;
use Modules\Administrator\Services\Notification\NotificationTemplateService;

class NotificationTemplateController extends Controller
{
    public function __construct(
        protected NotificationTemplateService $service
    ) {}

    /**
     * Display a listing of notification message templates with search and pagination.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('notifications.view') && ! $user->hasPermissionTo('notifications.read')) {
            abort(403, 'Anda tidak memiliki hak akses (notifications.view) untuk mengakses Pengaturan Pesan Notifikasi.');
        }

        $search = $request->input('search', '');
        $channel = $request->input('channel', 'All');
        $perPage = (int) $request->input('per_page', 10);

        $templates = $this->service->getPaginatedTemplates([
            'search' => $search,
            'channel' => $channel,
            'per_page' => $perPage,
        ]);

        $stats = $this->service->getStatistics();

        return Inertia::render('Admin/Notifications/Index', [
            'templates' => $templates,
            'stats' => $stats,
            'filters' => [
                'search' => $search,
                'channel' => $channel,
                'per_page' => $perPage,
            ],
            'appName' => config('app.name'),
        ]);
    }

    /**
     * Update the specified notification template.
     */
    public function update(NotificationTemplateUpdateRequest $request, NotificationTemplate $template): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('notifications.edit') && ! $user->hasPermissionTo('notifications.update')) {
            abort(403, 'Anda tidak memiliki hak akses (notifications.edit) untuk mengubah template notifikasi.');
        }

        $this->service->updateTemplate($template, $request->validated(), $user);

        return redirect()->back()->with('success', "Template notifikasi [{$template->name}] berhasil diperbarui.");
    }

    /**
     * Quick toggle for a specific channel (whatsapp/email).
     */
    public function toggleChannel(Request $request, NotificationTemplate $template): RedirectResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('notifications.edit') && ! $user->hasPermissionTo('notifications.update')) {
            abort(403, 'Anda tidak memiliki hak akses (notifications.edit) untuk mengubah pengaturan saluran.');
        }

        $validated = $request->validate([
            'channel' => 'required|in:whatsapp,email',
            'enabled' => 'required|boolean',
        ]);

        $this->service->toggleChannel($template, $validated['channel'], (bool) $validated['enabled']);

        return redirect()->back()->with('success', 'Status saluran berhasil diperbarui.');
    }

    /**
     * Send test message simulation.
     */
    public function testSend(Request $request, NotificationTemplate $template): JsonResponse
    {
        $user = $request->user();
        if ($user && ! $user->isSuperAdmin() && ! $user->hasPermissionTo('notifications.view') && ! $user->hasPermissionTo('notifications.read')) {
            return response()->json(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses untuk melakukan uji coba kirim.'], 403);
        }

        $validated = $request->validate([
            'channel' => 'required|in:whatsapp,email',
            'recipient' => 'required|string|max:100',
        ]);

        $result = $this->service->sendTestNotification(
            $template,
            $validated['channel'],
            $validated['recipient']
        );

        return response()->json($result);
    }
}
