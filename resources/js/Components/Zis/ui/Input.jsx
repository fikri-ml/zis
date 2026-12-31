import React from 'react';

export function Input({ label, hint, id, className = '', ...props }) {
  return (
    <div className="space-y-1.5">
      {label && (
        <label
          htmlFor={id}
          className="block text-[11px] font-medium uppercase tracking-[0.08em] text-[#4B6359]"
        >
          {label}
        </label>
      )}
      <input
        id={id}
        className={[
          'w-full rounded-none bg-white border border-[#C8B98E] px-3 py-2.5 text-sm text-[#12261E] placeholder:text-[#8A9A92] focus:outline-none focus:border-[#0F4C3A] transition-colors',
          className,
        ]
          .filter(Boolean)
          .join(' ')}
        {...props}
      />
      {hint && <p className="text-[11px] text-[#6F857B]">{hint}</p>}
    </div>
  );
}
