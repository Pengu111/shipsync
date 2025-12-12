{{-- resources/views/shipsync-profile.blade.php --}}
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ShipSync — Jasa Trucking, Logistics & Sistem Operasional</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[var(--color-bg)] text-[var(--color-ink)] antialiased overflow-x-hidden">

  {{-- GLOW BACKGROUND GLOBAL --}}
  <div class="fixed inset-0 -z-10 pointer-events-none">
    <div class="absolute -top-52 -left-52 w-[720px] h-[720px] rounded-full bg-[var(--color-brand)]/25 blur-[140px]"></div>
    <div class="absolute top-20 -right-52 w-[680px] h-[680px] rounded-full bg-cyan-400/15 blur-[150px]"></div>
    <div class="absolute bottom-[-280px] left-1/3 w-[760px] h-[760px] rounded-full bg-indigo-500/10 blur-[170px]"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-white/0 via-white/0 to-white/40"></div>
  </div>

  {{-- HEADER (floating) --}}
  <header class="no-print sticky top-0 z-50 mx-3 md:mx-6 mt-3 md:mt-6 reveal">
    <div class="rounded-2xl shadow-[var(--shadow-card)] border border-white/40 bg-white/70 backdrop-blur">
      <div class="px-4 md:px-6 py-3 flex items-center justify-between">
        <a href="#home" class="flex items-center gap-2">
          <div class="relative">
            <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-[var(--color-brand)]/60 to-cyan-400/60 blur-xl opacity-60"></div>
            <div class="relative size-9 rounded-xl grid place-items-center text-white font-black bg-[var(--color-brand)]">
              SS
            </div>
          </div>
          <div class="leading-tight">
            <div class="font-semibold text-slate-900">ShipSync</div>
            <div class="text-xs text-slate-500">Jasa Logistics & Sistem Operasional</div>
          </div>
        </a>

        <nav class="hidden md:flex items-center gap-5 text-sm text-slate-600">
          <a class="hover:text-slate-900" href="#about">Tentang</a>
          <a class="hover:text-slate-900" href="#services">Jasa</a>
          <a class="hover:text-slate-900" href="#pricing">Pricing</a>
          <a class="hover:text-slate-900" href="#workflow">Cara Kerja</a>
          <a class="hover:text-slate-900" href="#portfolio">Portofolio</a>
          <a class="hover:text-slate-900" href="#contact">Kontak</a>
        </nav>

        <div class="flex items-center gap-2">
          <a href="{{ route('login') }}"
             class="hidden md:inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[var(--color-brand)]
                    shadow-[0_0_44px_rgba(11,59,145,.35)] hover:shadow-[0_0_70px_rgba(11,59,145,.55)] transition">
            Login
          </a>

          <button id="burger" type="button"
                  class="md:hidden inline-flex items-center justify-center size-10 rounded-xl border border-slate-200 bg-white/80 hover:bg-white"
                  aria-label="Buka menu" aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
        </div>
      </div>

      {{-- MOBILE MENU --}}
      <div id="mobileMenu" class="md:hidden hidden border-t border-slate-100 px-4 py-3">
        <div class="grid gap-2 text-sm text-slate-700">
          <a class="py-2 hover:text-slate-900" href="#about">Tentang</a>
          <a class="py-2 hover:text-slate-900" href="#services">Jasa</a>
          <a class="py-2 hover:text-slate-900" href="#pricing">Pricing</a>
          <a class="py-2 hover:text-slate-900" href="#workflow">Cara Kerja</a>
          <a class="py-2 hover:text-slate-900" href="#portfolio">Portofolio</a>
          <a class="py-2 hover:text-slate-900" href="#contact">Kontak</a>

          <a href="#contact"
             class="mt-2 inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[var(--color-brand)]
                    shadow-[0_0_44px_rgba(11,59,145,.35)] hover:shadow-[0_0_70px_rgba(11,59,145,.55)] transition">
            Minta Penawaran
          </a>
        </div>
      </div>
    </div>
  </header>

  <main id="home" class="px-3 md:px-6">

    {{-- HERO --}}
    <section class="max-w-6xl mx-auto mt-6 md:mt-8">
      <div class="grid lg:grid-cols-2 gap-5 items-stretch">

        {{-- HERO COPY (glow wrapper) --}}
        <div class="relative reveal-left">
          <div class="absolute -inset-1 rounded-3xl bg-gradient-to-r from-[var(--color-brand)]/35 to-cyan-400/25 blur-2xl opacity-70"></div>

          <div class="relative bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 md:p-8">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full
                        bg-[var(--color-brand)]/10 text-[var(--color-brand)]
                        ring-1 ring-[var(--color-brand)]/25
                        shadow-[0_0_30px_rgba(11,59,145,.18)] text-xs font-semibold">
              <span class="size-2 rounded-full bg-[var(--color-brand)]"></span>
              Trucking • Logistics • Sistem Operasional
            </div>

            <h1 class="mt-4 text-3xl md:text-4xl font-black tracking-tight text-slate-900">
              Kami bantu bisnis kamu jalan <span class="text-[var(--color-brand)]">rapi</span> —
              dari pengiriman sampai laporan.
            </h1>

            <p class="mt-3 text-slate-600 leading-relaxed">
              ShipSync adalah website pribadi yang menawarkan:
              <b>jasa pengiriman</b> dan <b>jasa pembuatan sistem operasional</b> (Order, POD, Invoice, AR, Payroll, Expense, Depresiasi, Jurnal, Laporan).
              Tujuan kami: data rapi, bukti lengkap, dan keputusan bisnis lebih cepat.
            </p>

            <div class="mt-5 flex flex-wrap gap-2">
              <a href="#contact"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[var(--color-brand)]
                        shadow-[0_0_44px_rgba(11,59,145,.35)] hover:shadow-[0_0_70px_rgba(11,59,145,.55)]
                        transition">
                Konsultasi Gratis
              </a>

              <a href="#services"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold
                        border border-slate-200 bg-white/80 hover:bg-white transition">
                Lihat Jasa
              </a>

              <a href="#workflow"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold
                        border border-slate-200 bg-white/80 hover:bg-white transition">
                Cara Kerja
              </a>

              <a href="#pricing"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold
                        border border-slate-200 bg-white/80 hover:bg-white transition">
                Lihat Pricing
              </a>
            </div>

            <div class="mt-6 grid grid-cols-3 gap-3">
              <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 hover:-translate-y-0.5 transition reveal">
                <div class="text-sm font-extrabold text-slate-900">Cepat</div>
                <div class="text-xs text-slate-600 mt-1">Respon & estimasi</div>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 hover:-translate-y-0.5 transition reveal">
                <div class="text-sm font-extrabold text-slate-900">Rapi</div>
                <div class="text-xs text-slate-600 mt-1">Dokumen & bukti</div>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 hover:-translate-y-0.5 transition reveal">
                <div class="text-sm font-extrabold text-slate-900">Terukur</div>
                <div class="text-xs text-slate-600 mt-1">Biaya & profit</div>
              </div>
            </div>
          </div>
        </div>

        {{-- HERO PREVIEW (glow wrapper) --}}
        <div class="relative reveal-right">
          <div class="absolute -inset-1 rounded-3xl bg-gradient-to-r from-cyan-400/20 to-[var(--color-brand)]/25 blur-2xl opacity-70"></div>

          <div class="relative bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 md:p-8">
            <div class="flex items-center justify-between">
              <div class="text-xs text-slate-600 inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/70 border border-slate-200">
                Preview workflow
              </div>
              <div class="flex gap-1.5">
                <span class="size-2.5 rounded-full bg-slate-200"></span>
                <span class="size-2.5 rounded-full bg-slate-200"></span>
                <span class="size-2.5 rounded-full bg-slate-200"></span>
              </div>
            </div>

            <div class="mt-5 grid gap-3">
              <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 reveal">
                <div class="text-xs text-slate-500">Order</div>
                <div class="text-sm font-semibold text-slate-900 mt-1">ORD-0031 • Bandung → Jakarta</div>
              </div>

              <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 flex items-center justify-between reveal">
                <div>
                  <div class="text-xs text-slate-500">Status</div>
                  <div class="text-sm font-semibold text-slate-900 mt-1">DONE</div>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                  POD Uploaded
                </span>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 reveal">
                  <div class="text-xs text-slate-500">Service</div>
                  <div class="text-sm font-semibold text-slate-900 mt-1">FTL-TR</div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 reveal">
                  <div class="text-xs text-slate-500">KM</div>
                  <div class="text-sm font-semibold text-slate-900 mt-1">780 km</div>
                </div>
              </div>

              <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 reveal">
                <div class="text-xs text-slate-500">Invoice</div>
                <div class="text-sm font-semibold text-slate-900 mt-1">Draft → Posted → Paid</div>
                <div class="text-xs text-slate-500 mt-1">Mark as Paid + Upload bukti</div>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 reveal">
                  <div class="text-xs text-slate-500">AR</div>
                  <div class="text-sm font-semibold text-slate-900 mt-1">Open → Closed</div>
                </div>
                <div class="rounded-2xl border border-slate-200 p-4 bg-white/70 reveal">
                  <div class="text-xs text-slate-500">Revenue</div>
                  <div class="text-sm font-semibold text-slate-900 mt-1">Recognized</div>
                </div>
              </div>

              <a href="#contact"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[var(--color-brand)]
                        shadow-[0_0_44px_rgba(11,59,145,.25)] hover:shadow-[0_0_70px_rgba(11,59,145,.45)] transition reveal">
                Booking Konsultasi
              </a>

              <p class="text-xs text-slate-500 reveal">
                *Preview ilustrasi untuk menunjukkan alur kerja & dokumentasi.
              </p>
            </div>
          </div>
        </div>

      </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="max-w-6xl mx-auto mt-10 md:mt-12 reveal">
      <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 md:p-8">
        <h2 class="text-2xl font-bold text-slate-900 reveal">Tentang ShipSync</h2>
        <p class="text-slate-600 mt-2 leading-relaxed reveal">
          Kami fokus membantu bisnis trucking/logistics agar alur kerja dan data keuangan lebih rapi:
          dokumen lengkap, kontrol piutang jelas, dan monitoring biaya operasional (maintenance, payroll, depresiasi).
        </p>

        <div class="mt-5 grid md:grid-cols-3 gap-3">
          <div class="rounded-2xl border border-slate-200 bg-white/70 p-5 hover:-translate-y-0.5 transition reveal-left">
            <div class="font-semibold text-slate-900">Operasional</div>
            <div class="text-sm text-slate-600 mt-1">Order, assign driver/truck, POD, bukti pembayaran.</div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-white/70 p-5 hover:-translate-y-0.5 transition reveal">
            <div class="font-semibold text-slate-900">Sistem</div>
            <div class="text-sm text-slate-600 mt-1">SOP digital: invoice, AR, status, histori, reporting.</div>
          </div>
          <div class="rounded-2xl border border-slate-200 bg-white/70 p-5 hover:-translate-y-0.5 transition reveal-right">
            <div class="font-semibold text-slate-900">Keuangan</div>
            <div class="text-sm text-slate-600 mt-1">OPEX (oli/ban/servis), payroll, depresiasi, laba rugi.</div>
          </div>
        </div>
      </div>
    </section>

    {{-- SERVICES --}}
    <section id="services" class="max-w-6xl mx-auto mt-10 md:mt-12 reveal">
      <div class="reveal">
        <h2 class="text-2xl font-bold text-slate-900">Jasa Kami</h2>
        <p class="text-slate-600 mt-2">Pilih sesuai kebutuhan: operasional, sistem, atau konsultasi.</p>
      </div>

      <div class="mt-4 grid md:grid-cols-3 gap-3">
        @php
          $services = [
            ['tag'=>'Logistics','title'=>'Jasa Pengiriman','desc'=>'Pengiriman sesuai rute & kebutuhan (FTL/EXP/RFR/HAZ/CON) dengan POD & dokumen rapi.'],
            ['tag'=>'System','title'=>'Pembuatan Sistem Operasional','desc'=>'Bangun sistem internal: Order, POD, Invoice, AR, Payroll, Expense, Depresiasi, Jurnal & Laporan.'],
            ['tag'=>'Consulting','title'=>'Konsultasi & Improvement','desc'=>'Rapikan database, standarisasi invoice/AR, dan buat reporting yang kamu butuh.'],
          ];
        @endphp

        @foreach($services as $i => $s)
          <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6
                      hover:-translate-y-1 hover:shadow-[0_22px_70px_rgba(2,6,23,.14)] transition
                      {{ $i === 0 ? 'reveal-left' : ($i === 1 ? 'reveal' : 'reveal-right') }}">
            <div class="inline-flex text-xs font-semibold px-3 py-1 rounded-full bg-white/70 border border-slate-200 text-slate-700">
              {{ $s['tag'] }}
            </div>
            <h3 class="mt-3 font-semibold text-slate-900">{{ $s['title'] }}</h3>
            <p class="text-slate-600 mt-2 text-sm leading-relaxed">{{ $s['desc'] }}</p>
          </div>
        @endforeach
      </div>
    </section>

    {{-- PRICING --}}
    <section id="pricing" class="max-w-6xl mx-auto mt-10 md:mt-12 reveal">
      <div class="text-center reveal">
        <h2 class="text-2xl font-bold text-slate-900">Pricing Jasa</h2>
        <p class="text-slate-600 mt-2">Pilihan paket biar jelas dari awal (bisa kamu ubah angkanya kapan saja).</p>
      </div>

      <div class="mt-5 grid md:grid-cols-3 gap-3">
        {{-- BASIC --}}
        <div class="relative reveal-left">
          <div class="absolute -inset-1 rounded-3xl bg-[var(--color-brand)]/12 blur-2xl opacity-70"></div>
          <div class="relative bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6">
            <div class="text-sm font-bold text-slate-900">Basic</div>
            <div class="text-xs text-slate-500 mt-1">Untuk mulai rapi tanpa ribet</div>

            <div class="mt-4">
              <div class="text-3xl font-black text-[var(--color-brand)]">Rp 2–5 jt</div>
              <div class="text-xs text-slate-500">/ proyek</div>
            </div>

            <ul class="mt-4 space-y-2 text-sm text-slate-600">
              <li>✔ Setup flow order sederhana</li>
              <li>✔ Input manual invoice</li>
              <li>✔ Upload POD & bukti dasar</li>
              <li>✔ Konsultasi 1x</li>
            </ul>

            <a href="#contact"
               class="mt-5 inline-flex w-full items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold
                      border border-slate-200 bg-white/80 hover:bg-white transition">
              Pilih Basic
            </a>
          </div>
        </div>

        {{-- PRO --}}
        <div class="relative reveal">
          <div class="absolute -inset-1 rounded-3xl bg-gradient-to-r from-[var(--color-brand)]/30 to-cyan-400/25 blur-2xl opacity-80"></div>
          <div class="relative bg-white/80 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/60 p-6">
            <span class="inline-flex text-xs font-semibold px-3 py-1 rounded-full bg-[var(--color-brand)] text-white">
              Paling Populer
            </span>

            <div class="mt-3 text-sm font-bold text-slate-900">Pro</div>
            <div class="text-xs text-slate-500 mt-1">Rapi operasional + siap laporan</div>

            <div class="mt-4">
              <div class="text-3xl font-black text-[var(--color-brand)]">Rp 8–15 jt</div>
              <div class="text-xs text-slate-500">/ proyek</div>
            </div>

            <ul class="mt-4 space-y-2 text-sm text-slate-600">
              <li>✔ Order → invoice otomatis (draft)</li>
              <li>✔ Post invoice + mark as paid</li>
              <li>✔ AR open/closed</li>
              <li>✔ Payroll driver + bonus KM</li>
              <li>✔ Expense + depresiasi</li>
              <li>✔ Training admin</li>
            </ul>

            <a href="#contact"
               class="mt-5 inline-flex w-full items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[var(--color-brand)]
                      shadow-[0_0_44px_rgba(11,59,145,.35)] hover:shadow-[0_0_70px_rgba(11,59,145,.55)] transition">
              Pilih Pro
            </a>
          </div>
        </div>

        {{-- ENTERPRISE --}}
        <div class="relative reveal-right">
          <div class="absolute -inset-1 rounded-3xl bg-cyan-400/12 blur-2xl opacity-70"></div>
          <div class="relative bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6">
            <div class="text-sm font-bold text-slate-900">Enterprise</div>
            <div class="text-xs text-slate-500 mt-1">Butuh custom & integrasi</div>

            <div class="mt-4">
              <div class="text-3xl font-black text-[var(--color-brand)]">Custom</div>
              <div class="text-xs text-slate-500">sesuai scope</div>
            </div>

            <ul class="mt-4 space-y-2 text-sm text-slate-600">
              <li>✔ Flow sesuai bisnis kamu</li>
              <li>✔ Integrasi API / microservice</li>
              <li>✔ Role & audit trail</li>
              <li>✔ Support & maintenance</li>
            </ul>

            <a href="#contact"
               class="mt-5 inline-flex w-full items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold
                      border border-slate-200 bg-white/80 hover:bg-white transition">
              Hubungi Kami
            </a>
          </div>
        </div>
      </div>

      <p class="mt-3 text-xs text-slate-500 text-center reveal">
        *Harga estimasi (range). Final tergantung scope, jumlah modul, dan kebutuhan laporan.
      </p>
    </section>

    {{-- WORKFLOW --}}
    <section id="workflow" class="max-w-6xl mx-auto mt-10 md:mt-12 reveal">
      <div class="reveal">
        <h2 class="text-2xl font-bold text-slate-900">Cara Kerja</h2>
        <p class="text-slate-600 mt-2">Step sederhana dari konsultasi hingga siap dipakai.</p>
      </div>

      @php
        $steps = [
          ['title'=>'Konsultasi kebutuhan','desc'=>'Ceritakan flow kamu sekarang + target hasil (operasional/laporan).'],
          ['title'=>'Rancang solusi','desc'=>'Kita tentukan modul yang dipakai dan standar data input.'],
          ['title'=>'Implementasi','desc'=>'Setup sistem/operasional, termasuk dokumentasi (POD/bukti bayar).'],
          ['title'=>'Training','desc'=>'Kami ajarkan cara pakai dan cara tarik laporan per periode.'],
          ['title'=>'Support','desc'=>'Penyesuaian minor jika ada perubahan operasional.'],
        ];
      @endphp

      <ol class="mt-4 grid gap-3">
        @foreach($steps as $i => $s)
          <li class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 flex gap-4
                     {{ $i % 2 === 0 ? 'reveal-left' : 'reveal-right' }}">
            <div class="shrink-0 size-10 rounded-xl grid place-items-center font-black text-[var(--color-brand)]
                        bg-[var(--color-brand)]/10 border border-[var(--color-brand)]/20">
              {{ $i+1 }}
            </div>
            <div>
              <h3 class="font-semibold text-slate-900">{{ $s['title'] }}</h3>
              <p class="text-slate-600 mt-1 text-sm leading-relaxed">{{ $s['desc'] }}</p>
            </div>
          </li>
        @endforeach
      </ol>
    </section>

    {{-- PORTFOLIO --}}
    <section id="portfolio" class="max-w-6xl mx-auto mt-10 md:mt-12 reveal">
      <div class="reveal">
        <h2 class="text-2xl font-bold text-slate-900">Portofolio</h2>
        <p class="text-slate-600 mt-2">Contoh hasil kerja (silakan ganti jadi real project kamu).</p>
      </div>

      <div class="mt-4 grid md:grid-cols-3 gap-3">
        <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 hover:-translate-y-1 transition reveal-left">
          <h3 class="font-semibold text-slate-900">Workflow Operasional</h3>
          <p class="text-sm text-slate-600 mt-2">Order → POD → Invoice Draft → Posted → Paid → Revenue.</p>
        </div>
        <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 hover:-translate-y-1 transition reveal">
          <h3 class="font-semibold text-slate-900">Payroll Driver</h3>
          <p class="text-sm text-slate-600 mt-2">Base salary + bonus per KM, accrual & payment journal.</p>
        </div>
        <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 hover:-translate-y-1 transition reveal-right">
          <h3 class="font-semibold text-slate-900">OPEX + Depresiasi</h3>
          <p class="text-sm text-slate-600 mt-2">Maintenance (oli/ban/servis) + penyusutan bulanan otomatis.</p>
        </div>
      </div>
    </section>

    {{-- CONTACT --}}
    <section id="contact" class="max-w-6xl mx-auto mt-10 md:mt-12 mb-10 md:mb-12 reveal">
      <div class="grid lg:grid-cols-2 gap-4">

        <div class="relative reveal-left">
          <div class="absolute -inset-1 rounded-3xl bg-gradient-to-r from-[var(--color-brand)]/25 to-cyan-400/20 blur-2xl opacity-70"></div>

          <div class="relative bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 md:p-8">
            <h2 class="text-2xl font-bold text-slate-900 reveal">Kontak</h2>
            <p class="text-slate-600 mt-2 leading-relaxed reveal">
              Kirim kebutuhan kamu. Aku balas dengan estimasi dan opsi solusi paling sederhana.
            </p>

            <div class="mt-5 grid sm:grid-cols-3 gap-3">
              <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 reveal">
                <div class="text-xs text-slate-500">Email</div>
                <div class="text-sm font-semibold text-slate-900 mt-1">hello@shipsync.co</div>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 reveal">
                <div class="text-xs text-slate-500">WhatsApp</div>
                <div class="text-sm font-semibold text-slate-900 mt-1">+62 8xx-xxxx-xxxx</div>
              </div>
              <div class="rounded-2xl border border-slate-200 bg-white/70 p-4 reveal">
                <div class="text-xs text-slate-500">Lokasi</div>
                <div class="text-sm font-semibold text-slate-900 mt-1">Batam, Indonesia</div>
              </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-2 reveal">
              <a href="#home"
                 class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold
                        border border-slate-200 bg-white/80 hover:bg-white transition">
                Kembali ke atas
              </a>
            </div>
          </div>
        </div>

        <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-6 md:p-8 reveal-right">
          <h3 class="font-semibold text-slate-900 reveal">Kirim pesan</h3>
          <p class="text-sm text-slate-600 mt-1 reveal">Demo form (nanti bisa dihubungkan ke email/WA API).</p>

          <form class="mt-4 grid gap-3" onsubmit="return false;">
            <label class="text-sm text-slate-600 reveal">
              Nama
              <input class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-blue-200"
                     type="text" placeholder="Nama kamu">
            </label>

            <label class="text-sm text-slate-600 reveal">
              Email
              <input class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-blue-200"
                     type="email" placeholder="nama@email.com">
            </label>

            <label class="text-sm text-slate-600 reveal">
              Kebutuhan
              <textarea class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 bg-white/80 focus:outline-none focus:ring-2 focus:ring-blue-200"
                        rows="4" placeholder="Contoh: butuh jasa pengiriman rute X, atau butuh sistem order-invoice-AR"></textarea>
            </label>

            <button id="fakeSubmit"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-white bg-[var(--color-brand)]
                           shadow-[0_0_44px_rgba(11,59,145,.25)] hover:shadow-[0_0_70px_rgba(11,59,145,.45)] transition reveal">
              Kirim
            </button>

            <p id="formHint" class="text-xs text-slate-500 reveal">*Belum terkirim (demo).</p>
          </form>
        </div>

      </div>
    </section>

    {{-- FOOTER --}}
    <footer class="max-w-6xl mx-auto pb-10 reveal">
      <div class="bg-white/75 backdrop-blur rounded-2xl shadow-[var(--shadow-card)] border border-white/50 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex items-center gap-3 reveal-left">
          <div class="relative">
            <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-[var(--color-brand)]/60 to-cyan-400/60 blur-xl opacity-55"></div>
            <div class="relative size-9 rounded-xl grid place-items-center text-white font-black bg-[var(--color-brand)]">SS</div>
          </div>
          <div>
            <div class="font-semibold text-slate-900">ShipSync</div>
            <div class="text-xs text-slate-500">Jasa Logistics & Sistem Operasional</div>
          </div>
        </div>

        <div class="flex flex-wrap gap-4 text-sm text-slate-600 reveal">
          <a class="hover:text-slate-900" href="#about">Tentang</a>
          <a class="hover:text-slate-900" href="#services">Jasa</a>
          <a class="hover:text-slate-900" href="#pricing">Pricing</a>
          <a class="hover:text-slate-900" href="#workflow">Cara Kerja</a>
          <a class="hover:text-slate-900" href="#contact">Kontak</a>
        </div>

        <div class="text-xs text-slate-500 reveal-right">© <span id="year"></span> ShipSync</div>
      </div>
    </footer>

  </main>
</body>
</html>
