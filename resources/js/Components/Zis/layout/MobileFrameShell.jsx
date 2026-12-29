import React from 'react';

export function MobileFrameShell({ header, children, bottomNav }) {
  return (
    <div className="min-h-dvh w-full bg-[#EEF2F6] text-[#0F172A]">
      <div className="mx-auto flex min-h-dvh w-full max-w-[430px] flex-col bg-[#F8FAFC] sm:border-x sm:border-[#E2E8F0] sm:shadow-xl">
        <header className="sticky top-0 z-30 bg-gradient-to-r from-[#065F46] to-[#047857] text-[#FFFFFF] shadow-sm">
          {header}
        </header>

        <main className="flex-1 px-4 pt-4 pb-24">{children}</main>

        <div className="sticky bottom-0 z-30">{bottomNav}</div>
      </div>
    </div>
  );
}
