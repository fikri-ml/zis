import React, { useEffect, useState } from 'react';
import { Head, router } from '@inertiajs/react';
import {
  AlertTriangle,
  Building2,
  Check,
  FileText,
  Printer,
  RotateCcw,
} from 'lucide-react';
import { ZisMobileLayout } from '../../Layouts/ZisMobileLayout';
import { printWebBluetooth } from '../../Services/printAdapter';
import { Badge } from '../../Components/Zis/ui/Badge';
import { Button } from '../../Components/Zis/ui/Button';
import { Card } from '../../Components/Zis/ui/Card';
import { Input } from '../../Components/Zis/ui/Input';

const DEFAULT_UANG = 45000;
const DEFAULT_BERAS = 2.5;

export default function SettingsScreen({ masjid, masjids = [], rates, printerConfig }) {
  const [switcherOpen, setSwitcherOpen] = useState(false);

  const [uangPerJiwa, setUangPerJiwa] = useState(
    rates?.fitrahUangPerJiwa ?? masjid?.tariff?.fitrahUangPerJiwa ?? DEFAULT_UANG
  );
  const [berasKgPerJiwa, setBerasKgPerJiwa] = useState(
    rates?.fitrahBerasKgPerJiwa ?? masjid?.tariff?.fitrahBerasKgPerJiwa ?? DEFAULT_BERAS
  );
  const [tariffSaved, setTariffSaved] = useState(false);

  const [headerTitle, setHeaderTitle] = useState(
    rates?.receiptConfig?.headerTitle ?? masjid?.receiptConfig?.headerTitle ?? ''
  );
  const [headerSubtitle, setHeaderSubtitle] = useState(
    rates?.receiptConfig?.headerSubtitle ?? masjid?.receiptConfig?.headerSubtitle ?? ''
  );
  const [footerDua, setFooterDua] = useState(
    rates?.receiptConfig?.footerDua ?? masjid?.receiptConfig?.footerDua ?? ''
  );
  const [footerNote, setFooterNote] = useState(
    rates?.receiptConfig?.footerNote ?? masjid?.receiptConfig?.footerNote ?? ''
  );
  const [receiptSaved, setReceiptSaved] = useState(false);

  const [deviceName, setDeviceName] = useState(
    printerConfig?.deviceName ?? masjid?.printer?.deviceName ?? 'RPP02N-58mm'
  );
  const [printerTest, setPrinterTest] = useState({ status: 'idle', message: '' });

  useEffect(() => {
    setUangPerJiwa(rates?.fitrahUangPerJiwa ?? masjid?.tariff?.fitrahUangPerJiwa ?? DEFAULT_UANG);
    setBerasKgPerJiwa(
      rates?.fitrahBerasKgPerJiwa ?? masjid?.tariff?.fitrahBerasKgPerJiwa ?? DEFAULT_BERAS
    );
    setHeaderTitle(rates?.receiptConfig?.headerTitle ?? masjid?.receiptConfig?.headerTitle ?? '');
    setHeaderSubtitle(
      rates?.receiptConfig?.headerSubtitle ?? masjid?.receiptConfig?.headerSubtitle ?? ''
    );
    setFooterDua(rates?.receiptConfig?.footerDua ?? masjid?.receiptConfig?.footerDua ?? '');
    setFooterNote(rates?.receiptConfig?.footerNote ?? masjid?.receiptConfig?.footerNote ?? '');
    setDeviceName(printerConfig?.deviceName ?? masjid?.printer?.deviceName ?? 'RPP02N-58mm');
  }, [masjid, printerConfig, rates]);

  const handleSaveTariff = (e) => {
    e.preventDefault();
    router.put(
      '/zis/settings/rates',
      {
        fitrahUangPerJiwa: Math.max(0, Number(uangPerJiwa) || DEFAULT_UANG),
        fitrahBerasKgPerJiwa: Math.max(0.5, Number(berasKgPerJiwa) || DEFAULT_BERAS),
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          setTariffSaved(true);
          window.setTimeout(() => setTariffSaved(false), 2000);
        },
      }
    );
  };

  const handleResetDefaultTariff = () => {
    setUangPerJiwa(DEFAULT_UANG);
    setBerasKgPerJiwa(DEFAULT_BERAS);
    router.put(
      '/zis/settings/rates',
      {
        fitrahUangPerJiwa: DEFAULT_UANG,
        fitrahBerasKgPerJiwa: DEFAULT_BERAS,
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          setTariffSaved(true);
          window.setTimeout(() => setTariffSaved(false), 2000);
        },
      }
    );
  };

  const handleSaveReceiptConfig = (e) => {
    e.preventDefault();
    router.put(
      '/zis/settings/receipt',
      {
        headerTitle: headerTitle.trim(),
        headerSubtitle: headerSubtitle.trim(),
        footerDua: footerDua.trim(),
        footerNote: footerNote.trim(),
      },
      {
        preserveScroll: true,
        onSuccess: () => {
          setReceiptSaved(true);
          window.setTimeout(() => setReceiptSaved(false), 2000);
        },
      }
    );
  };

  const handleTogglePrinter = () => {
    router.put(
      '/zis/settings/printer',
      {
        deviceName: deviceName.trim() || 'RPP02N-58mm',
        connected: !masjid?.printer?.connected,
        paperWidthMm: 58,
      },
      {
        preserveScroll: true,
        onSuccess: () => setPrinterTest({ status: 'idle', message: '' }),
      }
    );
  };

  const handleTestPrinter = async () => {
    const cleanDevice = deviceName.trim() || masjid?.printer?.deviceName || 'RPP02N-58mm';
    setPrinterTest({
      status: 'testing',
      message: `Menguji koneksi Bluetooth ke ${cleanDevice} (58mm)...`,
    });

    const sampleTestTx = {
      id: 'tx-test-58mm',
      receiptNo: 'TEST-58MM-001',
      masjidId: masjid?.id,
      muzakkiName: 'Uji Cetak Printer 58mm',
      phone: '-',
      category: 'fitrah_uang',
      jiwaCount: 1,
      zakatUangAmount: Number(uangPerJiwa) || DEFAULT_UANG,
      zakatBerasKg: 0,
      infakAmount: 0,
      totalUang: Number(uangPerJiwa) || DEFAULT_UANG,
      paymentMethod: 'Tunai',
      status: 'LUNAS',
      createdAt: new Date().toISOString(),
      amilName: masjid?.amilName ?? 'Amil ZIS',
    };

    const targetMasjid = {
      ...masjid,
      printer: { ...masjid?.printer, deviceName: cleanDevice },
    };

    const result = await printWebBluetooth(targetMasjid, sampleTestTx, {
      simulateMode: 'auto',
    });

    setPrinterTest({
      status: result.ok ? 'success' : 'error',
      message: result.message,
    });
  };

  return (
    <ZisMobileLayout
      activeTab="pengaturan"
      masjid={masjid}
      masjids={masjids}
      switcherOpen={switcherOpen}
      onSwitcherOpenChange={setSwitcherOpen}
    >
      <Head title={`Pengaturan — ${masjid?.name ?? 'Posko ZIS'}`} />

      <div className="space-y-4">
        <Card className="p-4 space-y-3">
          <div className="flex items-start justify-between gap-3">
            <div className="flex items-start gap-3">
              <div className="rounded-none border border-[#DFC98E] bg-[#0F4C3A] p-2.5 text-white">
                <Building2 className="h-5 w-5" />
              </div>
              <div>
                <p className="text-sm font-semibold text-[#12261E]">{masjid?.name}</p>
                <p className="text-xs text-[#4B6359] mt-0.5">{masjid?.address}</p>
                <p className="text-[11px] text-[#6F857B] mt-1">
                  Amil Aktif: {masjid?.amilName}
                </p>
              </div>
            </div>
            <Badge variant="gold">{masjid?.code}</Badge>
          </div>

          <Button variant="outline" fullWidth onClick={() => setSwitcherOpen(true)}>
            Ganti Posko Masjid
          </Button>
        </Card>

        <Card className="p-4">
          <form onSubmit={handleSaveTariff} className="space-y-3">
            <div className="flex items-center justify-between">
              <h2 className="text-xs font-semibold uppercase tracking-[0.08em] text-[#0F4C3A]">
                Tarif Default Masjid
              </h2>
              {tariffSaved && (
                <span className="inline-flex items-center gap-1 text-[11px] font-medium text-[#16A34A]">
                  <Check className="h-3.5 w-3.5" />
                  Tersimpan
                </span>
              )}
            </div>

            <Input
              id="tariff-uang"
              label="Zakat Fitrah Uang (Rp / Jiwa)"
              type="number"
              min={0}
              step={1000}
              value={uangPerJiwa}
              onChange={(e) => setUangPerJiwa(Number(e.target.value))}
            />

            <Input
              id="tariff-beras"
              label="Zakat Fitrah Beras (Kg / Jiwa)"
              type="number"
              min={0.5}
              step={0.1}
              value={berasKgPerJiwa}
              onChange={(e) => setBerasKgPerJiwa(Number(e.target.value))}
            />

            <div className="grid grid-cols-2 gap-2 pt-1">
              <Button type="button" variant="surface" onClick={handleResetDefaultTariff}>
                <RotateCcw className="h-3.5 w-3.5" />
                <span>Default</span>
              </Button>
              <Button type="submit" variant="emerald">
                <span>Simpan Tarif</span>
              </Button>
            </div>
          </form>
        </Card>

        <Card className="p-4">
          <form onSubmit={handleSaveReceiptConfig} className="space-y-3">
            <div className="flex items-center justify-between">
              <div className="flex items-center gap-2">
                <FileText className="h-4 w-4 text-[#8C6812]" />
                <h2 className="text-xs font-semibold uppercase tracking-[0.08em] text-[#0F4C3A]">
                  Header &amp; Footer Struk (58mm)
                </h2>
              </div>
              {receiptSaved && (
                <span className="inline-flex items-center gap-1 text-[11px] font-medium text-[#16A34A]">
                  <Check className="h-3.5 w-3.5" />
                  Tersimpan
                </span>
              )}
            </div>

            <Input
              id="receipt-header-title"
              label="Header Utama (Kop Panitia)"
              value={headerTitle}
              onChange={(e) => setHeaderTitle(e.target.value)}
            />

            <Input
              id="receipt-header-subtitle"
              label="Sub-Header Masjid"
              value={headerSubtitle}
              onChange={(e) => setHeaderSubtitle(e.target.value)}
            />

            <div className="space-y-1.5">
              <label
                htmlFor="receipt-footer-dua"
                className="block text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]"
              >
                Doa Penutup Struk
              </label>
              <textarea
                id="receipt-footer-dua"
                rows={2}
                value={footerDua}
                onChange={(e) => setFooterDua(e.target.value)}
                className="w-full rounded-none bg-white border border-[#C8B98E] px-3 py-2 text-xs text-[#12261E] placeholder:text-[#8A9A92] focus:outline-none focus:border-[#0F4C3A]"
              />
            </div>

            <Input
              id="receipt-footer-note"
              label="Catatan Kaki"
              value={footerNote}
              onChange={(e) => setFooterNote(e.target.value)}
            />

            <div className="rounded-none border border-[#DFC98E] bg-white p-3 font-mono text-[10px] text-[#12261E] text-center space-y-1">
              <p className="font-bold uppercase text-[#0F4C3A]">{headerTitle}</p>
              <p className="uppercase">{headerSubtitle}</p>
              <div className="border-t border-dashed border-[#12261E]/30 my-1.5 pt-1.5">
                <p className="italic line-clamp-2 text-[#4B6359]">&ldquo;{footerDua}&rdquo;</p>
                <p className="font-semibold mt-0.5">{footerNote}</p>
              </div>
            </div>

            <Button type="submit" variant="emerald" fullWidth>
              Simpan Header &amp; Footer Struk
            </Button>
          </form>
        </Card>

        <Card className="p-4 space-y-3">
          <div className="flex items-start justify-between gap-2">
            <div className="flex items-start gap-3">
              <div className="rounded-none border border-[#DFC98E] bg-[#E8F3EE] p-2.5 text-[#0F4C3A]">
                <Printer className="h-5 w-5" />
              </div>
              <div>
                <p className="text-sm font-semibold text-[#12261E]">
                  Printer Thermal {masjid?.printer?.paperWidthMm ?? 58}mm
                </p>
                <p className="font-mono text-xs text-[#4B6359] mt-0.5">
                  {masjid?.printer?.deviceName}
                </p>
              </div>
            </div>
            <Badge variant={masjid?.printer?.connected ? 'emerald' : 'danger'}>
              {masjid?.printer?.connected ? 'Terhubung' : 'Terputus'}
            </Badge>
          </div>

          <Input
            id="printer-device-name"
            label="Nama Perangkat Bluetooth"
            value={deviceName}
            onChange={(e) => setDeviceName(e.target.value)}
          />

          {printerTest.status !== 'idle' && (
            <div
              role="status"
              className={[
                'rounded-none border px-3 py-2 text-xs flex items-start gap-2',
                printerTest.status === 'success'
                  ? 'border-[#0F4C3A]/40 bg-[#E8F3EE] text-[#0F4C3A]'
                  : printerTest.status === 'error'
                    ? 'border-[#E6B3B1] bg-[#FDF0F0] text-[#A8322E]'
                    : 'border-[#DFC98E] bg-[#FDF6E3] text-[#8C6812]',
              ].join(' ')}
            >
              {printerTest.status === 'success' ? (
                <Check className="h-4 w-4 shrink-0 mt-0.5 text-[#16A34A]" />
              ) : printerTest.status === 'error' ? (
                <AlertTriangle className="h-4 w-4 shrink-0 mt-0.5 text-[#DC2626]" />
              ) : (
                <Printer className="h-4 w-4 shrink-0 mt-0.5 text-[#8C6812]" />
              )}
              <span>{printerTest.message}</span>
            </div>
          )}

          <div className="grid grid-cols-1 gap-2">
            <Button
              variant={masjid?.printer?.connected ? 'outline' : 'emerald'}
              fullWidth
              onClick={handleTogglePrinter}
            >
              {masjid?.printer?.connected
                ? 'Putuskan Koneksi Bluetooth'
                : 'Hubungkan Printer Bluetooth'}
            </Button>

            <Button
              variant="surface"
              fullWidth
              onClick={handleTestPrinter}
              disabled={printerTest.status === 'testing'}
            >
              <Printer className="h-4 w-4 text-[#0F4C3A]" />
              <span>Tes Koneksi &amp; Cetak Uji (58mm)</span>
            </Button>
          </div>
        </Card>
      </div>
    </ZisMobileLayout>
  );
}
