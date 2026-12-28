<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kendala Halaman | OpenDonasi')</title>
    <meta name="robots" content="noindex">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Inter (standar Metronic) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Error Page Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/css/error-pages.css') }}">
    @yield('styles')
</head>

<body class="min-h-screen flex items-center justify-center p-4 antialiased">

    <!-- Konten Utama Card -->
    <main class="w-full flex justify-center py-6">
        <section class="card w-full text-center px-5 sm:px-10 pt-12 pb-9" style="max-width: 720px;">

            <!-- Ilustrasi interaktif -->
            <div class="illus-wrap" id="interactive-illustration" title="Klik untuk menyiram dan menumbuhkan harapan!">
                <svg id="plant" class="w-36 h-36" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg"
                    aria-label="Ilustrasi benih harapan">
                    <!-- Tanah -->
                    <ellipse cx="100" cy="166" rx="58" ry="8" fill="#009ef7" opacity="0.15" />
                    <path d="M 52 162 Q 80 156 100 160 T 148 162" stroke="#009ef7" stroke-width="3"
                        stroke-linecap="round" opacity="0.45" />

                    <!-- Angka Status Code samar -->
                    <text x="100" y="98" text-anchor="middle" font-family="Inter, Arial, sans-serif" font-size="58"
                        font-weight="700" fill="#009ef7" opacity="0.14">@hasSection('svg_code')@yield('svg_code')@elseif(View::hasSection('code'))@yield('code')@elseif(View::hasSection('svg_left'))@yield('svg_left')@yield('svg_right')@else 404 @endif</text>

                    <!-- Batang -->
                    <path d="M 100 160 Q 98 122 100 88" stroke="#009ef7" stroke-width="5" stroke-linecap="round" />

                    <!-- Daun -->
                    <path id="leaf-left" class="plant-part" d="M 99 130 C 74 126 68 106 98 114" fill="#50cd89" />
                    <path id="leaf-right" class="plant-part" d="M 101 112 C 126 108 132 88 102 96" fill="#7ee0a8" />

                    <!-- Hati harapan -->
                    <g id="flower-heart" class="plant-part">
                        <path
                            d="M 100 84 C 100 72 82 62 82 76 C 82 88 100 98 100 98 C 100 98 118 88 118 76 C 118 62 100 72 100 84 Z"
                            fill="#f1416c" />
                        <circle cx="100" cy="76" r="3" fill="#fff5f8" />
                    </g>

                    <!-- Tetes air -->
                    <g id="rain-drops" class="drip" style="opacity:0; transition: opacity .3s;">
                        <circle cx="90" cy="34" r="3.5" fill="#009ef7" />
                        <circle cx="100" cy="28" r="4" fill="#009ef7" />
                        <circle cx="110" cy="36" r="3" fill="#009ef7" />
                    </g>
                </svg>
                <span class="hint"><i class="fa-solid fa-hand-holding-droplet" style="color:var(--warning)"></i>&nbsp;
                    Klik untuk sirami harapan</span>
            </div>

            <div class="badge mb-4"><i></i> @yield('badge', 'Opss.. • Halaman Tidak Ditemukan')</div>

            <h1 class="text-2xl sm:text-4xl font-bold tracking-tight leading-tight mb-3">
                @yield('headline')
            </h1>
            <p class="font-medium mx-auto mb-7 text-base sm:text-lg" style="color:var(--muted); max-width: 520px;">
                @yield('message', 'Terjadi kendala pada halaman yang Anda tuju. Silakan kembali ke beranda atau coba beberapa saat lagi.')
            </p>

            <!-- CTA -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center gap-3">
                @section('actions')
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <i class="fa-solid fa-house"></i> Kembali ke Beranda
                    </a>
                    <button type="button" onclick="openDonateModal()" class="btn btn-danger-light">
                        <i class="fa-solid fa-heart"></i> Salurkan Donasi Sekarang
                    </button>
                @show
            </div>

            <div class="divider my-7">Atau kunjungi</div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="{{ url('/') }}" class="link-item">
                    <span class="symbol sym-primary"><i class="fa-solid fa-hand-holding-heart"></i></span>
                    Program Donasi
                </a>
                <a href="{{ url('/dns-admin') }}" class="link-item">
                    <span class="symbol sym-success"><i class="fa-solid fa-gauge-high"></i></span>
                    Portal Admin
                </a>
                <a href="https://opendonasi.id" target="_blank" rel="noopener" class="link-item">
                    <span class="symbol sym-warning"><i class="fa-regular fa-envelope"></i></span>
                    Hubungi Kami
                </a>
            </div>
        </section>
    </main>

    <!-- MODAL DONASI CEPAT -->
    <div id="donate-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4"
        onclick="if(event.target===this)closeDonateModal()">
        <div id="modal-container" class="card w-full p-6 sm:p-8"
            style="max-width: 520px; max-height: 92vh; overflow-y: auto;">
            <button type="button" onclick="closeDonateModal()" aria-label="Tutup"
                class="absolute top-5 right-5 w-9 h-9 rounded-md grid place-items-center border-0 cursor-pointer"
                style="background:var(--bg); color:var(--muted); z-index:2;">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="text-center mb-6">
                <div class="symbol sym-danger mx-auto mb-3" style="width:56px;height:56px;font-size:1.35rem;">
                    <i class="fa-solid fa-heart-circle-check"></i>
                </div>
                <h3 class="text-xl font-bold">Salurkan Kebaikan Cepat</h3>
                <p class="text-sm mt-1" style="color:var(--muted)">Ubah momen ini menjadi berkah nyata bagi saudara kita
                    yang membutuhkan.</p>
            </div>

            <form onsubmit="handleDonationSubmit(event)" class="space-y-4">
                <div>
                    <label class="form-label" for="modal-amount">Nominal Donasi (Rp)</label>
                    <input type="number" id="modal-amount" required min="10000" placeholder="10000" class="form-control"
                        style="font-size:1.1rem; font-weight:700;">
                    <div class="flex flex-wrap gap-2 mt-2.5">
                        <button type="button" class="chip" onclick="setAmount(10000, this)">Rp 10.000</button>
                        <button type="button" class="chip" onclick="setAmount(50000, this)">Rp 50.000</button>
                        <button type="button" class="chip" onclick="setAmount(100000, this)">Rp 100.000</button>
                        <button type="button" class="chip" onclick="setAmount(250000, this)">Rp 250.000</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" required placeholder="Hamba Allah / Nama Anda" class="form-control">
                    </div>
                    <div>
                        <label class="form-label">Email / WhatsApp</label>
                        <input type="text" required placeholder="0812xxx / email@..." class="form-control">
                    </div>
                </div>

                <div>
                    <label class="form-label">Metode Pembayaran</label>
                    <select class="form-control">
                        <option>QRIS Instan (GoPay, OVO, ShopeePay, DANA)</option>
                        <option>Transfer Bank Otomatis (BCA, Mandiri, BSI, BRI)</option>
                        <option>Virtual Account &amp; Kartu Kredit</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Doa / Pesan Kebaikan <span
                            style="color:var(--muted); font-weight:500;">(opsional)</span></label>
                    <textarea rows="2" placeholder="Tuliskan doa singkat Anda..." class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-full">
                    <i class="fa-solid fa-lock"></i> Lanjutkan Pembayaran Aman
                </button>
            </form>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast-message" class="fixed bottom-6 right-6 z-[60] px-5 py-4 rounded-lg flex items-center gap-3"
        style="max-width: 360px;">
        <span class="symbol sym-success shrink-0" style="width:34px;height:34px;"><i
                class="fa-solid fa-check"></i></span>
        <div class="text-sm font-medium" id="toast-text">Terima kasih! Kebaikan Anda sangat berarti.</div>
    </div>

    <!-- Error Page Scripts -->
    <script src="{{ asset('assets/js/error-pages.js') }}"></script>
    @yield('scripts')
</body>

</html>
