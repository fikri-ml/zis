import React from 'react';

const BADGE_CLASSES = {
  gold: 'bg-[#FFFBEB] text-[#B45309] border-[#FDE68A]',
  emerald: 'bg-[#ECFDF5] text-[#059669] border-[#A7F3D0]',
  muted: 'bg-[#F1F5F9] text-[#475569] border-[#E2E8F0]',
  danger: 'bg-[#FEF2F2] text-[#DC2626] border-[#FECACA]',
};

export function Badge({ children, variant = 'gold', className = '' }) {
  return (
    <span
      className={[
        'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold tracking-wide uppercase',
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
