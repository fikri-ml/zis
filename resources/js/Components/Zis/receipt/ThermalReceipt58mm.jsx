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
      <div className="rounded-none bg-[#F7F5EE] text-[#18211D] border border-[#D4AF37]/70 p-4 font-mono text-xs leading-relaxed">
        <div className="text-center border-b border-dashed border-[#18211D]/40 pb-3">
          <p className="text-[13px] font-bold tracking-wider uppercase">
            {masjid.receiptConfig?.headerTitle || `PANITIA ZIS RAMADHAN ${masjid.hijriYear}`}
          </p>
          <p className="text-[11px] font-semibold uppercase mt-0.5">
            {masjid.receiptConfig?.headerSubtitle || masjid.name}
          </p>
          <p className="text-[10px] text-[#18211D]/80">{masjid.address}</p>
        </div>

        {isReprint && (
          <div className="border-b border-dashed border-[#18211D]/40 py-1.5 text-center">
            <span className="inline-block border border-[#18211D] px-2 py-0.5 text-[10px] font-bold tracking-widest uppercase">
              CETAK ULANG
            </span>
          </div>
        )}

        <div className="py-2.5 border-b border-dashed border-[#18211D]/40 space-y-0.5 text-[11px]">
          <div className="flex justify-between gap-2">
            <span>No. Struk</span>
            <span className="font-semibold">{transaction.receiptNo}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span>Tanggal</span>
            <span>{formatShortDate(transaction.createdAt)}</span>
          </div>
          <div className="flex justify-between gap-2">
            <span>Amil</span>
            <span className="truncate">{transaction.amilName}</span>
          </div>
        </div>

        <div className="py-2.5 border-b border-dashed border-[#18211D]/40 space-y-1">
          <p className="text-[10px] uppercase tracking-wider text-[#18211D]/70">Muzakki</p>
          <p className="font-bold text-[13px]">
            {transaction.muzakkiName}
            {transaction.jiwaCount > 0 ? ` (${transaction.jiwaCount} Jiwa)` : ''}
          </p>
          {transaction.phone !== '-' && (
            <p className="text-[11px] text-[#18211D]/80">HP: {transaction.phone}</p>
          )}
          <p className="text-[11px] text-[#18211D]/80">
            Jenis: {getCategoryLabel(transaction.category)}
          </p>
          <p className="text-[11px] text-[#18211D]/80">Bayar: {transaction.paymentMethod}</p>
        </div>

        <div className="py-2.5 border-b border-dashed border-[#18211D]/40 space-y-1.5 tabular-nums">
          {transaction.zakatUangAmount > 0 && (
            <div className="flex items-center justify-between gap-2">
              <span>{zakatItemLabel}</span>
              <span className="font-medium">{formatRupiah(transaction.zakatUangAmount)}</span>
            </div>
          )}
          {transaction.zakatBerasKg > 0 && (
            <div className="flex items-center justify-between gap-2">
              <span>Zakat Beras:</span>
              <span className="font-medium">{formatKg(transaction.zakatBerasKg)}</span>
            </div>
          )}
          {transaction.infakAmount > 0 && (
            <div className="flex items-center justify-between gap-2">
              <span>Infak / Sedekah:</span>
              <span className="font-medium">{formatRupiah(transaction.infakAmount)}</span>
            </div>
          )}
        </div>

        <div className="pt-2.5 flex items-center justify-between gap-2 tabular-nums">
          <div>
            <p className="text-[10px] uppercase tracking-wider text-[#18211D]/70">Total</p>
            <p className="text-base font-bold">
              {transaction.totalUang > 0
                ? formatRupiah(transaction.totalUang)
                : formatKg(transaction.zakatBerasKg)}
            </p>
            {transaction.totalUang > 0 && transaction.zakatBerasKg > 0 && (
              <p className="text-[11px] font-semibold">
                + {formatKg(transaction.zakatBerasKg)}
              </p>
            )}
          </div>
          <span className="rounded-none border border-[#18211D] px-2 py-0.5 text-[11px] font-bold tracking-widest">
            {transaction.status}
          </span>
        </div>

        <div className="mt-3 pt-2.5 border-t border-dashed border-[#18211D]/35 text-center text-[10px] text-[#18211D]/80 space-y-0.5">
          <p className="italic">
            &ldquo;
            {masjid.receiptConfig?.footerDua ||
              "Ajarakallahu fima a'thaita wa baraka laka fima abqaita wa ja'alahu laka thahuran."}
            &rdquo;
          </p>
          <p className="font-semibold pt-0.5">
            {masjid.receiptConfig?.footerNote || 'Jazakumullahu Khairan Katsiran'}
          </p>
        </div>
      </div>

      {/* Mode Cetak */}
      <div className="rounded-none border border-[#D4AF37]/30 bg-[#113B2E] p-2.5 space-y-1.5">
        <div className="flex items-center justify-between text-[10px] uppercase tracking-[0.08em] text-[#B8C7BF]">
          <span>Mode Adapter Cetak</span>
          <span className="font-mono text-[#E5C76B]">
            BT: {masjid.printer?.connected ? 'Terhubung' : 'Terputus'}
          </span>
        </div>
        <div className="grid grid-cols-3 border border-[#D4AF37]/30 bg-[#0B2B21]">
          {SIMULATE_OPTIONS.map((opt) => {
            const active = simulateMode === opt.id;
            return (
              <button
                key={opt.id}
                type="button"
                onClick={() => setSimulateMode(opt.id)}
                className={[
                  'rounded-none py-1.5 text-[11px] font-medium border-r last:border-r-0 border-[#D4AF37]/25 transition-colors cursor-pointer',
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
      </div>

      {/* Live Print Feedback Banner */}
      {feedback.status !== 'idle' && (
        <div
          role="status"
          className={[
            'rounded-none border px-3 py-2 text-xs flex items-start gap-2',
            feedback.status === 'success'
              ? 'border-[#3DD68C]/60 bg-[#0B2B21] text-[#B8F2D4]'
              : feedback.status === 'error'
                ? 'border-[#D9534F]/70 bg-[#2C1616] text-[#F2B8B5]'
                : 'border-[#D4AF37]/60 bg-[#113B2E] text-[#E5C76B]',
          ].join(' ')}
        >
          {feedback.status === 'success' ? (
            <Check className="h-4 w-4 shrink-0 mt-0.5 text-[#3DD68C]" />
          ) : feedback.status === 'error' ? (
            <AlertTriangle className="h-4 w-4 shrink-0 mt-0.5 text-[#D9534F]" />
          ) : (
            <Printer className="h-4 w-4 shrink-0 mt-0.5 text-[#D4AF37]" />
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
          <Smartphone className="h-4 w-4 text-[#D4AF37]" />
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
