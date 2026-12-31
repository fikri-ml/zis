import React, { useEffect, useMemo, useState } from 'react';
import { Head, router, usePage } from '@inertiajs/react';
import { BookOpen, Minus, Plus, Printer, Trash2 } from 'lucide-react';
import { ZisMobileLayout } from '../../Layouts/ZisMobileLayout';
import { ThermalReceipt58mm } from '../../Components/Zis/receipt/ThermalReceipt58mm';
import { Badge } from '../../Components/Zis/ui/Badge';
import { Button } from '../../Components/Zis/ui/Button';
import { Card } from '../../Components/Zis/ui/Card';
import { Input } from '../../Components/Zis/ui/Input';
import { Modal } from '../../Components/Zis/ui/Modal';
import { formatKg, formatRupiah } from '../../Utils/zisFormat';

const ZIS_CATEGORY_OPTIONS = [
  { id: 'fitrah_uang', label: 'Zakat Fitrah (Uang)', shortHint: 'Per jiwa (Rp)' },
  { id: 'fitrah_beras', label: 'Zakat Fitrah (Beras)', shortHint: 'Per jiwa (kg)' },
  { id: 'infak_sedekah', label: 'Infak / Sedekah', shortHint: 'Nominal bebas' },
  { id: 'fidyah', label: 'Fidyah', shortHint: 'Per hari' },
  { id: 'zakat_maal', label: 'Zakat Maal', shortHint: 'Harta / profesi' },
];

const PAYMENT_METHODS = ['Tunai', 'QRIS', 'Transfer'];
const JIWA_PRESETS = [1, 2, 3, 4, 5];
const INFAK_PRESETS = [20000, 50000, 100000, 250000];
const MAAL_PRESETS = [250000, 500000, 1000000];

let itemCounter = 1;
function createItem(category = 'fitrah_uang', overrides = {}) {
  itemCounter += 1;
  return {
    uid: `zis-item-${itemCounter}`,
    category,
    jiwaCount: category === 'fidyah' ? 1 : 4,
    fidyahRate: overrides.fidyahRate ?? 45000,
    amountUang: category === 'infak_sedekah' ? 50000 : category === 'zakat_maal' ? 250000 : 0,
    ...overrides,
  };
}

export default function QuickZisFormScreen({ masjid, masjids = [], rates }) {
  const { flash, errors } = usePage().props;
  const uangPerJiwa = rates?.fitrahUangPerJiwa ?? masjid?.tariff?.fitrahUangPerJiwa ?? 45000;
  const berasPerJiwa =
    rates?.fitrahBerasKgPerJiwa ?? masjid?.tariff?.fitrahBerasKgPerJiwa ?? 2.5;
  const defaultFidyahRate = rates?.fidyahPerHari ?? masjid?.tariff?.fidyahPerHari ?? 45000;

  const [muzakkiName, setMuzakkiName] = useState('');
  const [phone, setPhone] = useState('');
  const [items, setItems] = useState(() => [
    createItem('fitrah_uang', { jiwaCount: 4, fidyahRate: defaultFidyahRate }),
  ]);
  const [paymentMethod, setPaymentMethod] = useState('Tunai');
  const [submitting, setSubmitting] = useState(false);
  const [clientError, setClientError] = useState(null);
  const [receiptModalTx, setReceiptModalTx] = useState(null);
  const [prayerModalOpen, setPrayerModalOpen] = useState(false);

  useEffect(() => {
    if (flash?.lastTransaction) {
      setReceiptModalTx(flash.lastTransaction);
    }
  }, [flash?.lastTransaction]);

  const computedItems = useMemo(() => {
    return items.map((item) => {
      const safeJiwa = Math.max(1, Number.isFinite(Number(item.jiwaCount)) ? Math.floor(Number(item.jiwaCount)) : 1);
      const safeFidyahRate = Math.max(0, Number.isFinite(Number(item.fidyahRate)) ? Number(item.fidyahRate) : 0);
      const safeManual = Math.max(0, Number.isFinite(Number(item.amountUang)) ? Number(item.amountUang) : 0);

      let amountUang = 0;
      let amountBerasKg = 0;
      let effectiveJiwa = 0;

      if (item.category === 'fitrah_uang') {
        effectiveJiwa = safeJiwa;
        amountUang = safeJiwa * uangPerJiwa;
      } else if (item.category === 'fitrah_beras') {
        effectiveJiwa = safeJiwa;
        amountBerasKg = Math.round(safeJiwa * berasPerJiwa * 100) / 100;
      } else if (item.category === 'fidyah') {
        effectiveJiwa = safeJiwa;
        amountUang = safeJiwa * safeFidyahRate;
      } else {
        amountUang = safeManual;
      }

      return {
        ...item,
        effectiveJiwa,
        amountUang,
        amountBerasKg,
      };
    });
  }, [berasPerJiwa, items, uangPerJiwa]);

  const totals = useMemo(() => {
    return computedItems.reduce(
      (acc, item) => {
        acc.totalUang += item.amountUang;
        acc.totalBerasKg = Math.round((acc.totalBerasKg + item.amountBerasKg) * 100) / 100;
        if (item.category === 'fitrah_uang' || item.category === 'fitrah_beras') {
          acc.totalJiwa += item.effectiveJiwa;
        }
        return acc;
      },
      { totalUang: 0, totalBerasKg: 0, totalJiwa: 0 }
    );
  }, [computedItems]);

  const updateItem = (uid, patch) => {
    setClientError(null);
    setItems((prev) =>
      prev.map((item) => {
        if (item.uid !== uid) return item;
        const next = { ...item, ...patch };
        if (patch.category && patch.category !== item.category) {
          if (patch.category === 'fitrah_uang' || patch.category === 'fitrah_beras') {
            next.jiwaCount = item.jiwaCount > 0 ? item.jiwaCount : 4;
          } else if (patch.category === 'fidyah') {
            next.jiwaCount = 1;
            next.fidyahRate = defaultFidyahRate;
          } else if (patch.category === 'infak_sedekah') {
            next.amountUang = 50000;
          } else if (patch.category === 'zakat_maal') {
            next.amountUang = 250000;
          }
        }
        return next;
      })
    );
  };

  const addItem = () => {
    setClientError(null);
    const hasFitrahUang = items.some((i) => i.category === 'fitrah_uang');
    const nextCategory = hasFitrahUang ? 'infak_sedekah' : 'fitrah_uang';
    setItems((prev) => [
      ...prev,
      createItem(nextCategory, { fidyahRate: defaultFidyahRate }),
    ]);
  };

  const removeItem = (uid) => {
    if (items.length <= 1) return;
    setClientError(null);
    setItems((prev) => prev.filter((item) => item.uid !== uid));
  };

  const applyPreset = (presetKey) => {
    setClientError(null);
    if (presetKey === 'fitrah_infak') {
      setItems([
        createItem('fitrah_uang', { jiwaCount: 4 }),
        createItem('infak_sedekah', { amountUang: 50000 }),
      ]);
    } else if (presetKey === 'uang_beras') {
      setItems([
        createItem('fitrah_uang', { jiwaCount: 2 }),
        createItem('fitrah_beras', { jiwaCount: 2 }),
      ]);
    }
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    const cleanName = muzakkiName.trim();
    if (!cleanName) {
      setClientError('Nama Muzakki wajib diisi.');
      return;
    }
    if (totals.totalUang <= 0 && totals.totalBerasKg <= 0) {
      setClientError('Minimal satu item harus memiliki nominal atau berat beras lebih dari nol.');
      return;
    }

    setClientError(null);
    setSubmitting(true);

    router.post(
      '/transactions',
      {
        muzakkiName: cleanName,
        phone: phone.trim(),
        paymentMethod,
        items: computedItems.map((item) => ({
          category: item.category,
          jiwaCount: item.effectiveJiwa,
          amountUang: item.amountUang,
          fidyahRate: item.fidyahRate,
        })),
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          setMuzakkiName('');
          setPhone('');
          setItems([createItem('fitrah_uang', { jiwaCount: 4, fidyahRate: defaultFidyahRate })]);
        },
        onFinish: () => setSubmitting(false),
      }
    );
  };

  const serverError = errors?.muzakkiName || errors?.totalUang || errors?.items || errors?.category;

  return (
    <ZisMobileLayout activeTab="input" masjid={masjid} masjids={masjids}>
      <Head title={`Input ZIS — ${masjid?.name ?? 'Posko ZIS'}`} />

      <form onSubmit={handleSubmit} className="space-y-3.5" noValidate>
        <div className="border-l-4 border-[#0F4C3A] pl-3 py-0.5">
          <h2 className="text-sm font-bold tracking-wide text-[#12261E]">
            Input Zakat Fitrah &amp; ZIS
          </h2>
          <p className="text-[11px] text-[#4B6359]">
            Tarif aktif: {formatRupiah(uangPerJiwa)} / jiwa · {formatKg(berasPerJiwa)} / jiwa
          </p>
        </div>

        {/* Header Muzakki */}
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
            label="No. Telepon"
            type="tel"
            placeholder="0812-3456-7890"
            value={phone}
            onChange={(e) => setPhone(e.target.value)}
          />
        </Card>

        {/* Preset Cepat */}
        <div className="space-y-1.5">
          <p className="text-[11px] font-semibold uppercase tracking-[0.08em] text-[#4B6359]">
            Preset Cepat Antrean
          </p>
          <div className="grid grid-cols-2 gap-2">
            <button
              type="button"
              onClick={() => applyPreset('fitrah_infak')}
              className="rounded-none border border-[#DFC98E] bg-[#FDFBF5] px-2.5 py-2 text-[11px] font-semibold text-[#0F4C3A] hover:bg-[#E8F3EE] hover:border-[#0F4C3A] transition-colors cursor-pointer text-left"
            >
              + Fitrah Uang + Infak
            </button>
            <button
              type="button"
              onClick={() => applyPreset('uang_beras')}
              className="rounded-none border border-[#DFC98E] bg-[#FDFBF5] px-2.5 py-2 text-[11px] font-semibold text-[#8C6812] hover:bg-[#FDF6E3] hover:border-[#D4AF37] transition-colors cursor-pointer text-left"
            >
              + Campuran Uang &amp; Beras
            </button>
          </div>
        </div>

        {/* Daftar Item ZIS (Multi-Item) */}
        <div className="space-y-3">
          {computedItems.map((item, idx) => {
            const isFitrah = item.category === 'fitrah_uang' || item.category === 'fitrah_beras';
            const canRemove = items.length > 1;

            return (
              <Card key={item.uid} className="p-4 space-y-3">
                <div className="flex items-center justify-between gap-2 border-b border-[#DFC98E]/70 pb-2">
                  <span className="text-[11px] font-bold uppercase tracking-[0.08em] text-[#0F4C3A]">
                    Item #{idx + 1}
                  </span>
                  <button
                    type="button"
                    onClick={() => removeItem(item.uid)}
                    disabled={!canRemove}
                    aria-label={`Hapus item ${idx + 1}`}
                    className={[
                      'rounded-none border px-2 py-1 inline-flex items-center gap-1 text-[11px] font-medium transition-colors',
                      canRemove
                        ? 'border-[#E6B3B1] bg-[#FDF0F0] text-[#A8322E] hover:bg-[#F9DFDE] cursor-pointer'
                        : 'border-[#D9D4C5] bg-[#F1EFE7] text-[#8A9A92] opacity-60 cursor-not-allowed',
                    ].join(' ')}
                  >
                    <Trash2 className="h-3 w-3" />
                    <span>Hapus</span>
                  </button>
                </div>

                <div className="space-y-1.5">
                  <label
                    htmlFor={`zis-category-${item.uid}`}
                    className="block text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]"
                  >
                    Jenis ZIS
                  </label>
                  <select
                    id={`zis-category-${item.uid}`}
                    value={item.category}
                    onChange={(e) => updateItem(item.uid, { category: e.target.value })}
                    className="w-full rounded-none bg-white border border-[#C8B98E] px-3 py-2.5 text-sm font-medium text-[#12261E] focus:outline-none focus:border-[#0F4C3A] transition-colors"
                  >
                    {ZIS_CATEGORY_OPTIONS.map((opt) => (
                      <option key={opt.id} value={opt.id}>
                        {opt.label} — {opt.shortHint}
                      </option>
                    ))}
                  </select>
                </div>

                {isFitrah && (
                  <div className="space-y-2.5">
                    <label
                      htmlFor={`jiwa-count-${item.uid}`}
                      className="block text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]"
                    >
                      Jumlah Jiwa
                    </label>

                    <div className="grid grid-cols-[44px_1fr_44px] border border-[#C8B98E] bg-white">
                      <button
                        type="button"
                        aria-label="Kurangi jumlah jiwa"
                        onClick={() =>
                          updateItem(item.uid, {
                            jiwaCount: Math.max(1, Number(item.jiwaCount) - 1),
                          })
                        }
                        className="rounded-none flex items-center justify-center border-r border-[#DFC98E] text-[#0F4C3A] hover:bg-[#E8F3EE] cursor-pointer"
                      >
                        <Minus className="h-4 w-4" />
                      </button>
                      <input
                        id={`jiwa-count-${item.uid}`}
                        type="number"
                        min={1}
                        max={50}
                        value={item.jiwaCount}
                        onChange={(e) =>
                          updateItem(item.uid, {
                            jiwaCount: Math.max(1, Number(e.target.value) || 1),
                          })
                        }
                        className="w-full rounded-none bg-transparent py-2 text-center font-mono text-base font-semibold text-[#12261E] tabular-nums focus:outline-none"
                      />
                      <button
                        type="button"
                        aria-label="Tambah jumlah jiwa"
                        onClick={() =>
                          updateItem(item.uid, {
                            jiwaCount: Math.min(50, Number(item.jiwaCount) + 1),
                          })
                        }
                        className="rounded-none flex items-center justify-center border-l border-[#DFC98E] text-[#0F4C3A] hover:bg-[#E8F3EE] cursor-pointer"
                      >
                        <Plus className="h-4 w-4" />
                      </button>
                    </div>

                    <div className="grid grid-cols-5 gap-1.5">
                      {JIWA_PRESETS.map((preset) => (
                        <button
                          key={preset}
                          type="button"
                          onClick={() => updateItem(item.uid, { jiwaCount: preset })}
                          className={[
                            'rounded-none border py-1.5 text-xs font-mono tabular-nums cursor-pointer transition-colors',
                            Number(item.jiwaCount) === preset
                              ? 'bg-[#0F4C3A] border-[#0F4C3A] text-white font-semibold'
                              : 'bg-white border-[#DFC98E] text-[#12261E] hover:border-[#0F4C3A]',
                          ].join(' ')}
                        >
                          {preset} Jiwa
                        </button>
                      ))}
                    </div>

                    <div className="rounded-none border border-[#DFC98E] bg-white px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                      <span className="text-[#4B6359]">
                        {item.category === 'fitrah_uang'
                          ? `${item.effectiveJiwa} × ${formatRupiah(uangPerJiwa)}`
                          : `${item.effectiveJiwa} × ${formatKg(berasPerJiwa)}`}
                      </span>
                      <span className="font-bold text-[#0F4C3A]">
                        ={' '}
                        {item.category === 'fitrah_uang'
                          ? formatRupiah(item.amountUang)
                          : formatKg(item.amountBerasKg)}
                      </span>
                    </div>
                  </div>
                )}

                {item.category === 'fidyah' && (
                  <div className="space-y-2.5">
                    <div className="grid grid-cols-2 gap-2.5">
                      <Input
                        id={`fidyah-days-${item.uid}`}
                        label="Jumlah Hari"
                        type="number"
                        min={1}
                        max={90}
                        value={item.jiwaCount}
                        onChange={(e) =>
                          updateItem(item.uid, {
                            jiwaCount: Math.max(1, Number(e.target.value) || 1),
                          })
                        }
                      />
                      <Input
                        id={`fidyah-rate-${item.uid}`}
                        label="Tarif / Hari (Rp)"
                        type="number"
                        min={0}
                        step={5000}
                        value={item.fidyahRate}
                        onChange={(e) =>
                          updateItem(item.uid, {
                            fidyahRate: Math.max(0, Number(e.target.value) || 0),
                          })
                        }
                      />
                    </div>
                    <div className="rounded-none border border-[#DFC98E] bg-white px-3 py-2 flex items-center justify-between font-mono text-xs tabular-nums">
                      <span className="text-[#4B6359]">
                        {item.effectiveJiwa} hari × {formatRupiah(item.fidyahRate)}
                      </span>
                      <span className="font-bold text-[#0F4C3A]">
                        = {formatRupiah(item.amountUang)}
                      </span>
                    </div>
                  </div>
                )}

                {(item.category === 'infak_sedekah' || item.category === 'zakat_maal') && (
                  <div className="space-y-2">
                    <Input
                      id={`amount-uang-${item.uid}`}
                      label={
                        item.category === 'zakat_maal'
                          ? 'Nominal Zakat Maal (Rp)'
                          : 'Nominal Infak / Sedekah (Rp)'
                      }
                      type="number"
                      min={0}
                      step={5000}
                      value={item.amountUang}
                      onChange={(e) =>
                        updateItem(item.uid, {
                          amountUang: Math.max(0, Number(e.target.value) || 0),
                        })
                      }
                    />
                    <div
                      className={[
                        'grid gap-1.5',
                        item.category === 'zakat_maal' ? 'grid-cols-3' : 'grid-cols-4',
                      ].join(' ')}
                    >
                      {(item.category === 'zakat_maal' ? MAAL_PRESETS : INFAK_PRESETS).map(
                        (amount) => (
                          <button
                            key={amount}
                            type="button"
                            onClick={() => updateItem(item.uid, { amountUang: amount })}
                            className={[
                              'rounded-none border py-1.5 px-1 text-[10px] font-mono tabular-nums cursor-pointer transition-colors truncate',
                              Number(item.amountUang) === amount
                                ? 'bg-[#0F4C3A] border-[#0F4C3A] text-white font-semibold'
                                : 'bg-white border-[#DFC98E] text-[#12261E] hover:border-[#0F4C3A]',
                            ].join(' ')}
                          >
                            {item.category === 'zakat_maal'
                              ? formatRupiah(amount)
                              : `${amount / 1000}rb`}
                          </button>
                        )
                      )}
                    </div>
                  </div>
                )}
              </Card>
            );
          })}

          <Button type="button" variant="outline" fullWidth onClick={addItem}>
            <Plus className="h-4 w-4" />
            <span>Tambah Jenis ZIS</span>
          </Button>
        </div>

        {/* Metode Bayar */}
        <Card className="p-4 space-y-2">
          <p className="text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]">
            Metode Bayar
          </p>
          <div className="grid grid-cols-3 border border-[#DFC98E] bg-white">
            {PAYMENT_METHODS.map((method) => {
              const active = paymentMethod === method;
              return (
                <button
                  key={method}
                  type="button"
                  onClick={() => setPaymentMethod(method)}
                  className={[
                    'rounded-none py-2.5 text-xs font-semibold border-r last:border-r-0 border-[#DFC98E] transition-colors cursor-pointer',
                    active
                      ? 'bg-[#0F4C3A] text-white'
                      : 'text-[#4B6359] hover:bg-[#FDFBF5]',
                  ].join(' ')}
                >
                  {method}
                </button>
              );
            })}
          </div>
        </Card>

        {/* Ringkasan Gabungan */}
        <Card accent className="p-4 space-y-2">
          <div className="flex items-center justify-between text-xs text-[#4B6359]">
            <span className="font-medium">
              Total Pembayaran ({computedItems.length} item
              {totals.totalJiwa > 0 ? ` · ${totals.totalJiwa} jiwa` : ''})
            </span>
            <div className="flex items-center gap-1.5">
              <Badge variant="emerald">{paymentMethod}</Badge>
              <Badge variant="gold">LUNAS</Badge>
            </div>
          </div>

          <div className="border-t border-[#DFC98E] pt-2 flex items-baseline justify-between gap-2 tabular-nums">
            <span className="text-xs font-semibold uppercase tracking-wider text-[#4B6359]">
              TOTAL BAYAR
            </span>
            <div className="text-right">
              <p className="text-2xl font-bold text-[#0F4C3A]">
                {totals.totalUang > 0
                  ? formatRupiah(totals.totalUang)
                  : formatKg(totals.totalBerasKg)}
              </p>
              {totals.totalUang > 0 && totals.totalBerasKg > 0 && (
                <p className="text-xs font-semibold text-[#12261E]">
                  + {formatKg(totals.totalBerasKg)}
                </p>
              )}
            </div>
          </div>
        </Card>

        {(clientError || serverError || flash?.error) && (
          <div
            role="alert"
            className="rounded-none border border-[#E6B3B1] bg-[#FDF0F0] px-3 py-2 text-xs text-[#A8322E]"
          >
            {clientError || serverError || flash?.error}
          </div>
        )}

        <Button type="submit" variant="emerald" fullWidth disabled={submitting}>
          <Printer className="h-4 w-4" />
          <span>
            {submitting ? 'Menyimpan...' : 'Simpan & Cetak Struk (58mm)'}
          </span>
        </Button>

        <Button
          type="button"
          variant="outline"
          fullWidth
          onClick={() => setPrayerModalOpen(true)}
        >
          <BookOpen className="h-4 w-4" />
          <span>Tuntun Doa/Niat Zakat Fitrah</span>
        </Button>
      </form>

      <Modal
        open={prayerModalOpen}
        onClose={() => setPrayerModalOpen(false)}
        title="Tuntunan Niat & Doa Zakat Fitrah"
        subtitle="Panduan bacaan untuk Muzakki dan Amil"
      >
        <div className="space-y-3 text-xs leading-relaxed text-[#12261E]">
          <Card className="p-3.5 space-y-1.5 bg-white">
            <p className="text-[11px] font-bold uppercase tracking-wider text-[#0F4C3A]">
              1. Niat Zakat Fitrah (Untuk Diri Sendiri)
            </p>
            <p className="text-right text-base font-serif leading-loose text-[#12261E]" dir="rtl">
              نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنْ نَفْسِيْ فَرْضًا لِلّٰهِ تَعَالَى
            </p>
            <p className="italic text-[#4B6359]">
              &ldquo;Nawaitu an ukhrija zakaatal fithri &lsquo;an nafsii fardhan lillaahi ta&lsquo;aalaa.&rdquo;
            </p>
            <p className="text-[11px] text-[#6F857B]">
              Artinya: Aku niat mengeluarkan zakat fitrah untuk diriku sendiri, fardhu karena Allah Ta&lsquo;ala.
            </p>
          </Card>

          <Card className="p-3.5 space-y-1.5 bg-white">
            <p className="text-[11px] font-bold uppercase tracking-wider text-[#0F4C3A]">
              2. Niat Zakat Fitrah (Diri Sendiri &amp; Keluarga)
            </p>
            <p className="text-right text-base font-serif leading-loose text-[#12261E]" dir="rtl">
              نَوَيْتُ أَنْ أُخْرِجَ زَكَاةَ الْفِطْرِ عَنِّيْ وَعَنْ جَمِيْعِ مَا يَلْزَمُنِيْ نَفَقَاتُهُمْ شَرْعًا فَرْضًا لِلّٰهِ تَعَالَى
            </p>
            <p className="italic text-[#4B6359]">
              &ldquo;Nawaitu an ukhrija zakaatal fithri &lsquo;annii wa &lsquo;an jamii&lsquo;i maa yalzamunii nafaqaatuhum syar&lsquo;an fardhan lillaahi ta&lsquo;aalaa.&rdquo;
            </p>
            <p className="text-[11px] text-[#6F857B]">
              Artinya: Aku niat mengeluarkan zakat fitrah untuk diriku dan seluruh orang yang nafkahnya menjadi tanggunganku, fardhu karena Allah Ta&lsquo;ala.
            </p>
          </Card>

          <Card className="p-3.5 space-y-1.5 bg-[#FDFBF5]">
            <p className="text-[11px] font-bold uppercase tracking-wider text-[#8C6812]">
              3. Doa Amil Saat Menerima Zakat
            </p>
            <p className="text-right text-base font-serif leading-loose text-[#12261E]" dir="rtl">
              آجَرَكَ اللّٰهُ فِيْمَا أَعْطَيْتَ وَبَارَكَ فِيْمَا أَبْقَيْتَ وَجَعَلَهُ لَكَ طَهُوْرًا
            </p>
            <p className="italic text-[#4B6359]">
              &ldquo;Aajaraka-llaahu fiimaa a&lsquo;thaita, wa baaraka fiimaa abqaita, wa ja&lsquo;alahu laka thahuuraa.&rdquo;
            </p>
            <p className="text-[11px] text-[#6F857B]">
              Artinya: Semoga Allah memberikan pahala atas apa yang engkau berikan, memberkahi harta yang masih ada, dan menjadikannya sebagai pembersih bagimu.
            </p>
          </Card>
        </div>
      </Modal>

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
