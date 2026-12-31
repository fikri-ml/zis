import React from 'react';

const BADGE_CLASSES = {
  gold: 'bg-[#FDF6E3] text-[#8C6812] border-[#DFC98E]',
  emerald: 'bg-[#E8F3EE] text-[#0F4C3A] border-[#0F4C3A]/30',
  muted: 'bg-[#F1EFE7] text-[#5C7067] border-[#D9D4C5]',
  danger: 'bg-[#FDF0F0] text-[#A8322E] border-[#E6B3B1]',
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
