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
        'rounded-none bg-[#14382C] border transition-colors duration-150',
        accent ? 'border-[#D4AF37]/70' : 'border-[#D4AF37]/30',
        interactive ? 'cursor-pointer hover:bg-[#194537] hover:border-[#D4AF37]/60' : '',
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
