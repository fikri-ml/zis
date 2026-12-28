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
        <div className="rounded-none border border-[#D4AF37]/30 bg-[#113B2E] px-3 py-2 flex items-center justify-between gap-2 text-[11px] tabular-nums">
          <span className="text-[#B8C7BF]">
            <strong className="text-[#F4F1E8]">{filtered.length}</strong> transaksi
          </span>
          <span className="font-mono font-medium text-[#E5C76B]">
            {formatRupiah(filteredTotals.totalUang)}
            {filteredTotals.totalBerasKg > 0
              ? ` · ${formatKg(filteredTotals.totalBerasKg)}`
              : ''}
          </span>
        </div>

        <div className="relative">
          <Search className="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#7F9A8E]" />
          <Input
            aria-label="Cari transaksi"
            placeholder="Cari nama muzakki atau nomor struk..."
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            className="pl-9"
          />
        </div>

        <div className="grid grid-cols-3 border-t border-l border-[#D4AF37]/30 bg-[#113B2E]">
          {FILTER_OPTIONS.map((opt) => {
            const active = categoryFilter === opt.id;
            return (
              <button
                key={opt.id}
                type="button"
                onClick={() => setCategoryFilter(opt.id)}
                className={[
                  'rounded-none py-2 px-1 text-[11px] font-medium border-r border-b border-[#D4AF37]/25 transition-colors cursor-pointer truncate',
                  active
                    ? 'bg-[#D4AF37] text-[#0B2B21] font-semibold'
                    : 'text-[#B8C7BF] hover:bg-[#14382C]',
                ].join(' ')}
              >
                {opt.label}
              </button>
            );
          })}
        </div>

        <div className="space-y-2.5">
          {filtered.length === 0 ? (
            <Card className="p-6 text-center">
              <p className="text-sm text-[#B8C7BF]">Belum ada transaksi yang cocok.</p>
              <p className="mt-1 text-xs text-[#7F9A8E]">
                Ubah kata kunci pencarian atau pilih kategori lain.
              </p>
            </Card>
          ) : (
            filtered.map((tx) => (
              <Card key={tx.id} className="overflow-hidden">
                <div className="p-3.5 space-y-2">
                  <div className="flex items-start justify-between gap-2">
                    <div className="min-w-0">
                      <p className="truncate text-sm font-semibold text-[#F4F1E8]">
                        {tx.muzakkiName}
                      </p>
                      <p className="mt-0.5 text-[11px] text-[#B8C7BF]">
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
                    <span className="inline-flex items-center gap-1.5 font-mono text-[11px] text-[#7F9A8E]">
                      <ReceiptText className="h-3.5 w-3.5 text-[#D4AF37]" />
                      {tx.receiptNo} · {formatShortDate(tx.createdAt)}
                    </span>
                    <span className="font-semibold text-[#E5C76B]">
                      {tx.totalUang > 0
                        ? formatRupiah(tx.totalUang)
                        : formatKg(tx.zakatBerasKg)}
                    </span>
                  </div>
                </div>

                <div className="grid grid-cols-2 border-t border-[#D4AF37]/25 divide-x divide-[#D4AF37]/25 bg-[#113B2E]">
                  <button
                    type="button"
                    onClick={() => handleOpenReceipt(tx, { isReprint: false })}
                    className="rounded-none py-2 px-3 inline-flex items-center justify-center gap-1.5 text-[11px] font-medium text-[#F4F1E8] hover:bg-[#194537] cursor-pointer transition-colors"
                  >
                    <ReceiptText className="h-3.5 w-3.5 text-[#D4AF37]" />
                    <span>Lihat Struk</span>
                  </button>
                  <button
                    type="button"
                    onClick={() =>
                      handleOpenReceipt(tx, { isReprint: true, autoPrint: true })
                    }
                    className="rounded-none py-2 px-3 inline-flex items-center justify-center gap-1.5 text-[11px] font-semibold text-[#E5C76B] hover:bg-[#194537] cursor-pointer transition-colors"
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
