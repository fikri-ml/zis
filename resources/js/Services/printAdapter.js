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

export function formatThermalEscPosText(masjid, transaction, options = {}) {
  const divider = '--------------------------------';
  const zakatLabel =
    transaction.category === 'zakat_maal'
      ? 'Zakat Maal'
      : transaction.category === 'fidyah'
        ? 'Fidyah'
        : 'Zakat Fitrah';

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
    lines.push(`Jumlah : ${transaction.jiwaCount} Jiwa`);
  }

  lines.push(`Metode : ${transaction.paymentMethod}`, divider);

  if (transaction.zakatUangAmount > 0) {
    lines.push(padRow(zakatLabel, formatRp(transaction.zakatUangAmount)));
  }
  if (transaction.zakatBerasKg > 0) {
    lines.push(padRow('Zakat Beras', formatKgValue(transaction.zakatBerasKg)));
  }
  if (transaction.infakAmount > 0) {
    lines.push(padRow('Infak/Sedekah', formatRp(transaction.infakAmount)));
  }

  const totalText =
    transaction.totalUang > 0
      ? formatRp(transaction.totalUang)
      : formatKgValue(transaction.zakatBerasKg);

  lines.push(
    divider,
    padRow('TOTAL', totalText),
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
  const zakatLabel =
    transaction.category === 'zakat_maal'
      ? 'Zakat Maal'
      : transaction.category === 'fidyah'
        ? 'Fidyah'
        : 'Zakat Fitrah';

  const headerTitle =
    masjid?.receiptConfig?.headerTitle || `KUITANSI ZIS RAMADHAN ${masjid.hijriYear}`;
  const headerSubtitle =
    masjid?.receiptConfig?.headerSubtitle || `${masjid.name} (${masjid.city})`;
  const footerNote =
    masjid?.receiptConfig?.footerNote || 'Jazakumullahu Khairan Katsiran.';

  const messageLines = [
    `*${headerTitle}*`,
    headerSubtitle,
    `No: ${transaction.receiptNo}`,
    `Tanggal: ${formatReceiptDate(transaction.createdAt)}`,
    `Muzakki: ${transaction.muzakkiName}${
      transaction.jiwaCount > 0 ? ` (${transaction.jiwaCount} Jiwa)` : ''
    }`,
    transaction.zakatUangAmount > 0
      ? `${zakatLabel}: ${formatRp(transaction.zakatUangAmount)}`
      : null,
    transaction.zakatBerasKg > 0
      ? `Zakat Beras: ${formatKgValue(transaction.zakatBerasKg)}`
      : null,
    transaction.infakAmount > 0
      ? `Infak / Sedekah: ${formatRp(transaction.infakAmount)}`
      : null,
    `TOTAL: ${
      transaction.totalUang > 0
        ? formatRp(transaction.totalUang)
        : formatKgValue(transaction.zakatBerasKg)
    } (${transaction.status})`,
    '',
    `_${footerNote}_`,
  ].filter((line) => line !== null);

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
