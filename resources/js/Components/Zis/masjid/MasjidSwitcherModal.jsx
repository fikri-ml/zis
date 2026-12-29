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
                'w-full text-left rounded-xl border p-3.5 transition-colors cursor-pointer',
                isActive
                  ? 'bg-[#ECFDF5] border-[#059669]'
                  : 'bg-[#FFFFFF] border-[#E2E8F0] hover:bg-[#FFFDF7] hover:border-[#D4AF37]',
              ].join(' ')}
            >
              <div className="flex items-start justify-between gap-2">
                <div>
                  <p className="text-sm font-semibold text-[#0F172A]">{masjid.name}</p>
                  <p className="mt-0.5 flex items-center gap-1 text-[11px] text-[#475569]">
                    <MapPin className="h-3 w-3 text-[#059669]" />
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

              <div className="mt-2.5 border-t border-[#E2E8F0] pt-2 flex flex-wrap items-center justify-between gap-2 text-[11px] text-[#475569] tabular-nums">
                <span className="inline-flex items-center gap-1">
                  <Printer
                    className={[
                      'h-3 w-3',
                      masjid.printer?.connected ? 'text-[#059669]' : 'text-[#DC2626]',
                    ].join(' ')}
                  />
                  {masjid.printer?.connected ? 'Printer Terhubung' : 'Printer Terputus'}
                </span>
                <span className="inline-flex items-center gap-1">
                  <Users className="h-3 w-3 text-[#059669]" />
                  Target {masjid.mustahikTarget?.targetKK ?? 0} KK
                </span>
                <span className="font-medium text-[#D97706]">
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
