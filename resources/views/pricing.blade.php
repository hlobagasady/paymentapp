<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket Langganan | KasirFnB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: '#14532d',
                        leaf: '#16a34a',
                        mint: '#22c55e',
                        moss: '#dcfce7',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        soft: '0 28px 80px rgba(20, 83, 45, 0.12)',
                    },
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top,_#f0fdf4_0%,_#ffffff_42%,_#f8fafc_100%)] font-sans text-slate-900">
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 left-1/2 h-[30rem] w-[30rem] -translate-x-1/2 rounded-full bg-green-300/30 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-[22rem] w-[22rem] rounded-full bg-emerald-200/40 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-7xl px-6 py-12 lg:py-16">
        <div class="mb-10 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-3xl">
                <p class="mb-3 text-sm font-semibold uppercase tracking-[0.35em] text-green-700">KasirFnB</p>
                <h1 class="text-4xl font-extrabold tracking-tight text-slate-950 lg:text-5xl">Pilih Paket yang Cocok untuk Bisnismu</h1>
                <p class="mt-3 text-lg leading-8 text-slate-600">
                    Mulai dari versi demo gratis untuk coba alur kasir, lalu upgrade ke paket penuh saat bisnis siap pakai semua fitur operasional.
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   class="inline-flex items-center rounded-2xl border border-green-200 bg-white px-5 py-3 text-sm font-semibold text-green-800 shadow-sm transition hover:border-green-300 hover:bg-green-50">
                    {{ auth()->check() ? 'Kembali ke Dashboard' : 'Masuk ke Aplikasi' }}
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <section class="rounded-[2rem] border border-slate-200 bg-white p-6 shadow-soft">
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Demo</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-950">Gratis</h2>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">Cocok untuk coba</span>
                </div>
                <div class="mb-6">
                    <div class="text-5xl font-extrabold text-slate-950">Rp0</div>
                    <p class="mt-2 text-slate-500">Tanpa biaya, fokus untuk lihat experience produk.</p>
                </div>
                <ul class="space-y-3 text-sm text-slate-700">
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Kelola produk dan katalog menu</li>
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Input transaksi dan cetak struk</li>
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Dashboard demo untuk lihat performa dasar</li>
                    <li class="flex gap-3"><span class="font-bold text-slate-300">•</span> Fitur gudang, pengeluaran, laporan, dan cashflow masih dikunci</li>
                </ul>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                   class="mt-8 inline-flex w-full justify-center rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 font-semibold text-slate-700 transition hover:bg-slate-200">
                    Lanjut Pakai Demo
                </a>
            </section>

            <section class="relative overflow-hidden rounded-[2rem] border border-green-300 bg-[linear-gradient(180deg,_#166534_0%,_#15803d_55%,_#14532d_100%)] p-6 text-white shadow-[0_32px_90px_rgba(22,163,74,0.24)]">
                <div class="absolute right-0 top-0 rounded-bl-2xl bg-lime-300 px-4 py-2 text-xs font-bold uppercase tracking-wider text-green-950">Paling Dicari</div>
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-green-100/90">Full Version</p>
                        <h2 class="mt-1 text-2xl font-bold">Starter</h2>
                    </div>
                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-green-50">Bulanan</span>
                </div>
                <div class="mb-6">
                    <div class="text-5xl font-extrabold">Rp199rb</div>
                    <p class="mt-2 text-green-100/85">per outlet / bulan</p>
                </div>
                <ul class="space-y-3 text-sm text-green-50">
                    <li class="flex gap-3"><span class="font-bold text-lime-200">&#10003;</span> Semua fitur demo</li>
                    <li class="flex gap-3"><span class="font-bold text-lime-200">&#10003;</span> Bahan baku, resep, dan stok otomatis</li>
                    <li class="flex gap-3"><span class="font-bold text-lime-200">&#10003;</span> Pengeluaran, kategori biaya, cashflow</li>
                    <li class="flex gap-3"><span class="font-bold text-lime-200">&#10003;</span> Laporan, export Excel/PDF, insight lanjutan</li>
                    <li class="flex gap-3"><span class="font-bold text-lime-200">&#10003;</span> Support setup dan onboarding awal</li>
                </ul>
                <a href="{{ config('demo.upgrade_url') }}"
                   target="_blank"
                   rel="noopener"
                   class="mt-8 inline-flex w-full justify-center rounded-2xl bg-white px-4 py-3 font-bold text-green-800 transition hover:bg-green-50">
                    Pilih Paket Starter
                </a>
            </section>

            <section class="rounded-[2rem] border border-green-100 bg-[#f7fcf8] p-6 shadow-soft">
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Custom</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-950">Business</h2>
                    </div>
                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">Untuk multi outlet</span>
                </div>
                <div class="mb-6">
                    <div class="text-5xl font-extrabold text-slate-950">Custom</div>
                    <p class="mt-2 text-slate-500">Disesuaikan kebutuhan bisnis.</p>
                </div>
                <ul class="space-y-3 text-sm text-slate-700">
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Semua fitur Full Version</li>
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Penyesuaian branding dan pricing page</li>
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Bantuan deployment dan training tim</li>
                    <li class="flex gap-3"><span class="font-bold text-green-600">&#10003;</span> Cocok untuk banyak kasir / outlet</li>
                </ul>
                <a href="{{ config('demo.upgrade_url') }}"
                   target="_blank"
                   rel="noopener"
                   class="mt-8 inline-flex w-full justify-center rounded-2xl border border-green-200 bg-white px-4 py-3 font-semibold text-green-800 transition hover:bg-green-50">
                    Konsultasi Paket Business
                </a>
            </section>
        </div>

        <div class="mt-10 flex flex-col gap-4 rounded-[2rem] border border-green-100 bg-white/90 px-6 py-5 shadow-soft lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-lg font-bold text-slate-950">Mau lihat full flow sebelum beli?</p>
                <p class="mt-1 text-sm text-slate-600">Kami bisa bantu demo langsung, setup sample data, dan jelaskan paket yang paling cocok untuk operasional Anda.</p>
            </div>
            <a href="{{ config('demo.upgrade_url') }}"
               target="_blank"
               rel="noopener"
               class="inline-flex items-center justify-center rounded-2xl bg-green-600 px-5 py-3 font-bold text-white transition hover:bg-green-700">
                Hubungi untuk Subscribe
            </a>
        </div>
    </div>
</body>
</html>

