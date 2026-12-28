import React, { useEffect } from 'react';
import { X } from 'lucide-react';

export function Modal({ open, onClose, title, subtitle, children }) {
  useEffect(() => {
    if (!open) return;
    const onKeyDown = (e) => {
      if (e.key === 'Escape') onClose();
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [open, onClose]);

  if (!open) return null;

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-3"
      role="dialog"
      aria-modal="true"
      aria-label={title}
      onClick={onClose}
    >
      <div
        className="w-full max-w-[406px] max-h-[90dvh] flex flex-col rounded-none bg-[#0B2B21] border border-[#D4AF37]/60"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-start justify-between gap-3 border-b border-[#D4AF37]/30 bg-[#113B2E] px-4 py-3">
          <div>
            <h2 className="text-sm font-semibold tracking-wide text-[#F4F1E8]">{title}</h2>
            {subtitle && <p className="text-[11px] text-[#B8C7BF] mt-0.5">{subtitle}</p>}
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup modal"
            className="rounded-none border border-[#D4AF37]/30 bg-[#0B2B21] p-1.5 text-[#B8C7BF] hover:border-[#E5C76B] hover:text-[#E5C76B] cursor-pointer"
          >
            <X className="h-4 w-4" />
          </button>
        </div>
        <div className="overflow-y-auto p-4">{children}</div>
      </div>
    </div>
  );
}
