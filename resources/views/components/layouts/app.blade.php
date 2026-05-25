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
        <div class="min-h-screen bg-[radial-gradient(circle_at_top,_rgba(14,116,144,0.08),_transparent_40%),linear-gradient(to_bottom,_#f8fafc,_#e2e8f0)]">
            <header class="border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.3em] text-cyan-700">Rawat Jalan</p>
                        <h1 class="text-xl font-semibold text-slate-900">Pencatatan Pasien</h1>
                    </div>

                    <nav class="flex flex-wrap gap-2 text-sm font-medium">
                        <a href="{{ route('patients.index') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('patients.*') ? 'bg-cyan-700 text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300' }}">
                            Pendaftaran
                        </a>
                        <a href="{{ route('reports.visits') }}" class="rounded-full px-4 py-2 transition {{ request()->routeIs('reports.*') ? 'bg-cyan-700 text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300' }}">
                            Laporan
                        </a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <x-flash-message />
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
