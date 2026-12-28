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
                  ? 'bg-[#14382C] border-[#D4AF37]'
                  : 'bg-[#113B2E]/80 border-[#D4AF37]/25 hover:bg-[#14382C] hover:border-[#D4AF37]/60',
              ].join(' ')}
            >
              <div className="flex items-start justify-between gap-2">
                <div>
                  <p className="text-sm font-semibold text-[#F4F1E8]">{masjid.name}</p>
                  <p className="mt-0.5 flex items-center gap-1 text-[11px] text-[#B8C7BF]">
                    <MapPin className="h-3 w-3 text-[#D4AF37]" />
                    <span>{masjid.city}</span>
                  </p>
                </div>
                {isActive ? (
                  <Badge variant="gold">
                    <Check className="h-3 w-3" />
                    Aktif
                  </Badge>
                ) : (
                  <Badge variant="muted">{masjid.code}</Badge>
                )}
              </div>

              <div className="mt-2.5 border-t border-[#D4AF37]/20 pt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#B8C7BF] tabular-nums">
                <span className="inline-flex items-center gap-1">
                  <Printer
                    className={[
                      'h-3 w-3',
                      masjid.printer?.connected ? 'text-[#3DD68C]' : 'text-[#D9534F]',
                    ].join(' ')}
                  />
                  {masjid.printer?.connected ? 'Printer Terhubung' : 'Printer Terputus'}
                </span>
                <span className="inline-flex items-center gap-1">
                  <Users className="h-3 w-3 text-[#D4AF37]" />
                  Target {masjid.mustahikTarget?.targetKK ?? 0} KK
                </span>
                <span className="text-[#E5C76B]">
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
