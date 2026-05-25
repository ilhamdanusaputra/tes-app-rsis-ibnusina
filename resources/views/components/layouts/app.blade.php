<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Rawat Jalan' }}</title>
        @if (! app()->runningUnitTests())
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="min-h-screen bg-slate-100 text-slate-900 lg:h-screen lg:overflow-hidden">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(8,145,178,0.16),_transparent_24%),radial-gradient(circle_at_bottom_right,_rgba(14,165,233,0.12),_transparent_24%),linear-gradient(to_bottom,_#f8fafc,_#e2e8f0)] lg:flex lg:h-screen">
            <aside class="w-full shrink-0 border-b border-slate-200/70 bg-slate-950/95 px-4 py-4 text-slate-100 shadow-xl shadow-cyan-950/10 backdrop-blur sm:px-6 lg:h-screen lg:w-[320px] lg:overflow-y-auto lg:border-b-0 lg:border-r lg:border-white/10 lg:px-5 lg:py-5">
                <div class="mx-auto flex h-full max-w-sm flex-col rounded-[28px] border border-white/8 bg-[linear-gradient(180deg,rgba(15,23,42,0.96),rgba(15,23,42,0.88))] p-5 shadow-[inset_0_1px_0_rgba(255,255,255,0.05)]">
                    <div class="rounded-[26px] border border-white/10 bg-white/5 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-cyan-300">Aplikasi Tes IT RSI Ibnu Sina</p>
                        <h1 class="mt-3 text-[2rem] font-semibold leading-tight text-white">Pencatatan Rawat Jalan Pasien</h1>
                        <p class="mt-3 text-sm leading-6 text-slate-300">Silahkan pilih menu di bawah ini untuk melanjutkan.</p>
                    </div>

                    <div class="mt-4 rounded-[24px] border border-white/10 bg-white/[0.06] p-4 text-sm text-slate-200">
                        <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.28em] text-cyan-300">{{ auth()->user()->role }}</p>
                    </div>

                    <nav class="mt-6 flex-1 space-y-6 text-sm">
                        <div class="space-y-2">
                            <p class="px-3 text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Operasional</p>
                            <a href="{{ route('patients.index') }}" @class([
                                'flex items-center justify-between rounded-2xl border px-4 py-3.5 transition',
                                'border-cyan-300/60 bg-cyan-400 text-slate-950 shadow-[0_12px_30px_rgba(34,211,238,0.22)]' => request()->routeIs('patients.*', 'assessments.*'),
                                'border-transparent text-slate-200 hover:border-white/10 hover:bg-white/8 hover:text-white' => ! request()->routeIs('patients.*', 'assessments.*'),
                            ])>
                                <span>Pendaftaran</span>
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-current/20 bg-white/20" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M9 3h6"/>
                                        <path d="M10 3v4"/>
                                        <path d="M14 3v4"/>
                                        <path d="M5 8h14"/>
                                        <rect x="4" y="5" width="16" height="15" rx="2"/>
                                        <path d="M8 12h3"/>
                                        <path d="M8 16h8"/>
                                    </svg>
                                </span>
                            </a>
                            @can('view-reports')
                                <a href="{{ route('reports.visits') }}" @class([
                                    'flex items-center justify-between rounded-2xl border px-4 py-3.5 transition',
                                    'border-cyan-300/60 bg-cyan-400 text-slate-950 shadow-[0_12px_30px_rgba(34,211,238,0.22)]' => request()->routeIs('reports.*'),
                                    'border-transparent text-slate-200 hover:border-white/10 hover:bg-white/8 hover:text-white' => ! request()->routeIs('reports.*'),
                                ])>
                                    <span>Laporan</span>
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-current/20 bg-white/20" aria-hidden="true">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M3 3v18h18"/>
                                            <path d="M7 14 10 11 13 13 17 8"/>
                                            <path d="M17 8h-3"/>
                                            <path d="M17 8v3"/>
                                        </svg>
                                    </span>
                                </a>
                            @endcan
                        </div>

                        @can('manage-master-data')
                            <div class="space-y-2">
                                <p class="px-3 text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Master Data</p>
                                <a href="{{ route('master-data.clinics.index') }}" @class([
                                    'block rounded-2xl border px-4 py-3.5 transition',
                                    'border-white/20 bg-white text-slate-950 shadow-[0_10px_24px_rgba(15,23,42,0.18)]' => request()->routeIs('master-data.clinics.*'),
                                    'border-transparent text-slate-200 hover:border-white/10 hover:bg-white/8 hover:text-white' => ! request()->routeIs('master-data.clinics.*'),
                                ])>
                                    Master Data Poli
                                </a>
                                <a href="{{ route('master-data.doctors.index') }}" @class([
                                    'block rounded-2xl border px-4 py-3.5 transition',
                                    'border-white/20 bg-white text-slate-950 shadow-[0_10px_24px_rgba(15,23,42,0.18)]' => request()->routeIs('master-data.doctors.*'),
                                    'border-transparent text-slate-200 hover:border-white/10 hover:bg-white/8 hover:text-white' => ! request()->routeIs('master-data.doctors.*'),
                                ])>
                                    Master Data Dokter
                                </a>
                                <a href="{{ route('master-data.payment-methods.index') }}" @class([
                                    'block rounded-2xl border px-4 py-3.5 transition',
                                    'border-white/20 bg-white text-slate-950 shadow-[0_10px_24px_rgba(15,23,42,0.18)]' => request()->routeIs('master-data.payment-methods.*'),
                                    'border-transparent text-slate-200 hover:border-white/10 hover:bg-white/8 hover:text-white' => ! request()->routeIs('master-data.payment-methods.*'),
                                ])>
                                    Master Data Jenis Pembayaran
                                </a>
                            </div>
                        @endcan
                    </nav>

                    <div class="mt-6 space-y-3">
                        <div class="rounded-2xl border border-white/8 bg-white/[0.03] px-4 py-3 text-xs leading-5 text-slate-400">
                            Data operasional dan master data memakai shell yang sama agar ritme visual tetap konsisten di semua halaman.
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-slate-100 transition hover:bg-white/10">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="min-w-0 flex-1 px-4 py-4 sm:px-6 lg:h-screen lg:overflow-y-auto lg:px-8 lg:py-6">
                <div class="mx-auto flex max-w-[1320px] flex-col gap-5">
                    <div class="rounded-[32px] border border-white/70 bg-white/88 p-4 shadow-[0_20px_60px_rgba(148,163,184,0.18)] backdrop-blur sm:p-6 lg:p-8">
                        <x-flash-message />
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
