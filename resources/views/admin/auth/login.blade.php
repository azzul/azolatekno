<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin &mdash; Azolatekno</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
                    colors: {
                        brand: {
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                        },
                        navy: {
                            900: '#0b1528',
                            950: '#070d1a',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-navy-950 min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    <!-- Ambient Glow Background -->
    <div class="pointer-events-none absolute -top-40 -left-40 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-40 -right-40 w-96 h-96 bg-sky-500/10 rounded-full blur-3xl"></div>

    <div class="w-full max-w-md bg-navy-900 border border-slate-800 rounded-3xl p-8 shadow-2xl relative z-10 text-white">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <img src="{{ asset('img/azolatekno-square.webp') }}" alt="Azolatekno" class="h-16 w-16 mx-auto rounded-2xl shadow-lg ring-2 ring-brand-500/30 mb-4">
            <h1 class="text-2xl font-bold tracking-tight text-white">Azolatekno Panel</h1>
            <p class="text-xs text-slate-400 mt-1">Masuk untuk mengelola layanan, konten, dan SEO</p>
        </div>

        @if (session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-950/60 border border-red-500/40 text-red-300 text-xs flex items-center gap-3">
                <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('oauth_error'))
            <div class="mb-6 p-4 rounded-xl bg-red-950/60 border border-red-500/40 text-red-300 text-xs flex items-center gap-3">
                <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('oauth_error') }}</span>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-xs flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Google OAuth Button -->
        <a href="{{ route('admin.oauth.google') }}" class="w-full py-3.5 px-4 rounded-xl bg-white text-slate-800 hover:bg-slate-100 font-semibold text-sm flex items-center justify-center gap-3 transition shadow-md group">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
            </svg>
            <span class="group-hover:text-slate-900">Masuk dengan Akun Google</span>
        </a>

        <!-- Divider -->
        <div class="relative my-6 text-center">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-800"></div></div>
            <span class="relative px-3 bg-navy-900 text-xs text-slate-500 uppercase tracking-wider">Atau via Email</span>
        </div>

        <!-- Password Form -->
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Email Admin</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@azolatekno.com" class="w-full text-sm rounded-xl bg-slate-800/80 border-slate-700 text-white placeholder-slate-500 focus:border-brand-500 focus:ring-brand-500">
                @error('email')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 mb-1.5">Password</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full text-sm rounded-xl bg-slate-800/80 border-slate-700 text-white placeholder-slate-500 focus:border-brand-500 focus:ring-brand-500">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-slate-400">
                    <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-700 text-brand-600 focus:ring-brand-500">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ url('/') }}" class="text-slate-400 hover:text-white transition">Kembali ke Beranda</a>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-sm transition shadow-lg shadow-brand-600/30">
                Masuk ke Dasbor
            </button>
        </form>
    </div>
</body>
</html>
