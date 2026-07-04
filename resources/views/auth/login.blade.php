<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | KasirFnB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#16a34a', 50: '#f0fdf4', 100: '#dcfce7', 600: '#16a34a', 700: '#15803d' },
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="h-screen overflow-hidden bg-slate-950 font-sans text-slate-100">
    <div class="grid h-screen lg:grid-cols-2">
        <div class="hidden h-screen overflow-hidden bg-slate-950 lg:block">
            @if($loginPromo['hasImage'])
                <img
                    src="{{ $loginPromo['imageUrl'] }}"
                    alt="Promo produk"
                    class="h-full w-full object-cover"
                >
            @else
                <div class="h-full w-full bg-[radial-gradient(circle_at_top_left,_rgba(34,197,94,0.25),_transparent_35%),linear-gradient(145deg,#052e16,#0f172a_58%,#166534)]"></div>
            @endif
        </div>

        <div class="flex h-screen items-center justify-center overflow-hidden bg-slate-50 px-5 py-6 text-slate-900 lg:px-8">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden text-center">
                    <p class="text-2xl font-bold">KasirFnB</p>
                    <p class="text-sm text-slate-500 mt-1">Masuk untuk mulai bekerja.</p>
                </div>

                <div class="rounded-3xl bg-white border border-slate-200 shadow-xl shadow-slate-200/70 p-6 lg:p-7">
                    <div class="mb-5">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary-600">Masuk</p>
                        <h1 class="text-2xl font-bold mt-2">Akses dashboard Anda</h1>
                        <p class="text-sm text-slate-500 mt-2">Gunakan email dan password akun owner atau kasir.</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 rounded-2xl border border-primary-100 bg-primary-50 px-4 py-3 text-sm text-primary-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" autofocus
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-primary-500 focus:ring-4 focus:ring-primary-100 @error('email') border-red-400 @enderror"
                                placeholder="owner@kasirfnb.test">
                            @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                            <input type="password" name="password"
                                class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-primary-500 focus:ring-4 focus:ring-primary-100 @error('password') border-red-400 @enderror"
                                placeholder="Masukkan password">
                            @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>

                        <label class="flex items-center gap-3 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            Ingat saya di perangkat ini
                        </label>

                        <button type="submit" class="w-full rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
