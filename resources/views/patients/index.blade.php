<x-layouts.app :title="'Daftar Pendaftaran Pasien'">
    <section class="space-y-6">
        <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Daftar Pendaftaran Pasien</h2>
                <p class="mt-1 text-sm text-slate-600">Pantau identitas pasien dan status kunjungan rawat jalan dari satu layar kerja.</p>
            </div>

            <a href="{{ route('patients.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
                Daftar Rawat Jalan
            </a>
        </div>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-slate-600">
                            <th class="px-4 py-3 font-semibold">Pasien</th>
                            <th class="px-4 py-3 font-semibold">Kunjungan</th>
                            <th class="px-4 py-3 font-semibold">Poli</th>
                            <th class="px-4 py-3 font-semibold">Dokter</th>
                            <th class="px-4 py-3 font-semibold">Pembayaran</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($visits as $visit)
                            <tr class="align-top">
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-slate-900">{{ $visit->patient->name }}</p>
                                    <p class="text-slate-600">{{ $visit->patient->gender }} · {{ $visit->patient->phone_number }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $visit->patient->address }}</p>
                                </td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->visit_date->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->clinic->name }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->doctor->name }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->paymentMethod->name }}</td>
                                <td class="px-4 py-4">
                                    <span @class([
                                        'inline-flex rounded-full px-3 py-1 text-xs font-semibold capitalize',
                                        'bg-amber-100 text-amber-700' => $visit->status === \App\Models\Visit::STATUS_REGISTERED,
                                        'bg-emerald-100 text-emerald-700' => $visit->status === \App\Models\Visit::STATUS_ASSESSED,
                                        'bg-rose-100 text-rose-700' => $visit->status === \App\Models\Visit::STATUS_CANCELLED,
                                    ])>
                                        {{ $visit->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex max-w-[148px] flex-wrap gap-3">
                                        @if ($visit->assessment)
                                            <a
                                                href="{{ route('assessments.edit', $visit->assessment) }}"
                                                title="Edit asesmen"
                                                aria-label="Edit asesmen"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-cyan-200 text-cyan-700 transition hover:bg-cyan-50"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9"/>
                                                    <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4z"/>
                                                </svg>
                                                <span class="sr-only">Edit asesmen</span>
                                            </a>
                                        @elseif ($visit->status !== \App\Models\Visit::STATUS_CANCELLED)
                                            <a
                                                href="{{ route('assessments.create', $visit) }}"
                                                title="Isi asesmen"
                                                aria-label="Isi asesmen"
                                                class="inline-flex items-center justify-center rounded-2xl border border-cyan-200 px-3 py-2 text-xs font-semibold text-cyan-700 transition hover:bg-cyan-50"
                                            >
                                                Isi asesmen
                                            </a>
                                        @endif
                                        <a
                                            href="{{ route('patients.edit', $visit) }}"
                                            title="Edit data pasien"
                                            aria-label="Edit data pasien"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-300 text-slate-700 transition hover:bg-slate-100"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4z"/>
                                            </svg>
                                            <span class="sr-only">Edit data pasien</span>
                                        </a>
                                        <a
                                            href="{{ route('assessments.history', $visit->patient) }}"
                                            title="Lihat riwayat"
                                            aria-label="Lihat riwayat"
                                            class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-300 text-slate-700 transition hover:bg-slate-100"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M3 12a9 9 0 1 0 3-6.7"/>
                                                <path d="M3 3v6h6"/>
                                                <path d="M12 7v5l3 3"/>
                                            </svg>
                                            <span class="sr-only">Lihat riwayat</span>
                                        </a>
                                        <form action="{{ route('patients.cancel', $visit) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                title="Batalkan kunjungan"
                                                aria-label="Batalkan kunjungan"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-rose-200 text-rose-700 transition hover:bg-rose-50"
                                            >
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M18 6 6 18"/>
                                                    <path d="m6 6 12 12"/>
                                                </svg>
                                                <span class="sr-only">Batalkan kunjungan</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                                    Belum ada data pendaftaran pasien.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-4 py-4">
                {{ $visits->links() }}
            </div>
        </section>
    </section>
</x-layouts.app>
