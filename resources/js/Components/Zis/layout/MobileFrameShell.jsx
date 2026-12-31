import React from 'react';

export function MobileFrameShell({ header, children, bottomNav }) {
  return (
    <div className="min-h-dvh w-full bg-[#EDEBE3] text-[#12261E]">
      <div className="mx-auto flex min-h-dvh w-full max-w-[430px] flex-col bg-[#F8F7F2] sm:border-x sm:border-[#DFC98E]">
        <header className="sticky top-0 z-30 border-b border-[#0B3D2E] bg-[#0F4C3A] text-white">
          {header}
        </header>

        <main className="flex-1 px-4 pt-4 pb-28">{children}</main>

        <div className="sticky bottom-0 z-30">{bottomNav}</div>
      </div>
    </div>
  );
}
