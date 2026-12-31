import React, { useMemo, useState } from 'react';
import { Head, Link, router } from '@inertiajs/react';
import {
  Coins,
  HandHeart,
  History,
  Package,
  PenSquare,
  ReceiptText,
  Target,
} from 'lucide-react';
import { ZisMobileLayout } from '../../Layouts/ZisMobileLayout';
import { MasjidSwitcher } from '../../Components/Zis/masjid/MasjidSwitcher';
import { ThermalReceipt58mm } from '../../Components/Zis/receipt/ThermalReceipt58mm';
import { Badge } from '../../Components/Zis/ui/Badge';
import { Button } from '../../Components/Zis/ui/Button';
import { Card } from '../../Components/Zis/ui/Card';
import { Modal } from '../../Components/Zis/ui/Modal';
import {
  formatKg,
  formatRupiah,
  formatShortDate,
  getCategoryLabel,
} from '../../Utils/zisFormat';

export default function HomeScreen({
  masjid,
  masjids = [],
  summary,
  transactions = [],
  rates,
}) {
  const [selectedReceipt, setSelectedReceipt] = useState(null);

  const mustahikStats = useMemo(() => {
    const target = summary?.mustahikTarget ?? masjid?.mustahikTarget ?? {};
    const targetKK = Number(target.targetKK ?? 0);
    const tersalurkanKK = Number(target.tersalurkanKK ?? 0);
    const alokasiDanaRp = Number(target.alokasiDanaRp ?? 0);
    const alokasiBerasKg = Number(target.alokasiBerasKg ?? 0);

    const tersalurkanPct =
      targetKK > 0 ? Math.min(100, Math.round((tersalurkanKK / targetKK) * 100)) : 0;
    const danaCoveragePct =
      alokasiDanaRp > 0
        ? Math.min(100, Math.round(((summary?.fitrahUang ?? 0) / alokasiDanaRp) * 100))
        : 0;
    const berasCoveragePct =
      alokasiBerasKg > 0
        ? Math.min(100, Math.round(((summary?.fitrahBerasKg ?? 0) / alokasiBerasKg) * 100))
        : 0;

    return {
      targetKK,
      terverifikasiKK: Number(target.terverifikasiKK ?? 0),
      tersalurkanKK,
      alokasiBerasKg,
      prioritasAsnaf: target.prioritasAsnaf ?? '-',
      tersalurkanPct,
      danaCoveragePct,
      berasCoveragePct,
    };
  }, [masjid, summary]);

  const fitrahUangRate = rates?.fitrahUangPerJiwa ?? masjid?.tariff?.fitrahUangPerJiwa ?? 45000;
  const fitrahBerasRate =
    rates?.fitrahBerasKgPerJiwa ?? masjid?.tariff?.fitrahBerasKgPerJiwa ?? 2.5;

  return (
    <ZisMobileLayout activeTab="beranda" masjid={masjid} masjids={masjids}>
      <Head title={`Beranda ZIS — ${masjid?.name ?? 'Posko ZIS'}`} />

      <div className="space-y-3.5">
        {/* Card Pemilih Masjid Aktif */}
        <MasjidSwitcher masjids={masjids} activeMasjid={masjid} variant="card" />

        {/* Active Tariff & Amil Strip */}
        <div className="rounded-none border border-[#DFC98E] bg-[#FDFBF5] px-3 py-2 flex items-center justify-between gap-2 text-[11px]">
          <span className="truncate text-[#4B6359]">
            Amil: <strong className="font-semibold text-[#12261E]">{masjid?.amilName}</strong>
          </span>
          <span className="shrink-0 font-mono font-semibold text-[#8C6812] tabular-nums">
            {formatRupiah(fitrahUangRate)} · {formatKg(fitrahBerasRate)}/jiwa
          </span>
        </div>

        {/* 3 Kartu Metrik Vertikal */}
        <div className="space-y-2.5">
          <Card accent className="p-4">
            <div className="flex items-start justify-between gap-3">
              <div className="flex items-start gap-3 min-w-0">
                <div className="rounded-none border border-[#DFC98E] bg-[#0F4C3A] p-2.5 text-white shrink-0">
                  <Coins className="h-5 w-5" />
                </div>
                <div className="min-w-0">
                  <p className="text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]">
                    Total Zakat Fitrah
                  </p>
                  <p className="mt-0.5 text-2xl font-bold tracking-tight text-[#12261E] tabular-nums">
                    {formatRupiah(summary?.fitrahUang ?? 0)}{' '}
                    <span className="text-sm font-semibold text-[#0F4C3A]">
                      ({Number(summary?.fitrahJiwa ?? 0).toLocaleString('id-ID')} Jiwa)
                    </span>
                  </p>
                  <p className="mt-1 text-[11px] text-[#6F857B] tabular-nums">
                    Tarif {formatRupiah(fitrahUangRate)} / jiwa
                  </p>
                </div>
              </div>
              <Badge variant="gold" className="shrink-0 tabular-nums">
                {Number(summary?.fitrahJiwa ?? 0).toLocaleString('id-ID')} Jiwa
              </Badge>
            </div>
          </Card>

          <Card className="p-4">
            <div className="flex items-start justify-between gap-3">
              <div className="flex items-start gap-3 min-w-0">
                <div className="rounded-none border border-[#DFC98E] bg-[#E8F3EE] p-2.5 text-[#0F4C3A] shrink-0">
                  <Package className="h-5 w-5" />
                </div>
                <div className="min-w-0">
                  <p className="text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]">
                    Zakat Beras
                  </p>
                  <p className="mt-0.5 text-xl font-bold tracking-tight text-[#12261E] tabular-nums">
                    {formatKg(summary?.fitrahBerasKg ?? 0)}
                  </p>
                  <p className="mt-1 text-[11px] text-[#6F857B] tabular-nums">
                    Target {formatKg(mustahikStats.alokasiBerasKg)}
                  </p>
                </div>
              </div>
              <Badge variant="emerald" className="shrink-0 tabular-nums">
                {formatKg(fitrahBerasRate)}/jiwa
              </Badge>
            </div>
          </Card>

          <Card className="p-4">
            <div className="flex items-start justify-between gap-3">
              <div className="flex items-start gap-3 min-w-0">
                <div className="rounded-none border border-[#DFC98E] bg-[#FDF6E3] p-2.5 text-[#8C6812] shrink-0">
                  <HandHeart className="h-5 w-5" />
                </div>
                <div className="min-w-0">
                  <p className="text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]">
                    Infak &amp; Sedekah
                  </p>
                  <p className="mt-0.5 text-xl font-bold tracking-tight text-[#12261E] tabular-nums">
                    {formatRupiah(summary?.infakSedekah ?? 0)}
                  </p>
                  <p className="mt-1 text-[11px] text-[#6F857B]">Kas sosial &amp; posko</p>
                </div>
              </div>
              <Badge variant="gold" className="shrink-0">
                Kas Posko
              </Badge>
            </div>
          </Card>
        </div>

        {/* Ringkasan Target Penyaluran Mustahik */}
        <Card className="p-4 space-y-3 border-[#DFC98E]">
          <div className="flex items-center justify-between gap-2">
            <div className="flex items-center gap-2">
              <Target className="h-4 w-4 text-[#0F4C3A]" />
              <h2 className="text-xs font-semibold uppercase tracking-[0.08em] text-[#12261E]">
                Target Penyaluran Mustahik
              </h2>
            </div>
            <Badge variant="emerald" className="tabular-nums">
              {mustahikStats.tersalurkanPct}% Tersalurkan
            </Badge>
          </div>

          <div className="space-y-1">
            <div
              role="progressbar"
              aria-valuenow={mustahikStats.tersalurkanPct}
              aria-valuemin={0}
              aria-valuemax={100}
              className="h-2.5 w-full rounded-none border border-[#DFC98E] bg-[#E8F3EE]"
            >
              <div
                className="h-full rounded-none bg-[#0F4C3A] transition-all duration-300"
                style={{ width: `${mustahikStats.tersalurkanPct}%` }}
              />
            </div>
            <p className="text-[11px] text-[#6F857B]">
              Prioritas: {mustahikStats.prioritasAsnaf}
            </p>
          </div>

          <div className="grid grid-cols-3 border border-[#DFC98E] divide-x divide-[#DFC98E] bg-white text-center tabular-nums">
            <div className="py-2 px-1">
              <p className="text-[10px] uppercase tracking-wider text-[#6F857B]">Target</p>
              <p className="mt-0.5 text-sm font-semibold text-[#12261E]">
                {mustahikStats.targetKK} KK
              </p>
            </div>
            <div className="py-2 px-1">
              <p className="text-[10px] uppercase tracking-wider text-[#6F857B]">
                Terverifikasi
              </p>
              <p className="mt-0.5 text-sm font-semibold text-[#8C6812]">
                {mustahikStats.terverifikasiKK} KK
              </p>
            </div>
            <div className="py-2 px-1">
              <p className="text-[10px] uppercase tracking-wider text-[#6F857B]">
                Tersalurkan
              </p>
              <p className="mt-0.5 text-sm font-semibold text-[#0F4C3A]">
                {mustahikStats.tersalurkanKK} KK
              </p>
            </div>
          </div>

          <div className="flex items-center justify-between text-[11px] text-[#4B6359] tabular-nums pt-0.5">
            <span>
              Cakupan Dana:{' '}
              <strong className="text-[#0F4C3A]">{mustahikStats.danaCoveragePct}%</strong>
            </span>
            <span>
              Cakupan Beras:{' '}
              <strong className="text-[#0F4C3A]">{mustahikStats.berasCoveragePct}%</strong>
            </span>
          </div>
        </Card>

        {/* Tombol Aksi Cepat */}
        <div className="grid grid-cols-2 gap-2.5">
          <Button variant="emerald" fullWidth onClick={() => router.visit('/input')}>
            <PenSquare className="h-4 w-4" />
            <span>Input ZIS</span>
          </Button>
          <Button variant="outline" fullWidth onClick={() => router.visit('/riwayat')}>
            <History className="h-4 w-4" />
            <span>Riwayat ({summary?.txCount ?? transactions.length})</span>
          </Button>
        </div>

        {/* Transaksi Terbaru */}
        <div className="pt-1 space-y-2">
          <div className="flex items-center justify-between">
            <h2 className="text-xs font-semibold uppercase tracking-[0.08em] text-[#4B6359]">
              Transaksi Terbaru
            </h2>
            <Link
              href="/riwayat"
              className="text-xs font-semibold text-[#0F4C3A] hover:underline cursor-pointer"
            >
              Lihat Semua
            </Link>
          </div>

          <div className="space-y-2">
            {transactions.length === 0 ? (
              <Card className="p-4 text-center text-xs text-[#6F857B]">
                Belum ada transaksi ZIS pada masjid ini.
              </Card>
            ) : (
              transactions.map((tx) => (
                <Card
                  key={tx.id}
                  interactive
                  onClick={() => setSelectedReceipt(tx)}
                  className="p-3 flex items-center justify-between gap-3 bg-white"
                >
                  <div className="min-w-0">
                    <div className="flex items-center gap-2">
                      <p className="truncate text-sm font-semibold text-[#12261E]">
                        {tx.muzakkiName}
                      </p>
                      <Badge variant="emerald">{tx.paymentMethod}</Badge>
                    </div>
                    <p className="mt-1 text-[11px] text-[#4B6359] truncate">
                      {getCategoryLabel(tx.category)}
                      {tx.jiwaCount > 0 ? ` · ${tx.jiwaCount} Jiwa` : ''} ·{' '}
                      {formatShortDate(tx.createdAt)}
                    </p>
                  </div>

                  <div className="text-right shrink-0">
                    <p className="text-sm font-bold text-[#0F4C3A] tabular-nums">
                      {tx.totalUang > 0
                        ? formatRupiah(tx.totalUang)
                        : formatKg(tx.zakatBerasKg)}
                    </p>
                    <p className="mt-0.5 inline-flex items-center gap-1 text-[10px] font-mono text-[#6F857B]">
                      <ReceiptText className="h-3 w-3 text-[#8C6812]" />
                      <span>{tx.receiptNo}</span>
                    </p>
                  </div>
                </Card>
              ))
            )}
          </div>
        </div>
      </div>

      <Modal
        open={Boolean(selectedReceipt)}
        onClose={() => setSelectedReceipt(null)}
        title="Struk & Cetak Transaksi"
        subtitle={selectedReceipt ? `${selectedReceipt.receiptNo} · 58mm Thermal` : undefined}
      >
        {selectedReceipt && (
          <ThermalReceipt58mm masjid={masjid} transaction={selectedReceipt} />
        )}
      </Modal>
    </ZisMobileLayout>
  );
}
