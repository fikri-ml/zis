import React from 'react';
import { Link } from '@inertiajs/react';
import { ChevronLeft } from 'lucide-react';
import { BottomNav } from '../Components/Zis/layout/BottomNav';
import { MobileFrameShell } from '../Components/Zis/layout/MobileFrameShell';
import { MasjidSwitcher } from '../Components/Zis/masjid/MasjidSwitcher';

const TAB_TITLES = {
  beranda: 'Beranda Amil',
  input: 'Input ZIS Ramadhan',
  riwayat: 'Struk Digital & Cetak',
  pengaturan: 'Pengaturan Masjid & Printer',
};

export function ZisMobileLayout({
  activeTab,
  masjid,
  masjids,
  switcherOpen,
  onSwitcherOpenChange,
  children,
}) {
  const headerContent =
    activeTab === 'beranda' ? (
      <div className="px-4 py-3 flex items-center justify-between gap-3">
        <div className="min-w-0">
          <h1 className="truncate text-sm font-semibold tracking-wide text-white">
            Beranda Amil - {masjid?.name ?? 'Posko ZIS'}
          </h1>
          <p className="truncate text-[11px] text-[#D4E7DF]">
            {masjid?.poskoLabel ?? 'Ramadhan 1447H - Posko ZIS'}
          </p>
        </div>
        <Link
          href="/pengaturan"
          className="shrink-0 rounded-none border border-white/25 bg-[#0B3D2E] px-2.5 py-1 text-[11px] font-medium text-white hover:bg-white/15"
        >
          {masjid?.code ?? 'ZIS'}
        </Link>
      </div>
    ) : (
      <div className="px-4 py-3 flex items-center justify-between gap-3">
        <div className="flex items-center gap-2.5 min-w-0">
          <Link
            href="/"
            aria-label="Kembali ke Beranda"
            className="rounded-none border border-white/25 bg-[#0B3D2E] p-1.5 text-white hover:bg-white/15 cursor-pointer"
          >
            <ChevronLeft className="h-4 w-4" />
          </Link>
          <div className="min-w-0">
            <h1 className="truncate text-sm font-semibold tracking-wide text-white">
              {TAB_TITLES[activeTab]}
            </h1>
            <p className="truncate text-[11px] text-[#D4E7DF]">{masjid?.name}</p>
          </div>
        </div>

        <MasjidSwitcher
          masjids={masjids}
          activeMasjid={masjid}
          variant="compact"
          open={switcherOpen}
          onOpenChange={onSwitcherOpenChange}
        />
      </div>
    );

  return (
    <MobileFrameShell
      header={headerContent}
      bottomNav={<BottomNav activeTab={activeTab} printer={masjid?.printer} />}
    >
      {children}
    </MobileFrameShell>
  );
}
