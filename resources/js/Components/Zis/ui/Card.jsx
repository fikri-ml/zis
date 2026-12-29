import React from 'react';

export function Card({
  children,
  interactive = false,
  accent = false,
  className = '',
  ...props
}) {
  return (
    <div
      className={[
        'rounded-2xl bg-[#FFFFFF] border shadow-[0_2px_8px_rgba(15,23,42,0.04)] transition-colors duration-150',
        accent ? 'border-[#E5D3A3]' : 'border-[#E2E8F0]',
        interactive ? 'cursor-pointer hover:bg-[#FFFDF7] hover:border-[#D4AF37]' : '',
        className,
      ]
        .filter(Boolean)
        .join(' ')}
      {...props}
    >
      {children}
    </div>
  );
}
