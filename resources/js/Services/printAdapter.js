function formatRp(amount) {
  const safe = Number.isFinite(amount) ? Math.round(amount) : 0;
  return `Rp ${new Intl.NumberFormat('id-ID').format(safe)}`;
}

function formatKgValue(amount) {
  const safe = Number.isFinite(amount) ? amount : 0;
  const formatted = new Intl.NumberFormat('id-ID', {
    minimumFractionDigits: Number.isInteger(safe) ? 0 : 1,
    maximumFractionDigits: 2,
  }).format(safe);
  return `${formatted} kg`;
}

function formatReceiptDate(iso) {
  const date = new Date(iso);
  if (Number.isNaN(date.getTime())) return String(iso);
  return new Intl.DateTimeFormat('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
  }).format(date);
}

function padRow(left, right, width = 32) {
  const l = String(left);
  const r = String(right);
  const spaces = Math.max(1, width - l.length - r.length);
  return `${l}${' '.repeat(spaces)}${r}`;
}

function encodeUtf8Base64(text) {
  if (typeof TextEncoder !== 'undefined' && typeof btoa === 'function') {
    const bytes = new TextEncoder().encode(text);
    let binary = '';
    for (let i = 0; i < bytes.length; i += 1) {
      binary += String.fromCharCode(bytes[i]);
    }
    return btoa(binary);
  }
  return '';
}

function delay(ms) {
  return new Promise((resolve) => {
    setTimeout(resolve, ms);
  });
}

function itemShortLabel(category) {
  switch (category) {
    case 'fitrah_uang':
      return 'Fitrah Uang';
    case 'fitrah_beras':
      return 'Fitrah Beras';
    case 'infak_sedekah':
      return 'Infak/Sedekah';
    case 'fidyah':
      return 'Fidyah';
    case 'zakat_maal':
      return 'Zakat Maal';
    default:
      return category;
  }
}

export function resolveReceiptItems(transaction) {
  if (Array.isArray(transaction?.items) && transaction.items.length > 0) {
    return transaction.items;
  }

  const fallback = [];
  if (Number(transaction?.zakatUangAmount ?? 0) > 0) {
    fallback.push({
      id: 'legacy-zakat-uang',
      category: transaction.category === 'multi_item' ? 'fitrah_uang' : transaction.category,
      jiwaCount: Number(transaction.jiwaCount ?? 0),
      amountUang: Number(transaction.zakatUangAmount),
      amountBerasKg: 0,
    });
  }
  if (Number(transaction?.zakatBerasKg ?? 0) > 0) {
    fallback.push({
      id: 'legacy-zakat-beras',
      category: 'fitrah_beras',
      jiwaCount: Number(transaction.jiwaCount ?? 0),
      amountUang: 0,
      amountBerasKg: Number(transaction.zakatBerasKg),
    });
  }
  if (Number(transaction?.infakAmount ?? 0) > 0) {
    fallback.push({
      id: 'legacy-infak',
      category: 'infak_sedekah',
      jiwaCount: 0,
      amountUang: Number(transaction.infakAmount),
      amountBerasKg: 0,
    });
  }
  return fallback;
}

export function formatThermalEscPosText(masjid, transaction, options = {}) {
  const divider = '--------------------------------';
  const items = resolveReceiptItems(transaction);

  const headerTitle =
    masjid?.receiptConfig?.headerTitle || `PANITIA ZIS RAMADHAN ${masjid.hijriYear}`;
  const headerSubtitle =
    masjid?.receiptConfig?.headerSubtitle || masjid.name.toUpperCase();
  const footerDua =
    masjid?.receiptConfig?.footerDua ||
    "Ajarakallahu fima a'thaita wa baraka laka fima abqaita";
  const footerNote =
    masjid?.receiptConfig?.footerNote || 'Jazakumullahu Khairan Katsiran';

  const lines = [
    headerTitle,
    headerSubtitle,
    masjid.address,
    divider,
  ];

  if (options.isReprint) {
    lines.push('*** CETAK ULANG ***');
    lines.push(divider);
  }

  lines.push(
    `No  : ${transaction.receiptNo}`,
    `Tgl : ${formatReceiptDate(transaction.createdAt)}`,
    `Amil: ${transaction.amilName}`,
    divider,
    `Muzakki: ${transaction.muzakkiName}`,
  );

  if (transaction.jiwaCount > 0) {
    lines.push(`Jiwa   : ${transaction.jiwaCount} Jiwa`);
  }

  lines.push(`Metode : ${transaction.paymentMethod}`, divider);

  items.forEach((item) => {
    const suffix =
      item.jiwaCount > 0
        ? item.category === 'fidyah'
          ? ` (${item.jiwaCount}h)`
          : ` (${item.jiwaCount}j)`
        : '';
    const left = `${itemShortLabel(item.category)}${suffix}`;
    const right =
      Number(item.amountUang ?? 0) > 0
        ? formatRp(item.amountUang)
        : formatKgValue(item.amountBerasKg);
    lines.push(padRow(left, right));
  });

  const hasUang = Number(transaction.totalUang ?? 0) > 0;
  const hasBeras = Number(transaction.zakatBerasKg ?? 0) > 0;

  lines.push(divider);
  if (hasUang) {
    lines.push(padRow('TOTAL UANG', formatRp(transaction.totalUang)));
  }
  if (hasBeras) {
    lines.push(padRow('TOTAL BERAS', formatKgValue(transaction.zakatBerasKg)));
  }
  lines.push(
    padRow('STATUS', `[${transaction.status}]`),
    divider,
    footerDua,
    footerNote,
    '',
  );

  return lines.join('\n');
}

export async function printWebBluetooth(masjid, transaction, options = {}) {
  const simulateMode = options.simulateMode || 'auto';
  const deviceName = masjid?.printer?.deviceName || 'BT-Thermal-58mm';
  const payloadText = formatThermalEscPosText(masjid, transaction, options);

  await delay(480);

  const shouldFail =
    simulateMode === 'failure' ||
    (simulateMode === 'auto' && !masjid?.printer?.connected);

  if (shouldFail) {
    return {
      ok: false,
      method: 'web_bluetooth',
      deviceName,
      bytesSent: 0,
      message: `Gagal terhubung ke printer Bluetooth ${deviceName}. Pastikan perangkat aktif atau gunakan RawBT.`,
      timestamp: new Date().toISOString(),
    };
  }

  return {
    ok: true,
    method: 'web_bluetooth',
    deviceName,
    bytesSent: payloadText.length,
    message: `${options.isReprint ? 'Cetak ulang' : 'Struk'} 58mm berhasil dicetak ke ${deviceName}.`,
    timestamp: new Date().toISOString(),
  };
}

export async function printRawBtFallback(masjid, transaction, options = {}) {
  const simulateMode = options.simulateMode || 'auto';
  const payloadText = formatThermalEscPosText(masjid, transaction, options);
  const encoded = encodeUtf8Base64(payloadText);
  const intentUrl = `rawbt:base64,${encoded}`;

  await delay(320);

  if (simulateMode === 'failure') {
    return {
      ok: false,
      method: 'rawbt_fallback',
      intentUrl,
      message: 'Gagal membuka layanan RawBT. Periksa aplikasi RawBT Print Service di perangkat.',
      timestamp: new Date().toISOString(),
    };
  }

  return {
    ok: true,
    method: 'rawbt_fallback',
    intentUrl,
    message: `Payload ESC/POS (${payloadText.length} byte) siap dikirim via RawBT.`,
    timestamp: new Date().toISOString(),
  };
}

export function buildWhatsAppReceiptUrl(masjid, transaction) {
  const items = resolveReceiptItems(transaction);

  const headerTitle =
    masjid?.receiptConfig?.headerTitle || `KUITANSI ZIS RAMADHAN ${masjid.hijriYear}`;
  const headerSubtitle =
    masjid?.receiptConfig?.headerSubtitle || `${masjid.name} (${masjid.city})`;
  const footerNote =
    masjid?.receiptConfig?.footerNote || 'Jazakumullahu Khairan Katsiran.';

  const itemLines = items.map((item) => {
    const suffix =
      item.jiwaCount > 0
        ? item.category === 'fidyah'
          ? ` (${item.jiwaCount} hari)`
          : ` (${item.jiwaCount} jiwa)`
        : '';
    const amountText =
      Number(item.amountUang ?? 0) > 0
        ? formatRp(item.amountUang)
        : formatKgValue(item.amountBerasKg);
    return `- ${itemShortLabel(item.category)}${suffix}: ${amountText}`;
  });

  const hasUang = Number(transaction.totalUang ?? 0) > 0;
  const hasBeras = Number(transaction.zakatBerasKg ?? 0) > 0;
  const totalParts = [];
  if (hasUang) totalParts.push(formatRp(transaction.totalUang));
  if (hasBeras) totalParts.push(formatKgValue(transaction.zakatBerasKg));

  const messageLines = [
    `*${headerTitle}*`,
    headerSubtitle,
    `No: ${transaction.receiptNo}`,
    `Tanggal: ${formatReceiptDate(transaction.createdAt)}`,
    `Muzakki: ${transaction.muzakkiName}${
      transaction.jiwaCount > 0 ? ` (${transaction.jiwaCount} Jiwa)` : ''
    }`,
    ...itemLines,
    `TOTAL: ${totalParts.join(' + ')} (${transaction.status})`,
    '',
    `_${footerNote}_`,
  ];

  const message = messageLines.join('\n');
  const rawDigits = String(transaction.phone || '').replace(/\D/g, '');
  let normalizedPhone = '';
  if (rawDigits.startsWith('0')) {
    normalizedPhone = `62${rawDigits.slice(1)}`;
  } else if (rawDigits.startsWith('62')) {
    normalizedPhone = rawDigits;
  } else if (rawDigits.length >= 9) {
    normalizedPhone = rawDigits;
  }

  const encodedText = encodeURIComponent(message);
  const url = normalizedPhone
    ? `https://wa.me/${normalizedPhone}?text=${encodedText}`
    : `https://wa.me/?text=${encodedText}`;

  return {
    url,
    message,
    normalizedPhone,
  };
}
