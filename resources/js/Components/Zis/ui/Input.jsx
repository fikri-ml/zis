import React from 'react';

export function Input({ label, hint, id, className = '', ...props }) {
  return (
    <div className="space-y-1.5">
      {label && (
        <label
          htmlFor={id}
          className="block text-[11px] font-medium uppercase tracking-[0.08em] text-[#B8C7BF]"
        >
          {label}
        </label>
      )}
      <input
        id={id}
        className={[
          'w-full rounded-none bg-[#113B2E] border border-[#D4AF37]/35 px-3 py-2.5 text-sm text-[#F4F1E8] placeholder:text-[#7F9A8E] focus:outline-none focus:border-[#E5C76B] transition-colors',
          className,
        ]
          .filter(Boolean)
          .join(' ')}
        {...props}
      />
      {hint && <p className="text-[11px] text-[#7F9A8E]">{hint}</p>}
    </div>
  );
}
