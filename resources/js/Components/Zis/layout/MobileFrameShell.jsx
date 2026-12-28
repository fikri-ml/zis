import React from 'react';

export function MobileFrameShell({ header, children, bottomNav }) {
  return (
    <div className="min-h-dvh w-full bg-[#081F18] text-[#F4F1E8]">
      <div className="mx-auto flex min-h-dvh w-full max-w-[430px] flex-col bg-[#0B2B21] sm:border-x sm:border-[#D4AF37]/35">
        <header className="sticky top-0 z-30 border-b border-[#D4AF37]/35 bg-[#113B2E]">
          {header}
        </header>

        <main className="flex-1 px-4 pt-4 pb-24">{children}</main>

        <div className="sticky bottom-0 z-30">{bottomNav}</div>
      </div>
    </div>
  );
}
