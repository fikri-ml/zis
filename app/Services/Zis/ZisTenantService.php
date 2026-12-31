<?php

namespace App\Services\Zis;

use App\Models\Masjid;
use App\Repositories\Zis\ZisMasjidRepository;
use App\Repositories\Zis\ZisTransactionRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;

class ZisTenantService
{
    public function __construct(
        private readonly ZisMasjidRepository $masjids,
        private readonly ZisTransactionRepository $transactions,
    ) {}

    /**
     * Resolve active masjid & accessible masjids for the current request,
     * preventing cross-masjid access via session tampering.
     *
     * @return array{activeMasjid: ?Masjid, accessibleMasjids: Collection<int, Masjid>}
     */
    public function resolveForRequest(Request $request, bool $allowPublicFallback = false): array
    {
        $accessible = collect();

        try {
            if (Schema::hasTable('masjids')) {
                $accessible = $this->masjids->accessibleForUser(
                    $request->user(),
                    $allowPublicFallback
                );
            }
        } catch (\Throwable) {
            $accessible = collect();
        }

        if ($accessible->isEmpty()) {
            return [
                'activeMasjid' => null,
                'accessibleMasjids' => $accessible,
            ];
        }

        $sessionMasjidId = $request->hasSession()
            ? $request->session()->get('active_masjid_id')
            : null;

        // Strictly match within $accessible so a forged session ID cannot cross tenants.
        $activeMasjid = ($sessionMasjidId ? $accessible->firstWhere('id', $sessionMasjidId) : null)
            ?? $accessible->first();

        if ($request->hasSession() && $activeMasjid) {
            $request->session()->put('active_masjid_id', $activeMasjid->id);
        }

        $request->attributes->set('activeMasjid', $activeMasjid);
        $request->attributes->set('accessibleMasjids', $accessible);

        return [
            'activeMasjid' => $activeMasjid,
            'accessibleMasjids' => $accessible,
        ];
    }

    public function buildFallbackMasjid(): array
    {
        return [
            'id' => 'masjid-al-ikhlas',
            'name' => 'Masjid Al-Ikhlas',
            'code' => 'AIK-BDG',
            'city' => 'Bandung',
            'address' => 'Jl. Cihampelas No. 114, Bandung',
            'hijriYear' => '1447H',
            'poskoLabel' => 'Ramadhan 1447H - Posko ZIS',
            'amilName' => 'Ust. Ahmad Fauzan',
            'tariff' => [
                'fitrahUangPerJiwa' => Masjid::DEFAULT_FITRAH_UANG_PER_JIWA,
                'fitrahBerasKgPerJiwa' => Masjid::DEFAULT_FITRAH_BERAS_KG_PER_JIWA,
                'fidyahPerHari' => Masjid::DEFAULT_FIDYAH_PER_HARI,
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
    }

    public function buildSummary(?Masjid $masjid): array
    {
        if (! $masjid) {
            $fallback = $this->buildFallbackMasjid();

            return [
                'fitrahUang' => 0,
                'fitrahJiwa' => 0,
                'fitrahBerasKg' => 0,
                'infakSedekah' => 0,
                'txCount' => 0,
                'mustahikTarget' => $fallback['mustahikTarget'],
            ];
        }

        return [
            ...$this->transactions->aggregateSummary($masjid->id, todayOnly: false),
            'mustahikTarget' => $masjid->toFrontendArray()['mustahikTarget'],
        ];
    }

    public function buildTodaySummary(?Masjid $masjid): array
    {
        $date = now()->toDateString();

        if (! $masjid) {
            return [
                'date' => $date,
                'fitrahUang' => 0,
                'fitrahJiwa' => 0,
                'fitrahBerasKg' => 0,
                'infakSedekah' => 0,
                'txCount' => 0,
            ];
        }

        return [
            'date' => $date,
            ...$this->transactions->aggregateSummary($masjid->id, todayOnly: true),
        ];
    }

    /**
     * @param  Collection<int, Masjid>  $accessibleMasjids
     */
    public function buildSharedProps(?Masjid $activeMasjid, Collection $accessibleMasjids): array
    {
        if (! $activeMasjid) {
            $fallback = $this->buildFallbackMasjid();

            return [
                'masjid' => $fallback,
                'masjids' => [$fallback],
                'todaySummary' => $this->buildTodaySummary(null),
                'rates' => [
                    'fitrahUangPerJiwa' => Masjid::DEFAULT_FITRAH_UANG_PER_JIWA,
                    'fitrahBerasKgPerJiwa' => Masjid::DEFAULT_FITRAH_BERAS_KG_PER_JIWA,
                    'fidyahPerHari' => Masjid::DEFAULT_FIDYAH_PER_HARI,
                    'receiptConfig' => $fallback['receiptConfig'],
                ],
                'printerConfig' => $fallback['printer'],
            ];
        }

        return [
            'masjid' => $activeMasjid->toFrontendArray(),
            'masjids' => $accessibleMasjids->map(fn (Masjid $m) => $m->toFrontendArray())->values()->all(),
            'todaySummary' => $this->buildTodaySummary($activeMasjid),
            'rates' => $activeMasjid->ratesArray(),
            'printerConfig' => $activeMasjid->printerConfigArray(),
        ];
    }
}
