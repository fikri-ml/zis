import React, { useEffect, useMemo, useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { Minus, Plus, Printer } from 'lucide-react';
import { ZisMobileLayout } from '../../Layouts/ZisMobileLayout';
import { ThermalReceipt58mm } from '../../Components/Zis/receipt/ThermalReceipt58mm';
import { Badge } from '../../Components/Zis/ui/Badge';
import { Button } from '../../Components/Zis/ui/Button';
import { Card } from '../../Components/Zis/ui/Card';
import { Input } from '../../Components/Zis/ui/Input';
import { Modal } from '../../Components/Zis/ui/Modal';
import { formatKg, formatRupiah } from '../../Utils/zisFormat';

const ZIS_CATEGORY_OPTIONS = [
  { id: 'fitrah_uang', label: 'Zakat Fitrah Uang', shortHint: 'Per jiwa (Rp)' },
  { id: 'fitrah_beras', label: 'Zakat Fitrah Beras', shortHint: 'Per jiwa (kg)' },
  { id: 'infak_sedekah', label: 'Infak / Sedekah', shortHint: 'Nominal bebas' },
  { id: 'fidyah', label: 'Fidyah', shortHint: 'Per hari' },
  { id: 'zakat_maal', label: 'Zakat Maal', shortHint: 'Harta / profesi' },
];

const PAYMENT_METHODS = ['Tunai', 'QRIS', 'Transfer'];
const JIWA_PRESETS = [1, 2, 3, 4, 5];
const OPTIONAL_INFAK_PRESETS = [0, 10000, 25000, 50000, 100000];
const MAIN_INFAK_PRESETS = [20000, 50000, 100000, 250000];
const MAAL_PRESETS = [250000, 500000, 1000000];

export default function QuickZisFormScreen({ masjid, masjids = [], rates }) {
  const { flash, errors } = usePage().props;
  const [muzakkiName, setMuzakkiName] = useState('');
  const [phone, setPhone] = useState('');
  const [category, setCategory] = useState('fitrah_uang');
  const [jiwaCount, setJiwaCount] = useState(4);
  const [fidyahDays, setFidyahDays] = useState(1);
  const [fidyahRate, setFidyahRate] = useState(rates?.fidyahPerHari ?? 45000);
  const [manualZakatMaal, setManualZakatMaal] = useState(250000);
  const [infakAmount, setInfakAmount] = useState(0);
  const [paymentMethod, setPaymentMethod] = useState('Tunai');
  const [submitting, setSubmitting] = useState(false);
  const [clientError, setClientError] = useState(null);
  const [receiptModalTx, setReceiptModalTx] = useState(null);

  useEffect(() => {
    if (flash?.lastTransaction) {
      setReceiptModalTx(flash.lastTransaction);
    }
  }, [flash?.lastTransaction]);

  const uangPerJiwa = rates?.fitrahUangPerJiwa ?? masjid?.tariff?.fitrahUangPerJiwa ?? 45000;
  const berasPerJiwa =
    rates?.fitrahBerasKgPerJiwa ?? masjid?.tariff?.fitrahBerasKgPerJiwa ?? 2.5;

  const isFitrah = category === 'fitrah_uang' || category === 'fitrah_beras';

  const handleSelectCategory = (nextCategory) => {
    setCategory(nextCategory);
    setClientError(null);
    if (nextCategory === 'infak_sedekah' && infakAmount === 0) {
      setInfakAmount(50000);
    } else if (nextCategory !== 'infak_sedekah' && category === 'infak_sedekah') {
      setInfakAmount(0);
    }
  };

  const calculated = useMemo(() => {
    const safeJiwa = Math.max(1, Number.isFinite(jiwaCount) ? Math.floor(jiwaCount) : 1);
    const safeDays = Math.max(1, Number.isFinite(fidyahDays) ? Math.floor(fidyahDays) : 1);
    const safeFidyahRate = Math.max(0, Number.isFinite(fidyahRate) ? fidyahRate : 0);
    const safeInfak = Math.max(0, Number.isFinite(infakAmount) ? infakAmount : 0);

    let zakatUangAmount = 0;
    let zakatBerasKg = 0;

    if (category === 'fitrah_uang') {
      zakatUangAmount = safeJiwa * uangPerJiwa;
    } else if (category === 'fitrah_beras') {
      zakatBerasKg = safeJiwa * berasPerJiwa;
    } else if (category === 'fidyah') {
      zakatUangAmount = safeDays * safeFidyahRate;
    } else if (category === 'zakat_maal') {
      zakatUangAmount = Math.max(0, Number.isFinite(manualZakatMaal) ? manualZakatMaal : 0);
    }

    return {
      safeJiwa: isFitrah ? safeJiwa : category === 'fidyah' ? safeDays : 0,
      zakatUangAmount,
      zakatBerasKg,
      infakAmount: safeInfak,
      totalUang: zakatUangAmount + safeInfak,
    };
  }, [
    berasPerJiwa,
    category,
    fidyahDays,
    fidyahRate,
    infakAmount,
    isFitrah,
    jiwaCount,
    manualZakatMaal,
    uangPerJiwa,
  ]);

  const handleSubmit = (e) => {
    e.preventDefault();
    const cleanName = muzakkiName.trim();
    if (!cleanName) {
      setClientError('Nama Muzakki wajib diisi.');
      return;
    }
    if (calculated.totalUang <= 0 && calculated.zakatBerasKg <= 0) {
      setClientError('Nominal atau jumlah beras tidak boleh nol.');
      return;
    }

    setClientError(null);
    setSubmitting(true);

    router.post(
      '/zis/transactions',
      {
        muzakkiName: cleanName,
        phone: phone.trim(),
        category,
        jiwaCount: calculated.safeJiwa,
        zakatUangAmount: calculated.zakatUangAmount,
        fidyahRate,
        infakAmount: calculated.infakAmount,
        paymentMethod,
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          setMuzakkiName('');
          setPhone('');
          setInfakAmount(category === 'infak_sedekah' ? 50000 : 0);
        },
        onFinish: () => setSubmitting(false),
      }
    );
  };

  const serverError = errors?.muzakkiName || errors?.totalUang || errors?.category;

  return (
    <ZisMobileLayout activeTab="input" masjid={masjid} masjids={masjids}>
      <Head title={`Input ZIS — ${masjid?.name ?? 'Posko ZIS'}`} />

      <form onSubmit={handleSubmit} className="space-y-3.5" noValidate>
        <Card className="p-4 space-y-3">
          <Input
            id="muzakki-name"
            label="Nama Muzakki"
            placeholder="Contoh: Muhammad Haris"
            value={muzakkiName}
            onChange={(e) => {
              setMuzakkiName(e.target.value);
              if (clientError) setClientError(null);
            }}
            required
          />

          <Input
            id="muzakki-phone"
            label="No. HP / WhatsApp"
            type="tel"
            placeholder="0812-3456-7890"
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
          />
        </Card>

        <Card className="p-4 space-y-2.5">
          <p className="text-[11px] font-medium uppercase tracking-[0.08em] text-[#B8C7BF]">
            Jenis ZIS
          </p>
          <div className="grid grid-cols-2 gap-2">
            {ZIS_CATEGORY_OPTIONS.map((opt, index) => {
              const active = category === opt.id;
              const isLastOdd = index === ZIS_CATEGORY_OPTIONS.length - 1;
              return (
                <button
                  key={opt.id}
                  type="button"
                  onClick={() => handleSelectCategory(opt.id)}
                  className={[
                    'rounded-none border px-3 py-2 text-left transition-colors cursor-pointer',
                    isLastOdd ? 'col-span-2' : '',
                    active
                      ? 'bg-[#D4AF37] text-[#0B2B21] border-[#E5C76B]'
                      : 'bg-[#113B2E] text-[#F4F1E8] border-[#D4AF37]/30 hover:bg-[#194537] hover:border-[#D4AF37]/60',
                  ].join(' ')}
                >
                  <p className="text-xs font-semibold">{opt.label}</p>
                  <p
                    className={[
                      'text-[10px] mt-0.5',
                      active ? 'text-[#0B2B21]/80 font-medium' : 'text-[#7F9A8E]',
                    ].join(' ')}
                  >
                    {opt.shortHint}
                  </p>
                </button>
              );
            })}
          </div>
        </Card>

        <Card className="p-4 space-y-3.5">
          {isFitrah && (
            <div className="space-y-2.5">
              <label
                htmlFor="jiwa-count"
                className="block text-[11px] font-medium uppercase tracking-[0.08em] text-[#B8C7BF]"
              >
                Jumlah Jiwa
              </label>

              <div className="grid grid-cols-[44px_1fr_44px] border border-[#D4AF37]/40 bg-[#113B2E]">
                <button
                  type="button"
                  aria-label="Kurangi jumlah jiwa"
                  onClick={() => setJiwaCount((v) => Math.max(1, v - 1))}
                  className="rounded-none flex items-center justify-center border-r border-[#D4AF37]/30 text-[#E5C76B] hover:bg-[#194537] cursor-pointer"
                >
                  <Minus className="h-4 w-4" />
                </button>
                <input
                  id="jiwa-count"
                  type="number"
                  min={1}
                  max={50}
                  value={jiwaCount}
                  onChange={(e) => setJiwaCount(Math.max(1, Number(e.target.value) || 1))}
                  className="w-full rounded-none bg-transparent py-2 text-center font-mono text-base font-semibold text-[#F4F1E8] tabular-nums focus:outline-none"
                />
                <button
                  type="button"
                  aria-label="Tambah jumlah jiwa"
                  onClick={() => setJiwaCount((v) => Math.min(50, v + 1))}
                  className="rounded-none flex items-center justify-center border-l border-[#D4AF37]/30 text-[#E5C76B] hover:bg-[#194537] cursor-pointer"
                >
                  <Plus className="h-4 w-4" />
                </button>
              </div>

              <div className="grid grid-cols-5 gap-1.5">
                {JIWA_PRESETS.map((preset) => (
                  <button
                    key={preset}
                    type="button"
                    onClick={() => setJiwaCount(preset)}
                    className={[
                      'rounded-none border py-1.5 text-xs font-mono tabular-nums cursor-pointer transition-colors',
                      jiwaCount === preset
                        ? 'bg-[#D4AF37]/20 border-[#E5C76B] text-[#E5C76B] font-semibold'
                        : 'bg-[#0B2B21] border-[#D4AF37]/25 text-[#B8C7BF] hover:border-[#D4AF37]/60',
                    ].join(' ')}
                  >
                    {preset} Jiwa
                  </button>
                ))}
              </div>

              <div className="rounded-none border border-[#D4AF37]/35 bg-[#0B2B21] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                <span className="text-[#B8C7BF]">
                  {category === 'fitrah_uang'
                    ? `${jiwaCount} × ${formatRupiah(uangPerJiwa)}`
                    : `${jiwaCount} × ${formatKg(berasPerJiwa)}`}
                </span>
                <span className="font-semibold text-[#E5C76B]">
                  ={' '}
                  {category === 'fitrah_uang'
                    ? formatRupiah(calculated.zakatUangAmount)
                    : formatKg(calculated.zakatBerasKg)}
                </span>
              </div>
            </div>
          )}

          {category === 'fidyah' && (
            <div className="space-y-3">
              <div className="grid grid-cols-2 gap-2.5">
                <Input
                  id="fidyah-days"
                  label="Jumlah Hari"
                  type="number"
                  min={1}
                  max={90}
                  value={fidyahDays}
                  onChange={(e) => setFidyahDays(Math.max(1, Number(e.target.value) || 1))}
                />
                <Input
                  id="fidyah-rate"
                  label="Tarif / Hari (Rp)"
                  type="number"
                  min={0}
                  step={5000}
                  value={fidyahRate}
                  onChange={(e) => setFidyahRate(Math.max(0, Number(e.target.value) || 0))}
                />
              </div>

              <div className="rounded-none border border-[#D4AF37]/35 bg-[#0B2B21] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                <span className="text-[#B8C7BF]">
                  {fidyahDays} hari × {formatRupiah(fidyahRate)}
                </span>
                <span className="font-semibold text-[#E5C76B]">
                  = {formatRupiah(calculated.zakatUangAmount)}
                </span>
              </div>
            </div>
          )}

          {category === 'zakat_maal' && (
            <div className="space-y-2">
              <Input
                id="zakat-maal-amount"
                label="Nominal Zakat Maal (Rp)"
                type="number"
                min={0}
                step={10000}
                value={manualZakatMaal}
                onChange={(e) =>
                  setManualZakatMaal(Math.max(0, Number(e.target.value) || 0))
                }
              />
              <div className="grid grid-cols-3 gap-1.5">
                {MAAL_PRESETS.map((amount) => (
                  <button
                    key={amount}
                    type="button"
                    onClick={() => setManualZakatMaal(amount)}
                    className={[
                      'rounded-none border py-1.5 text-[11px] font-mono tabular-nums cursor-pointer transition-colors',
                      manualZakatMaal === amount
                        ? 'bg-[#D4AF37]/20 border-[#E5C76B] text-[#E5C76B] font-semibold'
                        : 'bg-[#0B2B21] border-[#D4AF37]/25 text-[#B8C7BF] hover:border-[#D4AF37]/60',
                    ].join(' ')}
                  >
                    {formatRupiah(amount)}
                  </button>
                ))}
              </div>
            </div>
          )}

          <div className="space-y-2 pt-1 border-t border-[#D4AF37]/20">
            <Input
              id="infak-amount"
              label={
                category === 'infak_sedekah'
                  ? 'Nominal Infak / Sedekah (Rp)'
                  : 'Infak Sukarela (Opsional · Rp)'
              }
              type="number"
              min={0}
              step={5000}
              value={infakAmount}
              onChange={(e) => setInfakAmount(Math.max(0, Number(e.target.value) || 0))}
            />

            <div
              className={[
                'grid gap-1.5',
                category === 'infak_sedekah' ? 'grid-cols-4' : 'grid-cols-5',
              ].join(' ')}
            >
              {(category === 'infak_sedekah'
                ? MAIN_INFAK_PRESETS
                : OPTIONAL_INFAK_PRESETS
              ).map((amount) => (
                <button
                  key={amount}
                  type="button"
                  onClick={() => setInfakAmount(amount)}
                  className={[
                    'rounded-none border py-1.5 px-1 text-[10px] font-mono tabular-nums cursor-pointer transition-colors truncate',
                    infakAmount === amount
                      ? 'bg-[#D4AF37]/20 border-[#E5C76B] text-[#E5C76B] font-semibold'
                      : 'bg-[#0B2B21] border-[#D4AF37]/25 text-[#B8C7BF] hover:border-[#D4AF37]/60',
                  ].join(' ')}
                >
                  {amount === 0 ? 'Rp 0' : `${amount / 1000}rb`}
                </button>
              ))}
            </div>
          </div>
        </Card>

        <Card className="p-4 space-y-2">
          <p className="text-[11px] font-medium uppercase tracking-[0.08em] text-[#B8C7BF]">
            Metode Bayar
          </p>
          <div className="grid grid-cols-3 border border-[#D4AF37]/35 bg-[#113B2E]">
            {PAYMENT_METHODS.map((method) => {
              const active = paymentMethod === method;
              return (
                <button
                  key={method}
                  type="button"
                  onClick={() => setPaymentMethod(method)}
                  className={[
                    'rounded-none py-2.5 text-xs font-semibold border-r last:border-r-0 border-[#D4AF37]/25 transition-colors cursor-pointer',
                    active
                      ? 'bg-[#D4AF37] text-[#0B2B21]'
                      : 'text-[#B8C7BF] hover:bg-[#194537]',
                  ].join(' ')}
                >
                  {method}
                </button>
              );
            })}
          </div>
        </Card>

        <Card accent className="p-4 bg-[#113B2E] space-y-2">
          <div className="flex items-center justify-between text-xs text-[#B8C7BF]">
            <span>Ringkasan Setoran</span>
            <div className="flex items-center gap-1.5">
              <Badge variant="emerald">{paymentMethod}</Badge>
              <Badge variant="gold">LUNAS</Badge>
            </div>
          </div>

          <div className="border-t border-[#D4AF37]/35 pt-2 flex items-baseline justify-between gap-2 tabular-nums">
            <span className="text-xs font-semibold uppercase tracking-wider text-[#B8C7BF]">
              TOTAL BAYAR
            </span>
            <div className="text-right">
              <p className="text-2xl font-bold text-[#E5C76B]">
                {calculated.totalUang > 0
                  ? formatRupiah(calculated.totalUang)
                  : formatKg(calculated.zakatBerasKg)}
              </p>
              {calculated.totalUang > 0 && calculated.zakatBerasKg > 0 && (
                <p className="text-xs font-semibold text-[#F4F1E8]">
                  + {formatKg(calculated.zakatBerasKg)}
                </p>
              )}
            </div>
          </div>
        </Card>

        {(clientError || serverError) && (
          <div
            role="alert"
            className="rounded-none border border-[#D9534F]/70 bg-[#2C1616] px-3 py-2 text-xs text-[#F2B8B5]"
          >
            {clientError || serverError}
          </div>
        )}

        <Button type="submit" variant="gold" fullWidth disabled={submitting}>
          <Printer className="h-4 w-4" />
          <span>
            {submitting ? 'Menyimpan...' : 'Simpan & Cetak Struk (58mm)'}
          </span>
        </Button>
      </form>

      <Modal
        open={Boolean(receiptModalTx)}
        onClose={() => setReceiptModalTx(null)}
        title="Struk & Cetak Transaksi"
        subtitle={receiptModalTx ? `${receiptModalTx.receiptNo} · 58mm Thermal` : undefined}
      >
        {receiptModalTx && (
          <ThermalReceipt58mm masjid={masjid} transaction={receiptModalTx} />
        )}
      </Modal>
    </ZisMobileLayout>
  );
}
