import React, { useMemo, useState } from 'react';
import { Head, router } from '@inertiajs/react';
import { Printer, ReceiptText, Search } from 'lucide-react';
import { ZisMobileLayout } from '../../Layouts/ZisMobileLayout';
import { ThermalReceipt58mm } from '../../Components/Zis/receipt/ThermalReceipt58mm';
import { Badge } from '../../Components/Zis/ui/Badge';
import { Card } from '../../Components/Zis/ui/Card';
import { Input } from '../../Components/Zis/ui/Input';
import { Modal } from '../../Components/Zis/ui/Modal';
import {
  formatKg,
  formatRupiah,
  formatShortDate,
  getCategoryLabel,
} from '../../Utils/zisFormat';

const FILTER_OPTIONS = [
  { id: 'all', label: 'Semua' },
  { id: 'fitrah_uang', label: 'Fitrah Uang' },
  { id: 'fitrah_beras', label: 'Fitrah Beras' },
  { id: 'infak_sedekah', label: 'Infak' },
  { id: 'fidyah', label: 'Fidyah' },
  { id: 'zakat_maal', label: 'Maal' },
];

export default function ReceiptScreen({
  masjid,
  masjids = [],
  transactions = [],
  filters = {},
}) {
  const [query, setQuery] = useState(filters.q ?? '');
  const [categoryFilter, setCategoryFilter] = useState(filters.category ?? 'all');
  const [modalState, setModalState] = useState(null);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    return transactions.filter((tx) => {
      if (categoryFilter !== 'all' && tx.category !== categoryFilter) return false;
      if (!q) return true;
      return (
        tx.muzakkiName.toLowerCase().includes(q) ||
        tx.receiptNo.toLowerCase().includes(q)
      );
    });
  }, [categoryFilter, query, transactions]);

  const filteredTotals = useMemo(() => {
    return filtered.reduce(
      (acc, tx) => {
        acc.totalUang += Number(tx.totalUang ?? 0);
        acc.totalBerasKg += Number(tx.zakatBerasKg ?? 0);
        return acc;
      },
      { totalUang: 0, totalBerasKg: 0 }
    );
  }, [filtered]);

  const handleOpenReceipt = (tx, options = { isReprint: false, autoPrint: false }) => {
    if (options.isReprint) {
      router.post(
        `/zis/transactions/${tx.id}/reprint`,
        {},
        { preserveScroll: true, preserveState: true }
      );
    }
    setModalState({
      transaction: tx,
      isReprint: Boolean(options.isReprint),
      autoPrint: Boolean(options.autoPrint),
    });
  };

  return (
    <ZisMobileLayout activeTab="riwayat" masjid={masjid} masjids={masjids}>
      <Head title={`Riwayat & Struk — ${masjid?.name ?? 'Posko ZIS'}`} />

      <div className="space-y-3.5">
        <div className="rounded-xl border border-[#E5D3A3] bg-[#FFFDF7] px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs tabular-nums">
          <span className="text-[#475569]">
            <strong className="font-semibold text-[#0F172A]">{filtered.length}</strong> transaksi
          </span>
          <span className="font-mono font-semibold text-[#059669]">
            {formatRupiah(filteredTotals.totalUang)}
            {filteredTotals.totalBerasKg > 0
              ? ` · ${formatKg(filteredTotals.totalBerasKg)}`
              : ''}
          </span>
        </div>

        <div className="relative">
          <Search className="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-[#64748B]" />
          <Input
            aria-label="Cari transaksi"
            placeholder="Cari nama muzakki atau nomor struk..."
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            className="pl-10"
          />
        </div>

        <div className="grid grid-cols-3 gap-1.5">
          {FILTER_OPTIONS.map((opt) => {
            const active = categoryFilter === opt.id;
            return (
              <button
                key={opt.id}
                type="button"
                onClick={() => setCategoryFilter(opt.id)}
                className={[
                  'rounded-xl py-2 px-2 text-[11px] font-medium border transition-colors cursor-pointer truncate',
                  active
                    ? 'bg-[#059669] border-[#047857] text-[#FFFFFF] font-semibold shadow-sm'
                    : 'bg-[#FFFFFF] border-[#E2E8F0] text-[#475569] hover:bg-[#ECFDF5] hover:border-[#059669]/40',
                ].join(' ')}
              >
                {opt.label}
              </button>
            );
          })}
        </div>

        <div className="space-y-3">
          {filtered.length === 0 ? (
            <Card className="p-6 text-center">
              <p className="text-sm font-medium text-[#475569]">Belum ada transaksi yang cocok.</p>
              <p className="mt-1 text-xs text-[#64748B]">
                Ubah kata kunci pencarian atau pilih kategori lain.
              </p>
            </Card>
          ) : (
            filtered.map((tx) => (
              <Card key={tx.id} className="overflow-hidden">
                <div className="p-3.5 space-y-2">
                  <div className="flex items-start justify-between gap-2">
                    <div className="min-w-0">
                      <p className="truncate text-sm font-semibold text-[#0F172A]">
                        {tx.muzakkiName}
                      </p>
                      <p className="mt-0.5 text-[11px] text-[#475569]">
                        {getCategoryLabel(tx.category)}
                        {tx.jiwaCount > 0 ? ` · ${tx.jiwaCount} Jiwa` : ''}
                      </p>
                    </div>
                    <div className="flex items-center gap-1.5 shrink-0">
                      <Badge variant="emerald">{tx.paymentMethod}</Badge>
                      <Badge variant="gold">{tx.status}</Badge>
                    </div>
                  </div>

                  <div className="flex items-center justify-between text-xs tabular-nums pt-1">
                    <span className="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#64748B]">
                      <ReceiptText className="h-3.5 w-3.5 text-[#D4AF37]" />
                      {tx.receiptNo} · {formatShortDate(tx.createdAt)}
                    </span>
                    <span className="font-bold text-[#059669]">
                      {tx.totalUang > 0
                        ? formatRupiah(tx.totalUang)
                        : formatKg(tx.zakatBerasKg)}
                    </span>
                  </div>
                </div>

                <div className="grid grid-cols-2 border-t border-[#E2E8F0] divide-x divide-[#E2E8F0] bg-[#F8FAFC]">
                  <button
                    type="button"
                    onClick={() => handleOpenReceipt(tx, { isReprint: false })}
                    className="py-2.5 px-3 inline-flex items-center justify-center gap-1.5 text-xs font-medium text-[#0F172A] hover:bg-[#ECFDF5] cursor-pointer transition-colors"
                  >
                    <ReceiptText className="h-3.5 w-3.5 text-[#059669]" />
                    <span>Lihat Struk</span>
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      handleOpenReceipt(tx, { isReprint: true, autoPrint: true })
                    }
                    className="py-2.5 px-3 inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-[#059669] hover:bg-[#ECFDF5] cursor-pointer transition-colors"
                  >
                    <Printer className="h-3.5 w-3.5" />
                    <span>Cetak Ulang</span>
                  </button>
                </div>
              </Card>
            ))
          )}
        </div>
      </div>

      <Modal
        open={Boolean(modalState)}
        onClose={() => setModalState(null)}
        title={modalState?.isReprint ? 'Cetak Ulang Struk' : 'Struk & Cetak Transaksi'}
        subtitle={
          modalState ? `${modalState.transaction.receiptNo} · 58mm Thermal` : undefined
        }
      >
        {modalState && (
          <ThermalReceipt58mm
            masjid={masjid}
            transaction={modalState.transaction}
            isReprint={modalState.isReprint}
            autoPrint={modalState.autoPrint}
          />
        )}
      </Modal>
    </ZisMobileLayout>
  );
}
