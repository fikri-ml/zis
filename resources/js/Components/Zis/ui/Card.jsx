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
        'rounded-none bg-[#FDFBF5] border transition-colors duration-150',
        accent ? 'border-[#D4AF37]' : 'border-[#DFC98E]',
        interactive ? 'cursor-pointer hover:bg-[#F5EFE0] hover:border-[#C49B2C]' : '',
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
