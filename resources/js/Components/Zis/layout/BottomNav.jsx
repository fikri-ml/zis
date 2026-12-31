import React from 'react';
import { Link } from '@inertiajs/react';
import { History, Home, PenSquare, Printer, Settings } from 'lucide-react';

const NAV_ITEMS = [
  { id: 'beranda', label: 'Beranda', href: '/', Icon: Home },
  { id: 'input', label: 'Input ZIS', href: '/input', Icon: PenSquare },
  { id: 'riwayat', label: 'Riwayat', href: '/riwayat', Icon: History },
  { id: 'pengaturan', label: 'Pengaturan', href: '/pengaturan', Icon: Settings },
];

export function BottomNav({ activeTab, printer }) {
  const isConnected = Boolean(printer?.connected);

  return (
    <div className="w-full max-w-[430px] mx-auto">
      <Link
        href="/pengaturan"
        className={[
          'flex items-center justify-between gap-2 px-3 py-1.5 border-t border-[#DFC98E] text-[11px] font-medium transition-colors',
          isConnected
            ? 'bg-[#E8F3EE] text-[#0F4C3A] hover:bg-[#DCECE5]'
            : 'bg-[#FDFBF5] text-[#8C6812] hover:bg-[#F5EFE0]',
        ].join(' ')}
      >
        <span className="flex items-center gap-2 min-w-0">
          <span
            aria-hidden="true"
            className={[
              'inline-block h-2 w-2 shrink-0 rounded-none',
              isConnected ? 'bg-[#16A34A]' : 'bg-[#DC2626]',
            ].join(' ')}
          />
          <Printer className="h-3.5 w-3.5 shrink-0" />
          <span className="truncate">
            {isConnected
              ? 'Printer Bluetooth Terhubung - Siap Cetak Struk'
              : 'Printer Bluetooth Terputus - Ketuk untuk Pengaturan'}
          </span>
        </span>
      </Link>

      <nav
        aria-label="Navigasi Utama"
        className="w-full rounded-none bg-white border-t border-[#DFC98E] grid grid-cols-4"
      >
        {NAV_ITEMS.map(({ id, label, href, Icon }) => {
          const isActive = activeTab === id;
          const isPrimaryAction = id === 'input';

          return (
            <Link
              key={id}
              href={href}
              className={[
                'relative rounded-none flex flex-col items-center justify-center gap-1 py-2 px-1 text-[11px] transition-colors cursor-pointer border-r last:border-r-0 border-[#DFC98E]/60',
                isActive
                  ? 'bg-[#0F4C3A] text-white font-semibold'
                  : isPrimaryAction
                    ? 'bg-[#E8F3EE] text-[#0F4C3A] hover:bg-[#DCECE5] font-semibold'
                    : 'bg-white text-[#5C7067] hover:text-[#0F4C3A] hover:bg-[#FDFBF5] font-medium',
              ].join(' ')}
            >
              {isActive && (
                <span
                  aria-hidden="true"
                  className="absolute top-0 left-0 right-0 h-[2px] bg-[#D4AF37]"
                />
              )}
              {isPrimaryAction && !isActive ? (
                <span className="rounded-none bg-[#0F4C3A] text-white p-1">
                  <Icon className="h-3.5 w-3.5" strokeWidth={2.2} />
                </span>
              ) : (
                <Icon className="h-4 w-4" strokeWidth={isActive ? 2.2 : 1.75} />
              )}
              <span>{label}</span>
            </Link>
          );
        })}
      </nav>
    </div>
  );
}
