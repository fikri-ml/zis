import React from 'react';

const VARIANT_CLASSES = {
  emerald:
    'bg-[#0F4C3A] text-white border border-[#0F4C3A] hover:bg-[#0B3D2E] font-semibold',
  gold: 'bg-[#D4AF37] text-[#0B2B21] border border-[#C49B2C] hover:bg-[#C49B2C] font-semibold',
  outline:
    'bg-white text-[#0F4C3A] border border-[#0F4C3A]/60 hover:bg-[#E8F3EE] hover:border-[#0F4C3A] font-medium',
  surface:
    'bg-[#FDFBF5] text-[#12261E] border border-[#DFC98E] hover:bg-[#F5EFE0] hover:border-[#C49B2C] font-medium',
  ghost:
    'bg-transparent text-[#4B6359] border border-transparent hover:text-[#0F4C3A] hover:bg-[#E8F3EE]/60 font-medium',
};

export function Button({
  children,
  variant = 'emerald',
  fullWidth = false,
  className = '',
  type = 'button',
  ...props
}) {
  return (
    <button
      type={type}
      className={[
        'rounded-none inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm tracking-wide transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer',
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
