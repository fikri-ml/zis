export function formatRupiah(value) {
  const safe = Number.isFinite(Number(value)) ? Math.round(Number(value)) : 0;
  return `Rp ${new Intl.NumberFormat('id-ID').format(safe)}`;
}

export function formatKg(value) {
  const safe = Number.isFinite(Number(value)) ? Number(value) : 0;
  const formatted = new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: Number.isInteger(safe) ? 0 : 1,
    maximumFractionDigits: 2,
  }).format(safe);
  return `${formatted} kg`;
}

export function formatShortDate(iso) {
  const date = new Date(iso);
  if (Number.isNaN(date.getTime())) return String(iso);
  return new Intl.DateTimeFormat('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  }).format(date);
}

export function getCategoryLabel(category) {
  switch (category) {
    case 'fitrah_uang':
      return 'Zakat Fitrah (Uang)';
    case 'fitrah_beras':
      return 'Zakat Fitrah (Beras)';
    case 'infak_sedekah':
      return 'Infak & Sedekah';
    case 'fidyah':
      return 'Fidyah';
    case 'zakat_maal':
      return 'Zakat Maal';
    case 'multi_item':
      return 'Multi-Item ZIS';
    default:
      return category;
  }
}
