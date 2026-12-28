import React from 'react';

const BADGE_CLASSES = {
  gold: 'bg-[#D4AF37]/15 text-[#E5C76B] border-[#D4AF37]/60',
  emerald: 'bg-[#194537] text-[#B8C7BF] border-[#3E7B64]',
  muted: 'bg-[#113B2E] text-[#7F9A8E] border-[#D4AF37]/20',
  danger: 'bg-[#3D1D1D] text-[#F2B8B5] border-[#B44C4C]/60',
};

export function Badge({ children, variant = 'gold', className = '' }) {
  return (
    <span
      className={[
        'inline-flex items-center gap-1.5 rounded-none border px-2 py-0.5 text-[11px] font-medium tracking-wide uppercase',
        BADGE_CLASSES[variant] ?? BADGE_CLASSES.gold,
        className,
      ]
        .filter(Boolean)
        .join(' ')}
    >
      {children}
    </span>
  );
}
