import React from 'react';

export function Input({ label, hint, id, className = '', ...props }) {
  return (
    <div className="space-y-1.5">
      {label && (
        <label
          htmlFor={id}
          className="block text-xs font-semibold text-[#334155]"
        >
          {label}
        </label>
      )}
      <input
        id={id}
        className={[
          'w-full rounded-xl bg-[#FFFFFF] border border-[#CBD5E1] px-3.5 py-2.5 text-sm text-[#0F172A] placeholder:text-[#94A3B8] focus:outline-none focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/15 transition-colors',
          className,
        ]
          .filter(Boolean)
          .join(' ')}
        {...props}
      />
      {hint && <p className="text-[11px] text-[#64748B]">{hint}</p>}
    </div>
  );
}
