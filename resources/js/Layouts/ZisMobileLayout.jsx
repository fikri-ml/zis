import React from 'react';
import { router } from '@inertiajs/react';
import { ChevronLeft } from 'lucide-react';
import { BottomNav } from '../Components/Zis/layout/BottomNav';
import { MobileFrameShell } from '../Components/Zis/layout/MobileFrameShell';
import { MasjidSwitcher } from '../Components/Zis/masjid/MasjidSwitcher';

const TAB_TITLES = {
  beranda: 'Beranda Amil',
  input: 'Form Input ZIS Ramadhan',
  riwayat: 'Riwayat & Struk Transaksi',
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
      <MasjidSwitcher
        masjids={masjids}
        activeMasjid={masjid}
        variant="header"
        open={switcherOpen}
        onOpenChange={onSwitcherOpenChange}
      />
    ) : (
      <div className="px-4 py-3 flex items-center justify-between gap-3">
        <div className="flex items-center gap-2.5 min-w-0">
          <button
            type="button"
            onClick={() => router.visit('/zis/beranda')}
            aria-label="Kembali ke Beranda"
            className="rounded-none border border-[#D4AF37]/30 bg-[#0B2B21] p-1.5 text-[#E5C76B] hover:border-[#E5C76B] cursor-pointer"
          >
            <ChevronLeft className="h-4 w-4" />
          </button>
          <div className="min-w-0">
            <h1 className="truncate text-sm font-semibold tracking-wide text-[#F4F1E8]">
              {TAB_TITLES[activeTab]}
            </h1>
            <p className="truncate text-[11px] text-[#B8C7BF]">{masjid?.name}</p>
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
      bottomNav={<BottomNav activeTab={activeTab} />}
    >
      {children}
    </MobileFrameShell>
  );
}
