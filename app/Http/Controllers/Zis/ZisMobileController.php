<?php

namespace App\Http\Controllers\Zis;

use App\Http\Controllers\Controller;
use App\Models\Masjid;
use App\Models\ZisTransaction;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class ZisMobileController extends Controller
{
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

    private function sharedMasjidProps(Request $request): array
    {
        $masjid = $this->activeMasjid($request);
        $masjids = $this->accessibleMasjids($request);

        return [
            'masjid' => $masjid->toFrontendArray(),
            'masjids' => $masjids->map(fn (Masjid $m) => $m->toFrontendArray())->values()->all(),
            'rates' => [
                'fitrahUangPerJiwa' => (int) $masjid->fitrah_uang_per_jiwa,
                'fitrahBerasKgPerJiwa' => (float) $masjid->fitrah_beras_kg_per_jiwa,
                'fidyahPerHari' => (int) $masjid->fidyah_per_hari,
                'receiptConfig' => $masjid->toFrontendArray()['receiptConfig'],
            ],
            'printerConfig' => $masjid->toFrontendArray()['printer'],
        ];
    }

    private function buildSummary(Masjid $masjid): array
    {
        $fitrahUang = (int) ZisTransaction::forMasjid($masjid->id)
            ->where('category', 'fitrah_uang')
            ->sum('zakat_uang_amount');

        $fitrahJiwa = (int) ZisTransaction::forMasjid($masjid->id)
            ->whereIn('category', ['fitrah_uang', 'fitrah_beras'])
            ->sum('jiwa_count');

        $fitrahBerasKg = (float) ZisTransaction::forMasjid($masjid->id)
            ->sum('zakat_beras_kg');

        $infakSedekah = (int) ZisTransaction::forMasjid($masjid->id)
            ->sum('infak_amount');

        $txCount = (int) ZisTransaction::forMasjid($masjid->id)->count();

        return [
            'fitrahUang' => $fitrahUang,
            'fitrahJiwa' => $fitrahJiwa,
            'fitrahBerasKg' => $fitrahBerasKg,
            'infakSedekah' => $infakSedekah,
            'txCount' => $txCount,
            'mustahikTarget' => $masjid->toFrontendArray()['mustahikTarget'],
        ];
    }

    private function resolvePublicMasjidContext(Request $request): array
    {
        $user = $request->user();
        $masjids = collect();

        try {
            if (Schema::hasTable('masjids')) {
                $masjids = $user
                    ? ($user->isSuperAdmin()
                        ? Masjid::orderBy('name')->get()
                        : $user->masjids()->orderBy('name')->get())
                    : Masjid::orderBy('name')->get();

                if ($user && $masjids->isEmpty()) {
                    $masjids = Masjid::orderBy('name')->get();
                }
            }
        } catch (\Throwable) {
            $masjids = collect();
        }

        if ($masjids->isNotEmpty()) {
            $sessionMasjidId = $request->session()->get('active_masjid_id');
            $activeMasjid = ($sessionMasjidId ? $masjids->firstWhere('id', $sessionMasjidId) : null)
                ?? $masjids->first();
            $masjidData = $activeMasjid->toFrontendArray();

            return [
                'activeMasjid' => $activeMasjid,
                'props' => [
                    'masjid' => $masjidData,
                    'masjids' => $masjids->map(fn (Masjid $m) => $m->toFrontendArray())->values()->all(),
                    'rates' => [
                        'fitrahUangPerJiwa' => (int) $activeMasjid->fitrah_uang_per_jiwa,
                        'fitrahBerasKgPerJiwa' => (float) $activeMasjid->fitrah_beras_kg_per_jiwa,
                        'fidyahPerHari' => (int) $activeMasjid->fidyah_per_hari,
                        'receiptConfig' => $masjidData['receiptConfig'],
                    ],
                    'printerConfig' => $masjidData['printer'],
                ],
            ];
        }

        $fallbackMasjid = [
            'id' => 'masjid-al-ikhlas',
            'name' => 'Masjid Al-Ikhlas',
            'code' => 'AIK-BDG',
            'city' => 'Bandung',
            'address' => 'Jl. Cihampelas No. 114, Bandung',
            'hijriYear' => '1447H',
            'poskoLabel' => 'Ramadhan 1447H - Posko ZIS',
            'amilName' => 'Ust. Ahmad Fauzan',
            'tariff' => [
                'fitrahUangPerJiwa' => 45000,
                'fitrahBerasKgPerJiwa' => 2.5,
                'fidyahPerHari' => 45000,
            ],
            'printer' => [
                'connected' => false,
                'deviceName' => 'RPP02N-58mm',
                'paperWidthMm' => 58,
            ],
            'mustahikTarget' => [
                'targetKK' => 150,
                'terverifikasiKK' => 128,
                'tersalurkanKK' => 84,
                'alokasiBerasKg' => 750,
                'alokasiDanaRp' => 45000000,
                'prioritasAsnaf' => 'Fakir, Miskin, Ibnu Sabil',
            ],
            'receiptConfig' => [
                'headerTitle' => 'PANITIA ZIS RAMADHAN 1447H',
                'headerSubtitle' => 'Masjid Al-Ikhlas · Bandung',
                'footerDua' => "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran.",
                'footerNote' => 'Jazakumullahu Khairan Katsiran',
            ],
        ];

        return [
            'activeMasjid' => null,
            'props' => [
                'masjid' => $fallbackMasjid,
                'masjids' => [$fallbackMasjid],
                'rates' => [
                    'fitrahUangPerJiwa' => 45000,
                    'fitrahBerasKgPerJiwa' => 2.5,
                    'fidyahPerHari' => 45000,
                    'receiptConfig' => $fallbackMasjid['receiptConfig'],
                ],
                'printerConfig' => $fallbackMasjid['printer'],
            ],
        ];
    }

    public function publicHome(Request $request): InertiaResponse
    {
        $context = $this->resolvePublicMasjidContext($request);
        $activeMasjid = $context['activeMasjid'];

        if ($activeMasjid) {
            $recent = ZisTransaction::forMasjid($activeMasjid->id)
                ->latest()
                ->limit(3)
                ->get()
                ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
                ->values()
                ->all();

            return Inertia::render('Zis/HomeScreen', [
                ...$context['props'],
                'summary' => $this->buildSummary($activeMasjid),
                'transactions' => $recent,
            ]);
        }

        $fallbackMasjid = $context['props']['masjid'];

        return Inertia::render('Zis/HomeScreen', [
            ...$context['props'],
            'summary' => [
                'fitrahUang' => 0,
                'fitrahJiwa' => 0,
                'fitrahBerasKg' => 0,
                'infakSedekah' => 0,
                'txCount' => 0,
                'mustahikTarget' => $fallbackMasjid['mustahikTarget'],
            ],
            'transactions' => [],
        ]);
    }

    public function publicInput(Request $request): InertiaResponse
    {
        $context = $this->resolvePublicMasjidContext($request);

        return Inertia::render('Zis/QuickZisFormScreen', [
            ...$context['props'],
        ]);
    }

    public function publicReceipts(Request $request): InertiaResponse
    {
        $context = $this->resolvePublicMasjidContext($request);
        $activeMasjid = $context['activeMasjid'];
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', 'all'));

        $transactions = [];

        if ($activeMasjid) {
            $txQuery = ZisTransaction::forMasjid($activeMasjid->id)->latest();

            if ($category !== '' && $category !== 'all') {
                $txQuery->where('category', $category);
            }

            if ($query !== '') {
                $txQuery->where(function ($q) use ($query) {
                    $q->where('muzakki_name', 'like', "%{$query}%")
                        ->orWhere('receipt_no', 'like', "%{$query}%");
                });
            }

            $transactions = $txQuery
                ->limit(100)
                ->get()
                ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
                ->values()
                ->all();
        }

        return Inertia::render('Zis/ReceiptScreen', [
            ...$context['props'],
            'transactions' => $transactions,
            'filters' => [
                'q' => $query,
                'category' => $category ?: 'all',
            ],
        ]);
    }

    public function publicSettings(Request $request): InertiaResponse
    {
        $context = $this->resolvePublicMasjidContext($request);

        return Inertia::render('Zis/SettingsScreen', [
            ...$context['props'],
        ]);
    }

    public function index(Request $request): InertiaResponse
    {
        $masjid = $this->activeMasjid($request);
        $recent = ZisTransaction::forMasjid($masjid->id)
            ->latest()
            ->limit(3)
            ->get()
            ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
            ->values()
            ->all();

        return Inertia::render('Zis/HomeScreen', [
            ...$this->sharedMasjidProps($request),
            'summary' => $this->buildSummary($masjid),
            'transactions' => $recent,
        ]);
    }

    public function create(Request $request): InertiaResponse
    {
        return Inertia::render('Zis/QuickZisFormScreen', [
            ...$this->sharedMasjidProps($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $masjid = $this->activeMasjid($request);

        $validated = $request->validate([
            'muzakkiName' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:32'],
            'category' => ['required', 'in:fitrah_uang,fitrah_beras,infak_sedekah,fidyah,zakat_maal'],
            'jiwaCount' => ['nullable', 'integer', 'min:0', 'max:100'],
            'zakatUangAmount' => ['nullable', 'integer', 'min:0'],
            'fidyahRate' => ['nullable', 'integer', 'min:0'],
            'infakAmount' => ['nullable', 'integer', 'min:0'],
            'paymentMethod' => ['required', 'in:Tunai,QRIS,Transfer'],
        ]);

        $category = $validated['category'];
        $jiwaCount = max(0, (int) ($validated['jiwaCount'] ?? 0));
        $infakAmount = max(0, (int) ($validated['infakAmount'] ?? 0));
        $zakatUangAmount = 0;
        $zakatBerasKg = 0.0;

        if ($category === 'fitrah_uang') {
            $jiwaCount = max(1, $jiwaCount);
            $zakatUangAmount = $jiwaCount * (int) $masjid->fitrah_uang_per_jiwa;
        } elseif ($category === 'fitrah_beras') {
            $jiwaCount = max(1, $jiwaCount);
            $zakatBerasKg = round($jiwaCount * (float) $masjid->fitrah_beras_kg_per_jiwa, 2);
        } elseif ($category === 'fidyah') {
            $jiwaCount = max(1, $jiwaCount);
            $rate = max(0, (int) ($validated['fidyahRate'] ?? $masjid->fidyah_per_hari));
            $zakatUangAmount = $jiwaCount * $rate;
        } elseif ($category === 'zakat_maal') {
            $jiwaCount = 0;
            $zakatUangAmount = max(0, (int) ($validated['zakatUangAmount'] ?? 0));
        } else {
            $jiwaCount = 0;
        }

        $totalUang = $zakatUangAmount + $infakAmount;
        if ($totalUang <= 0 && $zakatBerasKg <= 0) {
            return back()->withErrors([
                'totalUang' => 'Nominal atau jumlah beras tidak boleh nol.',
            ]);
        }

        $receiptNo = sprintf(
            'ZIS-%s-%s',
            now()->format('Ymd'),
            strtoupper(Str::random(5))
        );

        $transaction = ZisTransaction::create([
            'masjid_id' => $masjid->id,
            'amil_user_id' => $request->user()?->id,
            'receipt_no' => $receiptNo,
            'muzakki_name' => trim($validated['muzakkiName']),
            'phone' => trim((string) ($validated['phone'] ?? '')) ?: null,
            'category' => $category,
            'jiwa_count' => $jiwaCount,
            'zakat_uang_amount' => $zakatUangAmount,
            'zakat_beras_kg' => $zakatBerasKg,
            'infak_amount' => $infakAmount,
            'total_uang' => $totalUang,
            'payment_method' => $validated['paymentMethod'],
            'status' => 'LUNAS',
            'amil_name' => $request->user()?->name ?? $masjid->amil_name,
        ]);

        AuditLogService::log(
            'create',
            'zis_mobile',
            "Penerimaan ZIS {$transaction->receipt_no} untuk {$masjid->name}",
            null,
            [
                'masjid_id' => $masjid->id,
                'transaction_id' => $transaction->id,
                'receipt_no' => $transaction->receipt_no,
                'category' => $transaction->category,
                'jiwa_count' => $transaction->jiwa_count,
                'total_uang' => $transaction->total_uang,
                'zakat_beras_kg' => $transaction->zakat_beras_kg,
                'payment_method' => $transaction->payment_method,
            ]
        );

        return redirect()
            ->route('zis.input')
            ->with('lastTransaction', $transaction->toFrontendArray())
            ->with('success', "Transaksi {$transaction->receipt_no} berhasil disimpan.");
    }

    public function receipts(Request $request): InertiaResponse
    {
        $masjid = $this->activeMasjid($request);
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', 'all'));

        $txQuery = ZisTransaction::forMasjid($masjid->id)->latest();

        if ($category !== '' && $category !== 'all') {
            $txQuery->where('category', $category);
        }

        if ($query !== '') {
            $txQuery->where(function ($q) use ($query) {
                $q->where('muzakki_name', 'like', "%{$query}%")
                    ->orWhere('receipt_no', 'like', "%{$query}%");
            });
        }

        $transactions = $txQuery
            ->limit(100)
            ->get()
            ->map(fn (ZisTransaction $tx) => $tx->toFrontendArray())
            ->values()
            ->all();

        return Inertia::render('Zis/ReceiptScreen', [
            ...$this->sharedMasjidProps($request),
            'transactions' => $transactions,
            'filters' => [
                'q' => $query,
                'category' => $category ?: 'all',
            ],
        ]);
    }

    public function reprint(Request $request, ZisTransaction $transaction): JsonResponse|RedirectResponse
    {
        $masjid = $this->activeMasjid($request);
        if ($transaction->masjid_id !== $masjid->id) {
            abort(403, 'Transaksi bukan milik masjid aktif.');
        }

        AuditLogService::log(
            'reprint',
            'zis_mobile',
            "Cetak ulang struk {$transaction->receipt_no} pada {$masjid->name}",
            null,
            [
                'masjid_id' => $masjid->id,
                'transaction_id' => $transaction->id,
                'receipt_no' => $transaction->receipt_no,
            ]
        );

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
            ...$this->sharedMasjidProps($request),
        ]);
    }

    public function updateRates(Request $request): RedirectResponse
    {
        $masjid = $this->activeMasjid($request);

        $validated = $request->validate([
            'fitrahUangPerJiwa' => ['required', 'integer', 'min:0'],
            'fitrahBerasKgPerJiwa' => ['required', 'numeric', 'min:0.5', 'max:20'],
        ]);

        $before = [
            'masjid_id' => $masjid->id,
            'fitrah_uang_per_jiwa' => $masjid->fitrah_uang_per_jiwa,
            'fitrah_beras_kg_per_jiwa' => $masjid->fitrah_beras_kg_per_jiwa,
        ];

        $masjid->update([
            'fitrah_uang_per_jiwa' => (int) $validated['fitrahUangPerJiwa'],
            'fitrah_beras_kg_per_jiwa' => round((float) $validated['fitrahBerasKgPerJiwa'], 2),
        ]);

        AuditLogService::log(
            'update_rates',
            'zis_mobile',
            "Pembaruan tarif Zakat Fitrah untuk {$masjid->name}",
            $before,
            [
                'masjid_id' => $masjid->id,
                'fitrah_uang_per_jiwa' => $masjid->fitrah_uang_per_jiwa,
                'fitrah_beras_kg_per_jiwa' => $masjid->fitrah_beras_kg_per_jiwa,
            ]
        );

        return back()->with('success', 'Tarif masjid berhasil diperbarui.');
    }

    public function updateReceiptConfig(Request $request): RedirectResponse
    {
        $masjid = $this->activeMasjid($request);

        $validated = $request->validate([
            'headerTitle' => ['required', 'string', 'max:120'],
            'headerSubtitle' => ['required', 'string', 'max:120'],
            'footerDua' => ['required', 'string', 'max:400'],
            'footerNote' => ['required', 'string', 'max:120'],
        ]);

        $before = [
            'masjid_id' => $masjid->id,
            'receipt_header_title' => $masjid->receipt_header_title,
            'receipt_header_subtitle' => $masjid->receipt_header_subtitle,
            'receipt_footer_dua' => $masjid->receipt_footer_dua,
            'receipt_footer_note' => $masjid->receipt_footer_note,
        ];

        $masjid->update([
            'receipt_header_title' => trim($validated['headerTitle']),
            'receipt_header_subtitle' => trim($validated['headerSubtitle']),
            'receipt_footer_dua' => trim($validated['footerDua']),
            'receipt_footer_note' => trim($validated['footerNote']),
        ]);

        AuditLogService::log(
            'update_receipt_config',
            'zis_mobile',
            "Pembaruan header/footer struk 58mm untuk {$masjid->name}",
            $before,
            [
                'masjid_id' => $masjid->id,
                'receipt_header_title' => $masjid->receipt_header_title,
                'receipt_header_subtitle' => $masjid->receipt_header_subtitle,
            ]
        );

        return back()->with('success', 'Header & footer struk berhasil disimpan.');
    }

    public function updatePrinter(Request $request): RedirectResponse
    {
        $masjid = $this->activeMasjid($request);

        $validated = $request->validate([
            'deviceName' => ['required', 'string', 'max:80'],
            'connected' => ['required', 'boolean'],
            'paperWidthMm' => ['nullable', 'in:58,80'],
        ]);

        $before = [
            'masjid_id' => $masjid->id,
            'printer_device_name' => $masjid->printer_device_name,
            'printer_connected' => $masjid->printer_connected,
        ];

        $masjid->update([
            'printer_device_name' => trim($validated['deviceName']),
            'printer_connected' => (bool) $validated['connected'],
            'printer_paper_width_mm' => (int) ($validated['paperWidthMm'] ?? 58),
        ]);

        AuditLogService::log(
            'update_printer',
            'zis_mobile',
            "Pembaruan konfigurasi printer Bluetooth {$masjid->name}",
            $before,
            [
                'masjid_id' => $masjid->id,
                'printer_device_name' => $masjid->printer_device_name,
                'printer_connected' => $masjid->printer_connected,
            ]
        );

        return back()->with('success', 'Konfigurasi printer Bluetooth diperbarui.');
    }

    public function switchMasjid(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'masjidId' => ['required', 'string'],
        ]);

        $accessible = $this->accessibleMasjids($request);
        $target = $accessible->firstWhere('id', $validated['masjidId']);

        if (! $target) {
            abort(403, 'Anda tidak memiliki akses ke masjid tersebut.');
        }

        $previousMasjidId = $this->activeMasjid($request)->id;
        $request->session()->put('active_masjid_id', $target->id);

        AuditLogService::log(
            'switch_masjid',
            'zis_mobile',
            "Berpindah posko aktif ke {$target->name}",
            ['masjid_id' => $previousMasjidId],
            ['masjid_id' => $target->id]
        );

        return back()->with('success', "Posko aktif berpindah ke {$target->name}.");
    }
}
