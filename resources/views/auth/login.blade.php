<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login | Rawat Jalan</title>
        @if (! app()->runningUnitTests())
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.16),_transparent_34%),linear-gradient(to_bottom,_#e2e8f0,_#f8fafc)] text-slate-900">
        <main class="mx-auto flex min-h-screen max-w-6xl items-center justify-center px-4 py-10 sm:px-6">
            <div class="grid w-full max-w-5xl gap-6 lg:grid-cols-[1.2fr_0.9fr]">
                <section class="rounded-[36px] border border-slate-200/80 bg-slate-950 px-6 py-8 text-white shadow-[0_30px_80px_rgba(15,23,42,0.24)] sm:px-8 lg:px-10">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-cyan-300">Aplikasi RSI Ibnu Sina</p>
                    <h1 class="mt-4 max-w-xl text-3xl font-semibold leading-tight sm:text-4xl">Masuk untuk mengakses pencatatan rawat jalan.</h1>
                    <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300 sm:text-base">
                        Admin dapat mengelola seluruh data. Dokter hanya melihat kunjungan pasien miliknya dan mengisi asesmen pada kunjungan tersebut.
                    </p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                            <p class="text-sm font-semibold text-cyan-200">Akses Admin</p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">Kelola pendaftaran pasien, master data, laporan, dan asesmen lintas dokter.</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                            <p class="text-sm font-semibold text-cyan-200">Akses Dokter</p>
                            <p class="mt-2 text-sm leading-6 text-slate-300">Lihat pasien yang ditangani dan perbarui asesmen tanpa membuka data dokter lain.</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-[32px] border border-white/70 bg-white/90 p-6 shadow-[0_20px_60px_rgba(148,163,184,0.2)] backdrop-blur sm:p-8">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-cyan-700">Login</p>
                        <h2 class="mt-3 text-2xl font-semibold text-slate-950">Masuk ke sistem</h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Gunakan email dan password akun yang sudah terdaftar di sistem.</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100"
                            >
                            @error('email')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-100"
                            >
                        </div>

                        <label class="flex items-center gap-3 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                            <span>Ingat sesi login saya</span>
                        </label>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-950 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                            Masuk
                        </button>
                    </form>
                </section>
            </div>
        </main>
    </body>
</html>
