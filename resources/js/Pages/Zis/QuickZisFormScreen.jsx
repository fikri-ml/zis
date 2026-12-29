import React, { useEffect, useMemo, useState } from 'react';
import { Head, Link, router, usePage } from '@inertiajs/react';
import { Check, Minus, Plus, Printer, X } from 'lucide-react';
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
const INFAK_PRESETS = [10000, 25000, 50000, 100000];
const MAAL_PRESETS = [250000, 500000, 1000000];

export default function QuickZisFormScreen({ masjid, masjids = [], rates }) {
  const { flash, errors } = usePage().props;
  const [muzakkiName, setMuzakkiName] = useState('');
  const [phone, setPhone] = useState('');
  const [selectedCategories, setSelectedCategories] = useState(['fitrah_uang']);

  // State per jenis ZIS agar tidak saling menimpa saat multi-select
  const [fitrahUangJiwa, setFitrahUangJiwa] = useState(4);
  const [fitrahBerasJiwa, setFitrahBerasJiwa] = useState(4);
  const [fidyahDays, setFidyahDays] = useState(1);
  const [fidyahRate, setFidyahRate] = useState(rates?.fidyahPerHari ?? 45000);
  const [infakAmount, setInfakAmount] = useState(50000);
  const [zakatMaalAmount, setZakatMaalAmount] = useState(250000);
  const [zakatMaalNote, setZakatMaalNote] = useState('');

  const [paymentMethod, setPaymentMethod] = useState('Tunai');
  const [submitting, setSubmitting] = useState(false);
  const [clientError, setClientError] = useState(null);
  const [receiptModalTx, setReceiptModalTx] = useState(null);

  useEffect(() => {
    if (flash?.lastTransaction && !submitting) {
      setReceiptModalTx(flash.lastTransaction);
    }
  }, [flash?.lastTransaction, submitting]);

  const uangPerJiwa = rates?.fitrahUangPerJiwa ?? masjid?.tariff?.fitrahUangPerJiwa ?? 45000;
  const berasPerJiwa =
    rates?.fitrahBerasKgPerJiwa ?? masjid?.tariff?.fitrahBerasKgPerJiwa ?? 2.5;

  const toggleCategory = (id) => {
    setClientError(null);
    setSelectedCategories((prev) => {
      if (prev.includes(id)) {
        return prev.filter((item) => item !== id);
      }
      const nextSet = new Set([...prev, id]);
      return ZIS_CATEGORY_OPTIONS.map((opt) => opt.id).filter((optId) => nextSet.has(optId));
    });
  };

  const calculated = useMemo(() => {
    const safeUangJiwa = Math.max(1, Number.isFinite(fitrahUangJiwa) ? Math.floor(fitrahUangJiwa) : 1);
    const safeBerasJiwa = Math.max(1, Number.isFinite(fitrahBerasJiwa) ? Math.floor(fitrahBerasJiwa) : 1);
    const safeDays = Math.max(1, Number.isFinite(fidyahDays) ? Math.floor(fidyahDays) : 1);
    const safeFidyahRate = Math.max(0, Number.isFinite(fidyahRate) ? fidyahRate : 0);
    const safeInfak = Math.max(0, Number.isFinite(infakAmount) ? infakAmount : 0);
    const safeMaal = Math.max(0, Number.isFinite(zakatMaalAmount) ? zakatMaalAmount : 0);

    const fitrahUangSubtotal = safeUangJiwa * uangPerJiwa;
    const fitrahBerasSubtotal = Math.round(safeBerasJiwa * berasPerJiwa * 100) / 100;
    const fidyahSubtotal = safeDays * safeFidyahRate;

    const items = [];
    for (const catId of selectedCategories) {
      if (catId === 'fitrah_uang') {
        items.push({
          id: 'fitrah_uang',
          label: 'Zakat Fitrah Uang',
          detail: `${safeUangJiwa} Jiwa × ${formatRupiah(uangPerJiwa)}`,
          jiwaCount: safeUangJiwa,
          uangAmount: fitrahUangSubtotal,
          berasKg: 0,
        });
      } else if (catId === 'fitrah_beras') {
        items.push({
          id: 'fitrah_beras',
          label: 'Zakat Fitrah Beras',
          detail: `${safeBerasJiwa} Jiwa × ${formatKg(berasPerJiwa)}`,
          jiwaCount: safeBerasJiwa,
          uangAmount: 0,
          berasKg: fitrahBerasSubtotal,
        });
      } else if (catId === 'fidyah') {
        items.push({
          id: 'fidyah',
          label: 'Fidyah',
          detail: `${safeDays} hari × ${formatRupiah(safeFidyahRate)}`,
          jiwaCount: safeDays,
          uangAmount: fidyahSubtotal,
          berasKg: 0,
        });
      } else if (catId === 'infak_sedekah') {
        items.push({
          id: 'infak_sedekah',
          label: 'Infak / Sedekah',
          detail: 'Nominal bebas',
          jiwaCount: 0,
          uangAmount: safeInfak,
          berasKg: 0,
        });
      } else if (catId === 'zakat_maal') {
        items.push({
          id: 'zakat_maal',
          label: 'Zakat Maal',
          detail: zakatMaalNote.trim() || 'Harta / profesi',
          note: zakatMaalNote.trim(),
          jiwaCount: 0,
          uangAmount: safeMaal,
          berasKg: 0,
        });
      }
    }

    const totalUang = items.reduce((sum, item) => sum + item.uangAmount, 0);
    const totalBerasKg =
      Math.round(items.reduce((sum, item) => sum + item.berasKg, 0) * 100) / 100;

    return {
      safeUangJiwa,
      safeBerasJiwa,
      safeDays,
      safeFidyahRate,
      safeInfak,
      safeMaal,
      fitrahUangSubtotal,
      fitrahBerasSubtotal,
      fidyahSubtotal,
      items,
      totalUang,
      totalBerasKg,
    };
  }, [
    berasPerJiwa,
    fidyahDays,
    fidyahRate,
    fitrahBerasJiwa,
    fitrahUangJiwa,
    infakAmount,
    selectedCategories,
    uangPerJiwa,
    zakatMaalAmount,
    zakatMaalNote,
  ]);

  const buildPayloadForItem = (item, cleanName, cleanPhone) => {
    const base = {
      muzakkiName: cleanName,
      phone: cleanPhone,
      category: item.id,
      jiwaCount: item.jiwaCount,
      zakatUangAmount: 0,
      fidyahRate: calculated.safeFidyahRate,
      infakAmount: 0,
      paymentMethod,
    };

    if (item.id === 'infak_sedekah') {
      base.infakAmount = item.uangAmount;
    } else if (item.id === 'zakat_maal') {
      base.zakatUangAmount = item.uangAmount;
    } else if (item.id === 'fitrah_uang' || item.id === 'fidyah') {
      base.zakatUangAmount = item.uangAmount;
    }

    return base;
  };

  const postTransactionPromise = (payload) =>
    new Promise((resolve, reject) => {
      router.post('/zis/transactions', payload, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: (page) => resolve(page?.props?.flash?.lastTransaction ?? null),
        onError: (errBag) => {
          const msg =
            errBag?.muzakkiName ||
            errBag?.totalUang ||
            errBag?.category ||
            'Gagal menyimpan transaksi ZIS.';
          reject(new Error(msg));
        },
      });
    });

  const handleSubmit = async (e) => {
    e.preventDefault();
    const cleanName = muzakkiName.trim();
    const cleanPhone = phone.trim();

    if (!cleanName) {
      setClientError('Nama Muzakki wajib diisi.');
      return;
    }
    if (selectedCategories.length === 0) {
      setClientError('Pilih minimal satu jenis ZIS terlebih dahulu.');
      return;
    }

    const zeroItem = calculated.items.find(
      (item) => item.uangAmount <= 0 && item.berasKg <= 0
    );
    if (zeroItem) {
      setClientError(`Nominal atau jumlah untuk "${zeroItem.label}" tidak boleh nol.`);
      return;
    }

    if (calculated.totalUang <= 0 && calculated.totalBerasKg <= 0) {
      setClientError('Total nominal atau jumlah beras tidak boleh nol.');
      return;
    }

    setClientError(null);
    setSubmitting(true);

    try {
      const savedTransactions = [];
      for (const item of calculated.items) {
        const payload = buildPayloadForItem(item, cleanName, cleanPhone);
        const saved = await postTransactionPromise(payload);
        if (saved) savedTransactions.push(saved);
      }

      setMuzakkiName('');
      setPhone('');
      setZakatMaalNote('');

      if (calculated.items.length === 1 && savedTransactions[0]) {
        setReceiptModalTx(savedTransactions[0]);
      } else {
        const firstTx = savedTransactions[0];
        const receiptNos = savedTransactions.map((t) => t.receiptNo).filter(Boolean);
        setReceiptModalTx({
          id: firstTx?.id ?? `multi-${Date.now()}`,
          receiptNo:
            receiptNos.length > 0
              ? receiptNos.join(', ')
              : `ZIS-MULTI-${Date.now().toString().slice(-5)}`,
          muzakkiName: cleanName,
          phone: cleanPhone || '-',
          category: calculated.items.map((i) => i.id).join(', '),
          jiwaCount: calculated.items.reduce((acc, i) => acc + (i.jiwaCount || 0), 0),
          zakatUangAmount: calculated.totalUang,
          zakatBerasKg: calculated.totalBerasKg,
          infakAmount: 0,
          totalUang: calculated.totalUang,
          paymentMethod,
          status: 'LUNAS',
          amilName: firstTx?.amilName ?? masjid?.amilName ?? 'Amil ZIS',
          createdAt: firstTx?.createdAt ?? new Date().toISOString(),
          items: calculated.items,
        });
      }
    } catch (err) {
      setClientError(err?.message || 'Terjadi kesalahan saat menyimpan transaksi.');
    } finally {
      setSubmitting(false);
    }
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

        {/* Multi-Select Jenis ZIS */}
        <Card className="p-4 space-y-2.5">
          <div className="flex items-center justify-between gap-2">
            <p className="text-xs font-semibold text-[#334155]">
              Jenis ZIS <span className="font-normal text-[#64748B]">(Bisa pilih lebih dari satu)</span>
            </p>
            <Badge variant={selectedCategories.length > 0 ? 'emerald' : 'danger'}>
              {selectedCategories.length} dipilih
            </Badge>
          </div>

          <div className="grid grid-cols-2 gap-2">
            {ZIS_CATEGORY_OPTIONS.map((opt, index) => {
              const active = selectedCategories.includes(opt.id);
              const isLastOdd = index === ZIS_CATEGORY_OPTIONS.length - 1;
              return (
                <button
                  key={opt.id}
                  type="button"
                  aria-pressed={active}
                  onClick={() => toggleCategory(opt.id)}
                  className={[
                    'relative rounded-xl border px-3 py-2.5 text-left transition-all cursor-pointer',
                    isLastOdd ? 'col-span-2' : '',
                    active
                      ? 'bg-[#ECFDF5] text-[#065F46] border-[#059669] ring-1 ring-[#059669]/25 shadow-sm'
                      : 'bg-[#F8FAFC] text-[#0F172A] border-[#E2E8F0] hover:bg-[#F1F5F9] hover:border-[#059669]/40',
                  ].join(' ')}
                >
                  <div className="flex items-start justify-between gap-2">
                    <div className="min-w-0">
                      <p className="text-xs font-semibold">{opt.label}</p>
                      <p
                        className={[
                          'text-[10px] mt-0.5',
                          active ? 'text-[#059669] font-medium' : 'text-[#64748B]',
                        ].join(' ')}
                      >
                        {opt.shortHint}
                      </p>
                    </div>
                    <span
                      aria-hidden="true"
                      className={[
                        'mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-md border transition-colors',
                        active
                          ? 'border-[#059669] bg-[#059669] text-[#FFFFFF]'
                          : 'border-[#CBD5E1] bg-[#FFFFFF]',
                      ].join(' ')}
                    >
                      {active && <Check className="h-3 w-3" strokeWidth={2.75} />}
                    </span>
                  </div>
                </button>
              );
            })}
          </div>

          {selectedCategories.length === 0 && (
            <p className="text-[11px] font-medium text-[#DC2626]">
              Pilih minimal satu jenis ZIS untuk mengisi rincian setoran.
            </p>
          )}
        </Card>

        {/* Form Input Dinamis per Jenis ZIS Terpilih */}
        {selectedCategories.length > 0 && (
          <div className="space-y-3">
            {selectedCategories.includes('fitrah_uang') && (
              <Card className="p-4 space-y-3">
                <div className="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2">
                  <div>
                    <h3 className="text-xs font-bold text-[#065F46]">Zakat Fitrah Uang</h3>
                    <p className="text-[11px] text-[#64748B]">
                      Tarif {formatRupiah(uangPerJiwa)} / jiwa
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() => toggleCategory('fitrah_uang')}
                    aria-label="Hapus Zakat Fitrah Uang"
                    className="rounded-lg p-1 text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#DC2626] cursor-pointer"
                  >
                    <X className="h-3.5 w-3.5" />
                  </button>
                </div>

                <div className="space-y-2">
                  <label
                    htmlFor="fitrah-uang-jiwa"
                    className="block text-xs font-semibold text-[#334155]"
                  >
                    Jumlah Jiwa
                  </label>

                  <div className="grid grid-cols-[44px_1fr_44px] rounded-xl border border-[#CBD5E1] bg-[#FFFFFF] overflow-hidden">
                    <button
                      type="button"
                      aria-label="Kurangi jumlah jiwa fitrah uang"
                      onClick={() => setFitrahUangJiwa((v) => Math.max(1, v - 1))}
                      className="flex items-center justify-center border-r border-[#E2E8F0] text-[#059669] hover:bg-[#ECFDF5] cursor-pointer transition-colors"
                    >
                      <Minus className="h-4 w-4" />
                    </button>
                    <input
                      id="fitrah-uang-jiwa"
                      type="number"
                      min={1}
                      max={50}
                      value={fitrahUangJiwa}
                      onChange={(e) =>
                        setFitrahUangJiwa(Math.max(1, Number(e.target.value) || 1))
                      }
                      className="w-full bg-transparent py-2 text-center font-mono text-base font-bold text-[#0F172A] tabular-nums focus:outline-none"
                    />
                    <button
                      type="button"
                      aria-label="Tambah jumlah jiwa fitrah uang"
                      onClick={() => setFitrahUangJiwa((v) => Math.min(50, v + 1))}
                      className="flex items-center justify-center border-l border-[#E2E8F0] text-[#059669] hover:bg-[#ECFDF5] cursor-pointer transition-colors"
                    >
                      <Plus className="h-4 w-4" />
                    </button>
                  </div>

                  <div className="grid grid-cols-5 gap-1.5">
                    {JIWA_PRESETS.map((preset) => (
                      <button
                        key={preset}
                        type="button"
                        onClick={() => setFitrahUangJiwa(preset)}
                        className={[
                          'rounded-lg border py-1.5 text-xs font-mono tabular-nums cursor-pointer transition-colors',
                          fitrahUangJiwa === preset
                            ? 'bg-[#ECFDF5] border-[#059669] text-[#059669] font-semibold'
                            : 'bg-[#F8FAFC] border-[#E2E8F0] text-[#475569] hover:border-[#059669]/50',
                        ].join(' ')}
                      >
                        {preset} Jiwa
                      </button>
                    ))}
                  </div>

                  <div className="rounded-xl border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                    <span className="text-[#065F46]">
                      {calculated.safeUangJiwa} × {formatRupiah(uangPerJiwa)}
                    </span>
                    <span className="font-bold text-[#059669]">
                      = {formatRupiah(calculated.fitrahUangSubtotal)}
                    </span>
                  </div>
                </div>
              </Card>
            )}

            {selectedCategories.includes('fitrah_beras') && (
              <Card className="p-4 space-y-3">
                <div className="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2">
                  <div>
                    <h3 className="text-xs font-bold text-[#065F46]">Zakat Fitrah Beras</h3>
                    <p className="text-[11px] text-[#64748B]">
                      Takaran {formatKg(berasPerJiwa)} / jiwa
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() => toggleCategory('fitrah_beras')}
                    aria-label="Hapus Zakat Fitrah Beras"
                    className="rounded-lg p-1 text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#DC2626] cursor-pointer"
                  >
                    <X className="h-3.5 w-3.5" />
                  </button>
                </div>

                <div className="space-y-2">
                  <label
                    htmlFor="fitrah-beras-jiwa"
                    className="block text-xs font-semibold text-[#334155]"
                  >
                    Jumlah Jiwa
                  </label>

                  <div className="grid grid-cols-[44px_1fr_44px] rounded-xl border border-[#CBD5E1] bg-[#FFFFFF] overflow-hidden">
                    <button
                      type="button"
                      aria-label="Kurangi jumlah jiwa fitrah beras"
                      onClick={() => setFitrahBerasJiwa((v) => Math.max(1, v - 1))}
                      className="flex items-center justify-center border-r border-[#E2E8F0] text-[#059669] hover:bg-[#ECFDF5] cursor-pointer transition-colors"
                    >
                      <Minus className="h-4 w-4" />
                    </button>
                    <input
                      id="fitrah-beras-jiwa"
                      type="number"
                      min={1}
                      max={50}
                      value={fitrahBerasJiwa}
                      onChange={(e) =>
                        setFitrahBerasJiwa(Math.max(1, Number(e.target.value) || 1))
                      }
                      className="w-full bg-transparent py-2 text-center font-mono text-base font-bold text-[#0F172A] tabular-nums focus:outline-none"
                    />
                    <button
                      type="button"
                      aria-label="Tambah jumlah jiwa fitrah beras"
                      onClick={() => setFitrahBerasJiwa((v) => Math.min(50, v + 1))}
                      className="flex items-center justify-center border-l border-[#E2E8F0] text-[#059669] hover:bg-[#ECFDF5] cursor-pointer transition-colors"
                    >
                      <Plus className="h-4 w-4" />
                    </button>
                  </div>

                  <div className="grid grid-cols-5 gap-1.5">
                    {JIWA_PRESETS.map((preset) => (
                      <button
                        key={preset}
                        type="button"
                        onClick={() => setFitrahBerasJiwa(preset)}
                        className={[
                          'rounded-lg border py-1.5 text-xs font-mono tabular-nums cursor-pointer transition-colors',
                          fitrahBerasJiwa === preset
                            ? 'bg-[#ECFDF5] border-[#059669] text-[#059669] font-semibold'
                            : 'bg-[#F8FAFC] border-[#E2E8F0] text-[#475569] hover:border-[#059669]/50',
                        ].join(' ')}
                      >
                        {preset} Jiwa
                      </button>
                    ))}
                  </div>

                  <div className="rounded-xl border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                    <span className="text-[#065F46]">
                      {calculated.safeBerasJiwa} × {formatKg(berasPerJiwa)}
                    </span>
                    <span className="font-bold text-[#059669]">
                      = {formatKg(calculated.fitrahBerasSubtotal)}
                    </span>
                  </div>
                </div>
              </Card>
            )}

            {selectedCategories.includes('infak_sedekah') && (
              <Card className="p-4 space-y-3">
                <div className="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2">
                  <div>
                    <h3 className="text-xs font-bold text-[#065F46]">Infak / Sedekah</h3>
                    <p className="text-[11px] text-[#64748B]">Nominal bebas (Rp)</p>
                  </div>
                  <button
                    type="button"
                    onClick={() => toggleCategory('infak_sedekah')}
                    aria-label="Hapus Infak / Sedekah"
                    className="rounded-lg p-1 text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#DC2626] cursor-pointer"
                  >
                    <X className="h-3.5 w-3.5" />
                  </button>
                </div>

                <Input
                  id="infak-amount"
                  label="Nominal Infak / Sedekah (Rp)"
                  type="number"
                  min={0}
                  step={5000}
                  value={infakAmount}
                  onChange={(e) => setInfakAmount(Math.max(0, Number(e.target.value) || 0))}
                />

                <div className="grid grid-cols-4 gap-1.5">
                  {INFAK_PRESETS.map((amount) => (
                    <button
                      key={amount}
                      type="button"
                      onClick={() => setInfakAmount(amount)}
                      className={[
                        'rounded-lg border py-1.5 px-1 text-[11px] font-mono tabular-nums cursor-pointer transition-colors truncate',
                        infakAmount === amount
                          ? 'bg-[#FFFBEB] border-[#F59E0B] text-[#B45309] font-semibold'
                          : 'bg-[#F8FAFC] border-[#E2E8F0] text-[#475569] hover:border-[#D4AF37]',
                      ].join(' ')}
                    >
                      {amount / 1000}rb
                    </button>
                  ))}
                </div>

                <div className="rounded-xl border border-[#FDE68A] bg-[#FFFBEB] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                  <span className="text-[#92400E]">Subtotal Infak</span>
                  <span className="font-bold text-[#B45309]">
                    = {formatRupiah(calculated.safeInfak)}
                  </span>
                </div>
              </Card>
            )}

            {selectedCategories.includes('fidyah') && (
              <Card className="p-4 space-y-3">
                <div className="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2">
                  <div>
                    <h3 className="text-xs font-bold text-[#065F46]">Fidyah</h3>
                    <p className="text-[11px] text-[#64748B]">Jumlah hari × tarif per hari</p>
                  </div>
                  <button
                    type="button"
                    onClick={() => toggleCategory('fidyah')}
                    aria-label="Hapus Fidyah"
                    className="rounded-lg p-1 text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#DC2626] cursor-pointer"
                  >
                    <X className="h-3.5 w-3.5" />
                  </button>
                </div>

                <div className="grid grid-cols-2 gap-2.5">
                  <div className="space-y-1.5">
                    <label
                      htmlFor="fidyah-days"
                      className="block text-xs font-semibold text-[#334155]"
                    >
                      Jumlah Hari
                    </label>
                    <div className="grid grid-cols-[36px_1fr_36px] rounded-xl border border-[#CBD5E1] bg-[#FFFFFF] overflow-hidden">
                      <button
                        type="button"
                        aria-label="Kurangi jumlah hari fidyah"
                        onClick={() => setFidyahDays((v) => Math.max(1, v - 1))}
                        className="flex items-center justify-center border-r border-[#E2E8F0] text-[#059669] hover:bg-[#ECFDF5] cursor-pointer"
                      >
                        <Minus className="h-3.5 w-3.5" />
                      </button>
                      <input
                        id="fidyah-days"
                        type="number"
                        min={1}
                        max={90}
                        value={fidyahDays}
                        onChange={(e) =>
                          setFidyahDays(Math.max(1, Number(e.target.value) || 1))
                        }
                        className="w-full bg-transparent py-2 text-center font-mono text-sm font-bold text-[#0F172A] tabular-nums focus:outline-none"
                      />
                      <button
                        type="button"
                        aria-label="Tambah jumlah hari fidyah"
                        onClick={() => setFidyahDays((v) => Math.min(90, v + 1))}
                        className="flex items-center justify-center border-l border-[#E2E8F0] text-[#059669] hover:bg-[#ECFDF5] cursor-pointer"
                      >
                        <Plus className="h-3.5 w-3.5" />
                      </button>
                    </div>
                  </div>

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

                <div className="rounded-xl border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                  <span className="text-[#065F46]">
                    {calculated.safeDays} hari × {formatRupiah(calculated.safeFidyahRate)}
                  </span>
                  <span className="font-bold text-[#059669]">
                    = {formatRupiah(calculated.fidyahSubtotal)}
                  </span>
                </div>
              </Card>
            )}

            {selectedCategories.includes('zakat_maal') && (
              <Card className="p-4 space-y-3">
                <div className="flex items-center justify-between gap-2 border-b border-[#E2E8F0] pb-2">
                  <div>
                    <h3 className="text-xs font-bold text-[#065F46]">Zakat Maal</h3>
                    <p className="text-[11px] text-[#64748B]">Harta / profesi &amp; catatan</p>
                  </div>
                  <button
                    type="button"
                    onClick={() => toggleCategory('zakat_maal')}
                    aria-label="Hapus Zakat Maal"
                    className="rounded-lg p-1 text-[#64748B] hover:bg-[#F1F5F9] hover:text-[#DC2626] cursor-pointer"
                  >
                    <X className="h-3.5 w-3.5" />
                  </button>
                </div>

                <Input
                  id="zakat-maal-amount"
                  label="Nominal Zakat Maal (Rp)"
                  type="number"
                  min={0}
                  step={10000}
                  value={zakatMaalAmount}
                  onChange={(e) =>
                    setZakatMaalAmount(Math.max(0, Number(e.target.value) || 0))
                  }
                />

                <div className="grid grid-cols-3 gap-1.5">
                  {MAAL_PRESETS.map((amount) => (
                    <button
                      key={amount}
                      type="button"
                      onClick={() => setZakatMaalAmount(amount)}
                      className={[
                        'rounded-lg border py-1.5 text-[11px] font-mono tabular-nums cursor-pointer transition-colors',
                        zakatMaalAmount === amount
                          ? 'bg-[#ECFDF5] border-[#059669] text-[#059669] font-semibold'
                          : 'bg-[#F8FAFC] border-[#E2E8F0] text-[#475569] hover:border-[#059669]/50',
                      ].join(' ')}
                    >
                      {formatRupiah(amount)}
                    </button>
                  ))}
                </div>

                <Input
                  id="zakat-maal-note"
                  label="Catatan Zakat Maal (Opsional)"
                  placeholder="Misal: Zakat penghasilan bulan Ramadhan"
                  value={zakatMaalNote}
                  onChange={(e) => setZakatMaalNote(e.target.value)}
                />

                <div className="rounded-xl border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                  <span className="text-[#065F46]">Subtotal Zakat Maal</span>
                  <span className="font-bold text-[#059669]">
                    = {formatRupiah(calculated.safeMaal)}
                  </span>
                </div>
              </Card>
            )}
          </div>
        )}

        {/* Metode Bayar */}
        <Card className="p-4 space-y-2">
          <p className="text-xs font-semibold text-[#334155]">Metode Bayar</p>
          <div className="grid grid-cols-3 rounded-xl border border-[#E2E8F0] bg-[#F1F5F9] p-1 gap-1">
            {PAYMENT_METHODS.map((method) => {
              const active = paymentMethod === method;
              return (
                <button
                  key={method}
                  type="button"
                  onClick={() => setPaymentMethod(method)}
                  className={[
                    'rounded-lg py-2 text-xs font-semibold transition-colors cursor-pointer',
                    active
                      ? 'bg-[#059669] text-[#FFFFFF] shadow-sm'
                      : 'text-[#475569] hover:text-[#0F172A]',
                  ].join(' ')}
                >
                  {method}
                </button>
              );
            })}
          </div>
        </Card>

        {/* Ringkasan Setoran */}
        <Card accent className="p-4 bg-[#FFFDF7] space-y-3">
          <div className="flex items-center justify-between text-xs text-[#475569]">
            <span className="font-semibold text-[#0F172A]">Ringkasan Setoran</span>
            <div className="flex items-center gap-1.5">
              <Badge variant="emerald">{paymentMethod}</Badge>
              <Badge variant="gold">LUNAS</Badge>
            </div>
          </div>

          {calculated.items.length === 0 ? (
            <p className="text-xs text-[#64748B] border-t border-[#E5D3A3]/80 pt-2.5">
              Belum ada jenis ZIS yang dipilih.
            </p>
          ) : (
            <div className="border-t border-[#E5D3A3]/80 pt-2.5 space-y-2">
              {calculated.items.map((item) => (
                <div key={item.id} className="flex items-start justify-between gap-2 text-xs">
                  <div className="min-w-0">
                    <p className="font-semibold text-[#0F172A]">{item.label}</p>
                    <p className="text-[11px] text-[#64748B] truncate">{item.detail}</p>
                  </div>
                  <span className="shrink-0 font-mono font-semibold text-[#059669] tabular-nums">
                    {item.uangAmount > 0
                      ? formatRupiah(item.uangAmount)
                      : formatKg(item.berasKg)}
                  </span>
                </div>
              ))}
            </div>
          )}

          <div className="border-t border-[#E5D3A3]/80 pt-2.5 space-y-1.5 tabular-nums">
            <div className="flex items-baseline justify-between gap-2">
              <span className="text-xs font-bold uppercase tracking-wider text-[#475569]">
                TOTAL UANG (RP)
              </span>
              <span className="text-xl font-bold text-[#065F46]">
                {formatRupiah(calculated.totalUang)}
              </span>
            </div>
            <div className="flex items-baseline justify-between gap-2">
              <span className="text-xs font-bold uppercase tracking-wider text-[#475569]">
                TOTAL BERAS (KG)
              </span>
              <span className="text-base font-bold text-[#D97706]">
                {formatKg(calculated.totalBerasKg)}
              </span>
            </div>
          </div>
        </Card>

        {(clientError || serverError) && (
          <div
            role="alert"
            className="rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-3.5 py-2.5 text-xs font-medium text-[#B91C1C]"
          >
            {clientError || serverError}
          </div>
        )}

        <Button
          type="submit"
          variant="gold"
          fullWidth
          disabled={submitting || selectedCategories.length === 0}
        >
          <Printer className="h-4 w-4" />
          <span>
            {submitting ? 'Menyimpan...' : 'Simpan & Cetak Struk (58mm)'}
          </span>
        </Button>

        <div className="text-center pt-0.5">
          <Link href="/riwayat" className="text-xs font-medium text-[#059669] hover:underline">
            Lihat Riwayat &amp; Cetak Ulang Struk
          </Link>
        </div>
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
