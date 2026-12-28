import React, { useMemo, useState } from 'react';
import { Head, router } from '@inertiajs/react';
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
        {/* Active Tariff & Amil Strip */}
        <div className="rounded-none border border-[#D4AF37]/30 bg-[#113B2E] px-3 py-2 flex items-center justify-between gap-2 text-[11px]">
          <span className="truncate text-[#B8C7BF]">
            Amil: <strong className="font-medium text-[#F4F1E8]">{masjid?.amilName}</strong>
          </span>
          <span className="shrink-0 font-mono font-medium text-[#E5C76B] tabular-nums">
            {formatRupiah(fitrahUangRate)} · {formatKg(fitrahBerasRate)}/jiwa
          </span>
        </div>

        {/* 3 Kartu Metrik Utama */}
        <div className="space-y-2.5">
          <Card accent className="p-4">
            <div className="flex items-start justify-between gap-3">
              <div className="flex items-start gap-3 min-w-0">
                <div className="rounded-none border border-[#D4AF37]/40 bg-[#113B2E] p-2.5 text-[#D4AF37] shrink-0">
                  <Coins className="h-5 w-5" />
                </div>
                <div className="min-w-0">
                  <p className="text-[11px] uppercase tracking-[0.08em] text-[#B8C7BF]">
                    Total Zakat Fitrah
                  </p>
                  <p className="mt-0.5 text-2xl font-bold tracking-tight text-[#F4F1E8] tabular-nums">
                    {formatRupiah(summary?.fitrahUang ?? 0)}
                  </p>
                  <p className="mt-1 text-[11px] text-[#7F9A8E] tabular-nums">
                    Tarif {formatRupiah(fitrahUangRate)} / jiwa
                  </p>
                </div>
              </div>
              <Badge variant="gold" className="shrink-0 tabular-nums">
                {Number(summary?.fitrahJiwa ?? 0).toLocaleString('id-ID')} Jiwa
              </Badge>
            </div>
          </Card>

          <div className="grid grid-cols-2 gap-2.5">
            <Card className="p-3.5">
              <div className="flex items-center gap-2 text-[#D4AF37]">
                <Package className="h-4 w-4 shrink-0" />
                <span className="text-[11px] uppercase tracking-[0.06em] text-[#B8C7BF]">
                  Zakat Beras
                </span>
              </div>
              <p className="mt-2 text-lg font-bold tracking-tight text-[#F4F1E8] tabular-nums">
                {formatKg(summary?.fitrahBerasKg ?? 0)}
              </p>
              <p className="mt-0.5 text-[11px] text-[#7F9A8E] tabular-nums">
                Target {formatKg(mustahikStats.alokasiBerasKg)}
              </p>
            </Card>

            <Card className="p-3.5">
              <div className="flex items-center gap-2 text-[#D4AF37]">
                <HandHeart className="h-4 w-4 shrink-0" />
                <span className="text-[11px] uppercase tracking-[0.06em] text-[#B8C7BF]">
                  Infak &amp; Sedekah
                </span>
              </div>
              <p className="mt-2 text-lg font-bold tracking-tight text-[#F4F1E8] tabular-nums">
                {formatRupiah(summary?.infakSedekah ?? 0)}
              </p>
              <p className="mt-0.5 text-[11px] text-[#7F9A8E]">Kas sosial &amp; posko</p>
            </Card>
          </div>
        </div>

        {/* Ringkasan Target Penyaluran Mustahik */}
        <Card className="p-4 space-y-3 border-[#D4AF37]/40">
          <div className="flex items-center justify-between gap-2">
            <div className="flex items-center gap-2">
              <Target className="h-4 w-4 text-[#D4AF37]" />
              <h2 className="text-xs font-semibold uppercase tracking-[0.08em] text-[#F4F1E8]">
                Target Penyaluran Mustahik
              </h2>
            </div>
            <Badge variant="gold" className="tabular-nums">
              {mustahikStats.tersalurkanPct}% Tersalurkan
            </Badge>
          </div>

          <div className="space-y-1">
            <div
              role="progressbar"
              aria-valuenow={mustahikStats.tersalurkanPct}
              aria-valuemin={0}
              aria-valuemax={100}
              className="h-2 w-full rounded-none border border-[#D4AF37]/30 bg-[#0B2B21]"
            >
              <div
                className="h-full rounded-none bg-[#D4AF37] transition-all duration-300"
                style={{ width: `${mustahikStats.tersalurkanPct}%` }}
              />
            </div>
            <p className="text-[11px] text-[#7F9A8E]">
              Prioritas: {mustahikStats.prioritasAsnaf}
            </p>
          </div>

          <div className="grid grid-cols-3 border border-[#D4AF37]/25 divide-x divide-[#D4AF37]/25 bg-[#113B2E] text-center tabular-nums">
            <div className="py-2 px-1">
              <p className="text-[10px] uppercase tracking-wider text-[#7F9A8E]">Target</p>
              <p className="mt-0.5 text-sm font-semibold text-[#F4F1E8]">
                {mustahikStats.targetKK} KK
              </p>
            </div>
            <div className="py-2 px-1">
              <p className="text-[10px] uppercase tracking-wider text-[#7F9A8E]">
                Terverifikasi
              </p>
              <p className="mt-0.5 text-sm font-semibold text-[#E5C76B]">
                {mustahikStats.terverifikasiKK} KK
              </p>
            </div>
            <div className="py-2 px-1">
              <p className="text-[10px] uppercase tracking-wider text-[#7F9A8E]">
                Tersalurkan
              </p>
              <p className="mt-0.5 text-sm font-semibold text-[#3DD68C]">
                {mustahikStats.tersalurkanKK} KK
              </p>
            </div>
          </div>

          <div className="flex items-center justify-between text-[11px] text-[#B8C7BF] tabular-nums pt-0.5">
            <span>
              Cakupan Dana:{' '}
              <strong className="text-[#E5C76B]">{mustahikStats.danaCoveragePct}%</strong>
            </span>
            <span>
              Cakupan Beras:{' '}
              <strong className="text-[#E5C76B]">{mustahikStats.berasCoveragePct}%</strong>
            </span>
          </div>
        </Card>

        {/* Tombol Aksi Cepat */}
        <div className="grid grid-cols-2 gap-2.5">
          <Button variant="gold" fullWidth onClick={() => router.visit('/zis/input')}>
            <PenSquare className="h-4 w-4" />
            <span>Input ZIS</span>
          </Button>
          <Button variant="outline" fullWidth onClick={() => router.visit('/zis/riwayat')}>
            <History className="h-4 w-4" />
            <span>Riwayat ({summary?.txCount ?? transactions.length})</span>
          </Button>
        </div>

        {/* Transaksi Terbaru */}
        <div className="pt-1 space-y-2">
          <div className="flex items-center justify-between">
            <h2 className="text-xs font-semibold uppercase tracking-[0.08em] text-[#B8C7BF]">
              Transaksi Terbaru
            </h2>
            <button
              type="button"
              onClick={() => router.visit('/zis/riwayat')}
              className="text-xs font-medium text-[#E5C76B] hover:underline cursor-pointer"
            >
              Lihat Semua
            </button>
          </div>

          <div className="space-y-2">
            {transactions.length === 0 ? (
              <Card className="p-4 text-center text-xs text-[#7F9A8E]">
                Belum ada transaksi ZIS pada masjid ini.
              </Card>
            ) : (
              transactions.map((tx) => (
                <Card
                  key={tx.id}
                  interactive
                  onClick={() => setSelectedReceipt(tx)}
                  className="p-3 flex items-center justify-between gap-3"
                >
                  <div className="min-w-0">
                    <div className="flex items-center gap-2">
                      <p className="truncate text-sm font-semibold text-[#F4F1E8]">
                        {tx.muzakkiName}
                      </p>
                      <Badge variant="emerald">{tx.paymentMethod}</Badge>
                    </div>
                    <p className="mt-1 text-[11px] text-[#B8C7BF] truncate">
                      {getCategoryLabel(tx.category)}
                      {tx.jiwaCount > 0 ? ` · ${tx.jiwaCount} Jiwa` : ''} ·{' '}
                      {formatShortDate(tx.createdAt)}
                    </p>
                  </div>

                  <div className="text-right shrink-0">
                    <p className="text-sm font-semibold text-[#E5C76B] tabular-nums">
                      {tx.totalUang > 0
                        ? formatRupiah(tx.totalUang)
                        : formatKg(tx.zakatBerasKg)}
                    </p>
                    <p className="mt-0.5 inline-flex items-center gap-1 text-[10px] font-mono text-[#7F9A8E]">
                      <ReceiptText className="h-3 w-3" />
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
