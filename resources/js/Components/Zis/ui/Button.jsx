import React from 'react';

const VARIANT_CLASSES = {
  gold: 'bg-[#059669] text-[#FFFFFF] border border-[#047857] hover:bg-[#047857] font-semibold shadow-sm',
  outline:
    'bg-[#FFFFFF] text-[#065F46] border border-[#D4AF37]/70 hover:bg-[#FFFBEB] hover:border-[#C59B27] font-medium',
  surface:
    'bg-[#F8FAFC] text-[#0F172A] border border-[#E2E8F0] hover:bg-[#ECFDF5] hover:border-[#059669]/40 font-medium',
  ghost:
    'bg-transparent text-[#475569] border border-transparent hover:text-[#0F172A] hover:bg-[#F1F5F9] font-medium',
};

export function Button({
  children,
  variant = 'gold',
  fullWidth = false,
  className = '',
  type = 'button',
  ...props
}) {
  return (
    <button
      type={type}
      className={[
        'rounded-xl min-h-[46px] inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm tracking-wide transition-all duration-150 active:scale-[0.99] disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer',
        VARIANT_CLASSES[variant] ?? VARIANT_CLASSES.gold,
        fullWidth ? 'w-full' : '',
        className,
      ]
        .filter(Boolean)
        .join(' ')}
      {...props}
    >
      {children}
    </button>
  );
}
