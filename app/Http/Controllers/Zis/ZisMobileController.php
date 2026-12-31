<?php

namespace App\Http\Controllers\Zis;

use App\Http\Controllers\Controller;
use App\Http\Requests\Zis\StoreZisTransactionRequest;
use App\Http\Requests\Zis\SwitchMasjidRequest;
use App\Http\Requests\Zis\UpdateZisPrinterRequest;
use App\Http\Requests\Zis\UpdateZisRatesRequest;
use App\Http\Requests\Zis\UpdateZisReceiptConfigRequest;
use App\Models\Masjid;
use App\Models\ZisTransaction;
use App\Repositories\Zis\ZisTransactionRepository;
use App\Services\Zis\ZisSettingsService;
use App\Services\Zis\ZisTenantService;
use App\Services\Zis\ZisTransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ZisMobileController extends Controller
{
    public function __construct(
        private readonly ZisTenantService $tenants,
        private readonly ZisTransactionRepository $transactions,
        private readonly ZisTransactionService $transactionService,
        private readonly ZisSettingsService $settingsService,
    ) {}

    private function activeMasjid(Request $request): Masjid
    {
        return $request->attributes->get('activeMasjid');
    }

    /**
     * @return Collection<int, Masjid>
     */
    private function accessibleMasjids(Request $request): Collection
    {
        return $request->attributes->get('accessibleMasjids');
    }

    public function publicHome(Request $request): InertiaResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        $activeMasjid = $context['activeMasjid'];
        $shared = $this->tenants->buildSharedProps($activeMasjid, $context['accessibleMasjids']);

        $recent = $activeMasjid
            ? $this->transactions
                ->recentForMasjid($activeMasjid->id, 3)
                ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
                ->values()
                ->all()
            : [];

        return Inertia::render('Zis/HomeScreen', [
            ...$shared,
            'summary' => $this->tenants->buildSummary($activeMasjid),
            'transactions' => $recent,
        ]);
    }

    public function publicInput(Request $request): InertiaResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);

        return Inertia::render('Zis/QuickZisFormScreen', [
            ...$this->tenants->buildSharedProps($context['activeMasjid'], $context['accessibleMasjids']),
        ]);
    }

    public function publicReceipts(Request $request): InertiaResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        $activeMasjid = $context['activeMasjid'];
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', 'all'));

        $transactions = $activeMasjid
            ? $this->transactions
                ->listForMasjid($activeMasjid->id, $query, $category, 100)
                ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
                ->values()
                ->all()
            : [];

        return Inertia::render('Zis/ReceiptScreen', [
            ...$this->tenants->buildSharedProps($activeMasjid, $context['accessibleMasjids']),
            'transactions' => $transactions,
            'filters' => [
                'q' => $query,
                'category' => $category ?: 'all',
            ],
        ]);
    }

    public function publicSettings(Request $request): InertiaResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);

        return Inertia::render('Zis/SettingsScreen', [
            ...$this->tenants->buildSharedProps($context['activeMasjid'], $context['accessibleMasjids']),
        ]);
    }

    public function publicStore(StoreZisTransactionRequest $request): RedirectResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        if (! $context['activeMasjid']) {
            return back()->with('error', 'Data masjid belum tersedia di database.');
        }

        return $this->store($request, 'zis.public.input');
    }

    public function publicReprint(Request $request, ZisTransaction $transaction): JsonResponse|RedirectResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        if (! $context['activeMasjid']) {
            return back()->with('error', 'Data masjid belum tersedia di database.');
        }

        return $this->reprint($request, $transaction);
    }

    public function publicUpdateRates(UpdateZisRatesRequest $request): RedirectResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        if (! $context['activeMasjid']) {
            return back()->with('error', 'Data masjid belum tersedia di database.');
        }

        return $this->updateRates($request);
    }

    public function publicUpdateReceiptConfig(UpdateZisReceiptConfigRequest $request): RedirectResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        if (! $context['activeMasjid']) {
            return back()->with('error', 'Data masjid belum tersedia di database.');
        }

        return $this->updateReceiptConfig($request);
    }

    public function publicUpdatePrinter(UpdateZisPrinterRequest $request): RedirectResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        if (! $context['activeMasjid']) {
            return back()->with('error', 'Data masjid belum tersedia di database.');
        }

        return $this->updatePrinter($request);
    }

    public function publicSwitchMasjid(SwitchMasjidRequest $request): RedirectResponse
    {
        $context = $this->tenants->resolveForRequest($request, allowPublicFallback: true);
        if (! $context['activeMasjid']) {
            return back()->with('error', 'Data masjid belum tersedia di database.');
        }

        return $this->switchMasjid($request);
    }

    public function index(Request $request): InertiaResponse
    {
        $masjid = $this->activeMasjid($request);
        $recent = $this->transactions
            ->recentForMasjid($masjid->id, 3)
            ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
            ->values()
            ->all();

        return Inertia::render('Zis/HomeScreen', [
            ...$this->tenants->buildSharedProps($masjid, $this->accessibleMasjids($request)),
            'summary' => $this->tenants->buildSummary($masjid),
            'transactions' => $recent,
        ]);
    }

    public function create(Request $request): InertiaResponse
    {
        return Inertia::render('Zis/QuickZisFormScreen', [
            ...$this->tenants->buildSharedProps($this->activeMasjid($request), $this->accessibleMasjids($request)),
        ]);
    }

    public function store(StoreZisTransactionRequest $request, string $redirectRoute = 'zis.input'): RedirectResponse
    {
        $transaction = $this->transactionService->recordTransaction(
            $this->activeMasjid($request),
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route($redirectRoute)
            ->with('lastTransaction', $transaction->toFrontendArray())
            ->with('success', "Transaksi {$transaction->receipt_no} berhasil disimpan.");
    }

    public function receipts(Request $request): InertiaResponse
    {
        $masjid = $this->activeMasjid($request);
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', 'all'));

        $transactions = $this->transactions
            ->listForMasjid($masjid->id, $query, $category, 100)
            ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
            ->values()
            ->all();

        return Inertia::render('Zis/ReceiptScreen', [
            ...$this->tenants->buildSharedProps($masjid, $this->accessibleMasjids($request)),
            'transactions' => $transactions,
            'filters' => [
                'q' => $query,
                'category' => $category ?: 'all',
            ],
        ]);
    }

    public function reprint(Request $request, ZisTransaction $transaction): JsonResponse|RedirectResponse
    {
        $this->transactionService->reprintTransaction($this->activeMasjid($request), $transaction);

        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return response()->json([
                'ok' => true,
                'receiptNo' => $transaction->receipt_no,
            ]);
        }

        return back()->with('success', "Audit log cetak ulang {$transaction->receipt_no} tercatat.");
    }

    public function settings(Request $request): InertiaResponse
    {
        return Inertia::render('Zis/SettingsScreen', [
            ...$this->tenants->buildSharedProps($this->activeMasjid($request), $this->accessibleMasjids($request)),
        ]);
    }

    public function updateRates(UpdateZisRatesRequest $request): RedirectResponse
    {
        $this->settingsService->updateRates($this->activeMasjid($request), $request->validated());

        return back()->with('success', 'Tarif masjid berhasil diperbarui.');
    }

    public function updateReceiptConfig(UpdateZisReceiptConfigRequest $request): RedirectResponse
    {
        $this->settingsService->updateReceiptConfig($this->activeMasjid($request), $request->validated());

        return back()->with('success', 'Header & footer struk berhasil disimpan.');
    }

    public function updatePrinter(UpdateZisPrinterRequest $request): RedirectResponse
    {
        $this->settingsService->updatePrinter($this->activeMasjid($request), $request->validated());

        return back()->with('success', 'Konfigurasi printer Bluetooth diperbarui.');
    }

    public function switchMasjid(SwitchMasjidRequest $request): RedirectResponse
    {
        $target = $this->settingsService->switchMasjid(
            $request,
            $this->activeMasjid($request),
            $this->accessibleMasjids($request),
            $request->validated()['masjidId']
        );

        return back()->with('success', "Posko aktif berpindah ke {$target->name}.");
    }
}
