import React, { useState } from 'react';
import { router } from '@inertiajs/react';
import { Building2, ChevronDown } from 'lucide-react';
import { MasjidSwitcherModal } from './MasjidSwitcherModal';

export function MasjidSwitcher({
  masjids,
  activeMasjid,
  variant = 'card',
  open: controlledOpen,
  onOpenChange,
}) {
  const [internalOpen, setInternalOpen] = useState(false);
  const isModalOpen = controlledOpen ?? internalOpen;
  const setModalOpen = onOpenChange ?? setInternalOpen;

  const handleSelectMasjid = (masjidId) => {
    if (masjidId === activeMasjid?.id) return;
    router.post('/zis/switch-masjid', { masjidId }, { preserveScroll: true });
  };

  return (
    <>
      {variant === 'card' ? (
        <div className="rounded-none border border-[#DFC98E] bg-[#FDFBF5] p-3.5 flex items-center justify-between gap-3">
          <div className="flex items-center gap-3 min-w-0">
            <div className="rounded-none bg-[#0F4C3A] p-2.5 text-white shrink-0">
              <Building2 className="h-5 w-5" />
            </div>
            <div className="min-w-0">
              <h2 className="truncate text-sm font-bold text-[#12261E]">
                {activeMasjid?.name}
              </h2>
              <p className="truncate text-xs text-[#4B6359] mt-0.5">
                {activeMasjid?.poskoLabel || 'Ramadhan 1447H - Posko ZIS'}
              </p>
            </div>
          </div>

          <button
            type="button"
            onClick={() => setModalOpen(true)}
            className="shrink-0 rounded-none border border-[#DFC98E] bg-white px-2.5 py-1.5 text-xs font-medium text-[#0F4C3A] hover:bg-[#E8F3EE] hover:border-[#0F4C3A] cursor-pointer inline-flex items-center gap-1"
          >
            <span>Ganti</span>
            <ChevronDown className="h-3.5 w-3.5" />
          </button>
        </div>
      ) : (
        <button
          type="button"
          onClick={() => setModalOpen(true)}
          className="rounded-none border border-white/30 bg-[#0B3D2E] px-2.5 py-1 text-[11px] font-medium text-white hover:bg-white/15 cursor-pointer shrink-0 inline-flex items-center gap-1"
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
