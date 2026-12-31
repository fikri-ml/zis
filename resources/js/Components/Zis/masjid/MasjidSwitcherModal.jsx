import React from 'react';
import { Check, MapPin, Printer, Users } from 'lucide-react';
import { formatKg, formatRupiah } from '../../../Utils/zisFormat';
import { Badge } from '../ui/Badge';
import { Modal } from '../ui/Modal';

export function MasjidSwitcherModal({
  open,
  onClose,
  masjids,
  activeMasjidId,
  onSelectMasjid,
}) {
  return (
    <Modal
      open={open}
      onClose={onClose}
      title="Pilih Posko Masjid"
      subtitle="Platform Multi-Masjid · Ramadhan 1447H"
    >
      <div className="space-y-2.5">
        {masjids.map((masjid) => {
          const isActive = masjid.id === activeMasjidId;
          return (
            <button
              key={masjid.id}
              type="button"
              onClick={() => {
                onSelectMasjid(masjid.id);
                onClose();
              }}
              className={[
                'w-full text-left rounded-none border p-3.5 transition-colors cursor-pointer',
                isActive
                  ? 'bg-[#E8F3EE] border-[#0F4C3A]'
                  : 'bg-white border-[#DFC98E] hover:bg-[#FDFBF5] hover:border-[#C49B2C]',
              ].join(' ')}
            >
              <div className="flex items-start justify-between gap-2">
                <div>
                  <p className="text-sm font-semibold text-[#12261E]">{masjid.name}</p>
                  <p className="mt-0.5 flex items-center gap-1 text-[11px] text-[#4B6359]">
                    <MapPin className="h-3 w-3 text-[#8C6812]" />
                    <span>{masjid.city}</span>
                  </p>
                </div>
                {isActive ? (
                  <Badge variant="emerald">
                    <Check className="h-3 w-3" />
                    Aktif
                  </Badge>
                ) : (
                  <Badge variant="muted">{masjid.code}</Badge>
                )}
              </div>

              <div className="mt-2.5 border-t border-[#DFC98E]/60 pt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#4B6359] tabular-nums">
                <span className="inline-flex items-center gap-1">
                  <Printer
                    className={[
                      'h-3 w-3',
                      masjid.printer?.connected ? 'text-[#16A34A]' : 'text-[#DC2626]',
                    ].join(' ')}
                  />
                  {masjid.printer?.connected ? 'Printer Terhubung' : 'Printer Terputus'}
                </span>
                <span className="inline-flex items-center gap-1">
                  <Users className="h-3 w-3 text-[#8C6812]" />
                  Target {masjid.mustahikTarget?.targetKK ?? 0} KK
                </span>
                <span className="font-medium text-[#8C6812]">
                  {formatRupiah(masjid.tariff?.fitrahUangPerJiwa)} ·{' '}
                  {formatKg(masjid.tariff?.fitrahBerasKgPerJiwa)}
                </span>
              </div>
            </button>
          );
        })}
      </div>
    </Modal>
  );
}
