import React from 'react';

const VARIANT_CLASSES = {
  gold: 'bg-[#D4AF37] text-[#0B2B21] border border-[#E5C76B] hover:bg-[#E5C76B] font-semibold',
  outline:
    'bg-transparent text-[#E5C76B] border border-[#D4AF37]/60 hover:bg-[#14382C] hover:border-[#E5C76B] font-medium',
  surface:
    'bg-[#113B2E] text-[#F4F1E8] border border-[#D4AF37]/35 hover:bg-[#14382C] hover:border-[#D4AF37]/60 font-medium',
  ghost:
    'bg-transparent text-[#B8C7BF] border border-transparent hover:text-[#F4F1E8] hover:bg-[#14382C]/60 font-medium',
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
