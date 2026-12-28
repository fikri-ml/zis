import React from 'react';
import { router } from '@inertiajs/react';
import { History, Home, PenSquare, Settings } from 'lucide-react';

const NAV_ITEMS = [
  { id: 'beranda', label: 'Beranda', href: '/zis/beranda', Icon: Home },
  { id: 'input', label: 'Input ZIS', href: '/zis/input', Icon: PenSquare },
  { id: 'riwayat', label: 'Riwayat', href: '/zis/riwayat', Icon: History },
  { id: 'pengaturan', label: 'Pengaturan', href: '/zis/pengaturan', Icon: Settings },
];

export function BottomNav({ activeTab }) {
  return (
    <nav
      aria-label="Navigasi Utama"
      className="w-full max-w-[430px] mx-auto rounded-none bg-[#0B2B21] border-t border-[#D4AF37]/40 grid grid-cols-4"
    >
      {NAV_ITEMS.map(({ id, label, href, Icon }) => {
        const isActive = activeTab === id;
        return (
          <button
            key={id}
            type="button"
            onClick={() => router.visit(href)}
            className={[
              'relative rounded-none flex flex-col items-center justify-center gap-1 py-2.5 px-1 text-[11px] transition-colors cursor-pointer border-r last:border-r-0 border-[#D4AF37]/15',
              isActive
                ? 'bg-[#14382C] text-[#E5C76B] font-semibold'
                : 'bg-[#0B2B21] text-[#7F9A8E] hover:text-[#B8C7BF] hover:bg-[#113B2E]/60 font-medium',
            ].join(' ')}
          >
            {isActive && (
              <span
                aria-hidden="true"
                className="absolute top-0 left-0 right-0 h-[2px] bg-[#D4AF37]"
              />
            )}
            <Icon className="h-4 w-4" strokeWidth={isActive ? 2.2 : 1.75} />
            <span>{label}</span>
          </button>
        );
      })}
    </nav>
  );
}
