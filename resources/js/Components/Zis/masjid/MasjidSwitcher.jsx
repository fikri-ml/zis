import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { ChevronDown, Printer } from 'lucide-react';
import { MasjidSwitcherModal } from './MasjidSwitcherModal';

export function MasjidSwitcher({
  masjids,
  activeMasjid,
  variant = 'header',
  open: controlledOpen,
  onOpenChange,
}) {
  const [internalOpen, setInternalOpen] = useState(false);
  const isModalOpen = controlledOpen ?? internalOpen;
  const setModalOpen = onOpenChange ?? setInternalOpen;

  const isConnected = Boolean(activeMasjid?.printer?.connected);

  const handleSelectMasjid = (masjidId) => {
    if (masjidId === activeMasjid?.id) return;
    router.post('/zis/switch-masjid', { masjidId }, { preserveScroll: true });
  };

  return (
    <>
      {variant === 'header' ? (
        <div className="px-4 py-3 flex items-center justify-between gap-2.5">
          <button
            type="button"
            onClick={() => setModalOpen(true)}
            className="min-w-0 flex-1 text-left group cursor-pointer"
          >
            <div className="flex items-center gap-1.5">
              <h1 className="truncate text-[15px] font-semibold tracking-wide text-[#F4F1E8] group-hover:text-[#E5C76B] transition-colors">
                {activeMasjid?.name}
              </h1>
              <ChevronDown className="h-4 w-4 shrink-0 text-[#D4AF37]" />
            </div>
            <p className="truncate text-[11px] text-[#B8C7BF] mt-0.5">
              {activeMasjid?.poskoLabel}
            </p>
          </button>

          <button
            type="button"
            onClick={() => router.visit('/zis/pengaturan')}
            title={`Printer ${activeMasjid?.printer?.deviceName}: ${
              isConnected ? 'Terhubung' : 'Terputus'
            }`}
            className={[
              'shrink-0 rounded-none border px-2.5 py-1.5 flex items-center gap-1.5 text-[11px] font-medium transition-colors cursor-pointer',
              isConnected
                ? 'border-[#3DD68C]/50 bg-[#0B2B21] text-[#B8F2D4] hover:border-[#3DD68C]'
                : 'border-[#D9534F]/60 bg-[#2C1616] text-[#F2B8B5] hover:border-[#D9534F]',
            ].join(' ')}
          >
            <span
              aria-hidden="true"
              className={[
                'inline-block h-2 w-2 rounded-none',
                isConnected ? 'bg-[#3DD68C]' : 'bg-[#D9534F]',
              ].join(' ')}
            />
            <Printer className="h-3.5 w-3.5" />
            <span>{isConnected ? 'Terhubung' : 'Terputus'}</span>
          </button>
        </div>
      ) : (
        <button
          type="button"
          onClick={() => setModalOpen(true)}
          className="rounded-none border border-[#D4AF37]/35 bg-[#0B2B21] px-2.5 py-1 text-[11px] font-medium text-[#E5C76B] hover:border-[#E5C76B] cursor-pointer shrink-0 inline-flex items-center gap-1"
        >
          <span>Ganti</span>
          <ChevronDown className="h-3 w-3" />
        </button>
      )}

      <MasjidSwitcherModal
        open={isModalOpen}
        onClose={() => setModalOpen(false)}
        masjids={masjids}
        activeMasjidId={activeMasjid?.id}
        onSelectMasjid={handleSelectMasjid}
      />
    </>
  );
}
