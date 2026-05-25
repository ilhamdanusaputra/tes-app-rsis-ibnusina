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
    <body class="min-h-screen bg-slate-100 text-slate-900">
        <div class="min-h-screen bg-[radial-gradient(circle_at_top_left,_rgba(8,145,178,0.16),_transparent_26%),radial-gradient(circle_at_bottom_right,_rgba(14,165,233,0.1),_transparent_22%),linear-gradient(to_bottom,_#f8fafc,_#e2e8f0)]">
            <div class="mx-auto flex min-h-screen max-w-7xl flex-col gap-6 px-4 py-4 sm:px-6 lg:flex-row lg:px-8">
                <aside class="w-full shrink-0 rounded-[28px] border border-cyan-100 bg-slate-950/95 p-5 text-slate-100 shadow-xl shadow-cyan-950/10 backdrop-blur lg:sticky lg:top-4 lg:w-80 lg:self-start">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.32em] text-cyan-300">Rawat Jalan</p>
                        <h1 class="mt-3 text-2xl font-semibold text-white">Pencatatan Pasien</h1>
                        <p class="mt-2 text-sm leading-6 text-slate-300">Navigasi operasional untuk pendaftaran, laporan, dan pemeliharaan master data rawat jalan.</p>
                    </div>

                    <nav class="mt-6 space-y-6 text-sm">
                        <div class="space-y-2">
                            <p class="px-3 text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Operasional</p>
                            <a href="{{ route('patients.index') }}" @class([
                                'flex items-center justify-between rounded-2xl px-4 py-3 transition',
                                'bg-cyan-500 text-slate-950 shadow-lg shadow-cyan-500/25' => request()->routeIs('patients.*', 'assessments.*'),
                                'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('patients.*', 'assessments.*'),
                            ])>
                                <span>Pendaftaran</span>
                                <span class="text-xs font-semibold uppercase tracking-[0.24em]">RJ</span>
                            </a>
                            <a href="{{ route('reports.visits') }}" @class([
                                'flex items-center justify-between rounded-2xl px-4 py-3 transition',
                                'bg-cyan-500 text-slate-950 shadow-lg shadow-cyan-500/25' => request()->routeIs('reports.*'),
                                'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('reports.*'),
                            ])>
                                <span>Laporan</span>
                                <span class="text-xs font-semibold uppercase tracking-[0.24em]">Data</span>
                            </a>
                        </div>

                        <div class="space-y-2">
                            <p class="px-3 text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Master Data</p>
                            <a href="{{ route('master-data.clinics.index') }}" @class([
                                'block rounded-2xl px-4 py-3 transition',
                                'bg-white text-slate-950 shadow-lg shadow-slate-950/20' => request()->routeIs('master-data.clinics.*'),
                                'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('master-data.clinics.*'),
                            ])>
                                Master Data Poli
                            </a>
                            <a href="{{ route('master-data.doctors.index') }}" @class([
                                'block rounded-2xl px-4 py-3 transition',
                                'bg-white text-slate-950 shadow-lg shadow-slate-950/20' => request()->routeIs('master-data.doctors.*'),
                                'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('master-data.doctors.*'),
                            ])>
                                Master Data Dokter
                            </a>
                            <a href="{{ route('master-data.payment-methods.index') }}" @class([
                                'block rounded-2xl px-4 py-3 transition',
                                'bg-white text-slate-950 shadow-lg shadow-slate-950/20' => request()->routeIs('master-data.payment-methods.*'),
                                'text-slate-200 hover:bg-white/10 hover:text-white' => ! request()->routeIs('master-data.payment-methods.*'),
                            ])>
                                Master Data Jenis Pembayaran
                            </a>
                        </div>
                    </nav>
                </aside>

                <main class="min-w-0 flex-1 py-1">
                    <div class="rounded-[32px] border border-white/70 bg-white/90 p-4 shadow-lg shadow-slate-200/70 backdrop-blur sm:p-6 lg:p-8">
                        <x-flash-message />
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>
