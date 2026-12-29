import React, { useCallback, useEffect, useState } from 'react';
import {
  AlertTriangle,
  Check,
  ExternalLink,
  MessageSquare,
  Printer,
  Smartphone,
} from 'lucide-react';
import {
  buildWhatsAppReceiptUrl,
  printRawBtFallback,
  printWebBluetooth,
} from '../../../Services/printAdapter';
import { formatKg, formatRupiah, formatShortDate, getCategoryLabel } from '../../../Utils/zisFormat';
import { Button } from '../ui/Button';

const SIMULATE_OPTIONS = [
  { id: 'auto', label: 'Auto' },
  { id: 'success', label: 'Sukses' },
  { id: 'failure', label: 'Gagal' },
];

export function ThermalReceipt58mm({
  masjid,
  transaction,
  isReprint = false,
  autoPrint = false,
}) {
  const [simulateMode, setSimulateMode] = useState('auto');
  const [feedback, setFeedback] = useState({ status: 'idle', message: '' });
  const [waFeedback, setWaFeedback] = useState(null);

  const handleBluetoothPrint = useCallback(async () => {
    setFeedback({
      status: 'printing',
      message: `Mengirim ke ${masjid.printer?.deviceName} (${masjid.printer?.paperWidthMm ?? 58}mm)...`,
    });

    const result = await printWebBluetooth(masjid, transaction, {
      simulateMode,
      isReprint,
    });

    setFeedback({
      status: result.ok ? 'success' : 'error',
      message: result.message,
    });
  }, [isReprint, masjid, simulateMode, transaction]);

  useEffect(() => {
    if (!autoPrint) return;
    let active = true;
    const run = async () => {
      setFeedback({
        status: 'printing',
        message: `Cetak ulang ke ${masjid.printer?.deviceName}...`,
      });
      const result = await printWebBluetooth(masjid, transaction, {
        simulateMode: 'auto',
        isReprint,
      });
      if (!active) return;
      setFeedback({
        status: result.ok ? 'success' : 'error',
        message: result.message,
      });
    };
    void run();
    return () => {
      active = false;
    };
  }, [autoPrint, isReprint, masjid, transaction]);

  const handleRawBtPrint = async () => {
    setFeedback({
      status: 'printing',
      message: 'Menyiapkan payload ESC/POS untuk RawBT...',
    });

    const result = await printRawBtFallback(masjid, transaction, {
      simulateMode,
      isReprint,
    });

    setFeedback({
      status: result.ok ? 'success' : 'error',
      message: result.message,
    });
  };

  const handleWhatsApp = () => {
    const { url, message } = buildWhatsAppReceiptUrl(masjid, transaction);
    if (navigator.clipboard) {
      navigator.clipboard.writeText(message).catch(() => {});
    }
    window.open(url, '_blank', 'noopener,noreferrer');
    setWaFeedback('Link WhatsApp dibuka & teks kuitansi disalin');
    window.setTimeout(() => setWaFeedback(null), 2500);
  };

  const zakatItemLabel =
    transaction.category === 'zakat_maal'
      ? 'Zakat Maal:'
      : transaction.category === 'fidyah'
        ? 'Fidyah:'
        : 'Zakat Fitrah:';

  return (
    <div className="space-y-3">
      {/* 58mm Thermal Paper Preview */}
      <div className="rounded-xl bg-[#FFFDF8] text-[#1E293B] border border-[#E5D3A3] shadow-sm p-4 font-mono text-xs leading-relaxed">
        <div className="text-center border-b border-dashed border-[#CBD5E1] pb-3">
          <p className="text-[13px] font-bold tracking-wider uppercase text-[#065F46]">
            {masjid.receiptConfig?.headerTitle || `PANITIA ZIS RAMADHAN ${masjid.hijriYear}`}
          </p>
          <p className="text-[11px] font-semibold uppercase mt-0.5 text-[#0F172A]">
            {masjid.receiptConfig?.headerSubtitle || masjid.name}
          </p>
          <p className="text-[10px] text-[#64748B]">{masjid.address}</p>
        </div>

        {isReprint && (
          <div className="border-b border-dashed border-[#CBD5E1] py-1.5 text-center">
            <span className="inline-block rounded border border-[#1E293B] px-2 py-0.5 text-[10px] font-bold tracking-widest uppercase">
              CETAK ULANG
            </span>
          </div>
        )}

        <div className="py-2.5 border-b border-dashed border-[#CBD5E1] space-y-0.5 text-[11px]">
          <div className="flex justify-between gap-2">
            <span className="text-[#64748B]">No. Struk</span>
            <span className="font-semibold text-[#0F172A]">{transaction.receiptNo}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span className="text-[#64748B]">Tanggal</span>
            <span>{formatShortDate(transaction.createdAt)}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span className="text-[#64748B]">Amil</span>
            <span className="truncate">{transaction.amilName}</span>
          </div>
        </div>

        <div className="py-2.5 border-b border-dashed border-[#CBD5E1] space-y-1">
          <p className="text-[10px] uppercase tracking-wider text-[#64748B]">Muzakki</p>
          <p className="font-bold text-[13px] text-[#0F172A]">
            {transaction.muzakkiName}
            {transaction.jiwaCount > 0 ? ` (${transaction.jiwaCount} Jiwa)` : ''}
          </p>
          {transaction.phone !== '-' && (
            <p className="text-[11px] text-[#475569]">HP: {transaction.phone}</p>
          )}
          <p className="text-[11px] text-[#475569]">
            Jenis: {getCategoryLabel(transaction.category)}
          </p>
          <p className="text-[11px] text-[#475569]">Bayar: {transaction.paymentMethod}</p>
        </div>

        <div className="py-2.5 border-b border-dashed border-[#CBD5E1] space-y-1.5 tabular-nums">
          {Array.isArray(transaction.items) && transaction.items.length > 0 ? (
            transaction.items.map((item) => (
              <div key={item.id} className="space-y-0.5">
                <div className="flex items-center justify-between gap-2">
                  <span>{item.label}:</span>
                  <span className="font-semibold text-[#0F172A]">
                    {item.uangAmount > 0
                      ? formatRupiah(item.uangAmount)
                      : formatKg(item.berasKg)}
                  </span>
                </div>
                {item.note && (
                  <p className="text-[10px] text-[#64748B]">Catatan: {item.note}</p>
                )}
              </div>
            ))
          ) : (
            <>
              {transaction.zakatUangAmount > 0 && (
                <div className="flex items-center justify-between gap-2">
                  <span>{zakatItemLabel}</span>
                  <span className="font-semibold text-[#0F172A]">
                    {formatRupiah(transaction.zakatUangAmount)}
                  </span>
                </div>
              )}
              {transaction.zakatBerasKg > 0 && (
                <div className="flex items-center justify-between gap-2">
                  <span>Zakat Beras:</span>
                  <span className="font-semibold text-[#0F172A]">
                    {formatKg(transaction.zakatBerasKg)}
                  </span>
                </div>
              )}
              {transaction.infakAmount > 0 && (
                <div className="flex items-center justify-between gap-2">
                  <span>Infak / Sedekah:</span>
                  <span className="font-semibold text-[#0F172A]">
                    {formatRupiah(transaction.infakAmount)}
                  </span>
                </div>
              )}
            </>
          )}
        </div>

        <div className="pt-2.5 flex items-center justify-between gap-2 tabular-nums">
          <div>
            <p className="text-[10px] uppercase tracking-wider text-[#64748B]">Total</p>
            <p className="text-base font-bold text-[#065F46]">
              {transaction.totalUang > 0
                ? formatRupiah(transaction.totalUang)
                : formatKg(transaction.zakatBerasKg)}
            </p>
            {transaction.totalUang > 0 && transaction.zakatBerasKg > 0 && (
              <p className="text-[11px] font-semibold text-[#D97706]">
                + {formatKg(transaction.zakatBerasKg)}
              </p>
            )}
          </div>
          <span className="rounded-md border border-[#059669] bg-[#ECFDF5] px-2.5 py-0.5 text-[11px] font-bold tracking-widest text-[#059669]">
            {transaction.status}
          </span>
        </div>

        <div className="mt-3 pt-2.5 border-t border-dashed border-[#CBD5E1] text-center text-[10px] text-[#64748B] space-y-0.5">
          <p className="italic">
            &ldquo;
            {masjid.receiptConfig?.footerDua ||
              "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran."}
            &rdquo;
          </p>
          <p className="font-semibold text-[#0F172A] pt-0.5">
            {masjid.receiptConfig?.footerNote || 'Jazakumullahu Khairan Katsiran'}
          </p>
        </div>
      </div>

      {/* Mode Cetak */}
      <div className="rounded-xl border border-[#E2E8F0] bg-[#F8FAFC] p-3 space-y-2">
        <div className="flex items-center justify-between text-[10px] font-semibold uppercase tracking-[0.06em] text-[#475569]">
          <span>Mode Adapter Cetak</span>
          <span className="font-mono text-[#059669]">
            BT: {masjid.printer?.connected ? 'Terhubung' : 'Terputus'}
          </span>
        </div>
        <div className="grid grid-cols-3 rounded-lg border border-[#E2E8F0] bg-[#FFFFFF] p-0.5 gap-0.5">
          {SIMULATE_OPTIONS.map((opt) => {
            const active = simulateMode === opt.id;
            return (
              <button
                key={opt.id}
                type="button"
                onClick={() => setSimulateMode(opt.id)}
                className={[
                  'rounded-md py-1.5 text-[11px] font-medium transition-colors cursor-pointer',
                  active
                    ? 'bg-[#059669] text-[#FFFFFF] font-semibold'
                    : 'text-[#475569] hover:bg-[#F1F5F9]',
                ].join(' ')}
              >
                {opt.label}
              </button>
            );
          })}
        </div>
      </div>

      {/* Live Print Feedback Banner */}
      {feedback.status !== 'idle' && (
        <div
          role="status"
          className={[
            'rounded-xl border px-3 py-2 text-xs flex items-start gap-2',
            feedback.status === 'success'
              ? 'border-[#A7F3D0] bg-[#ECFDF5] text-[#065F46]'
              : feedback.status === 'error'
                ? 'border-[#FECACA] bg-[#FEF2F2] text-[#B91C1C]'
                : 'border-[#FDE68A] bg-[#FFFBEB] text-[#B45309]',
          ].join(' ')}
        >
          {feedback.status === 'success' ? (
            <Check className="h-4 w-4 shrink-0 mt-0.5 text-[#059669]" />
          ) : feedback.status === 'error' ? (
            <AlertTriangle className="h-4 w-4 shrink-0 mt-0.5 text-[#DC2626]" />
          ) : (
            <Printer className="h-4 w-4 shrink-0 mt-0.5 text-[#D97706]" />
          )}
          <span>{feedback.message}</span>
        </div>
      )}

      <div className="space-y-2">
        <Button
          variant="gold"
          fullWidth
          onClick={handleBluetoothPrint}
          disabled={feedback.status === 'printing'}
        >
          <Printer className="h-4 w-4" />
          <span>
            {isReprint ? 'Cetak Ulang Bluetooth (58mm)' : 'Cetak Struk Bluetooth (58mm)'}
          </span>
        </Button>

        <Button
          variant="surface"
          fullWidth
          onClick={handleRawBtPrint}
          disabled={feedback.status === 'printing'}
        >
          <Smartphone className="h-4 w-4 text-[#059669]" />
          <span>Cetak via RawBT Fallback</span>
        </Button>

        <Button variant="outline" fullWidth onClick={handleWhatsApp}>
          <MessageSquare className="h-4 w-4" />
          <span>{waFeedback ?? 'Kirim Kuitansi WhatsApp'}</span>
          <ExternalLink className="h-3.5 w-3.5" />
        </Button>
      </div>
    </div>
  );
}
