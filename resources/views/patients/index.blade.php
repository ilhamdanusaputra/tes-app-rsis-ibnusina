<x-layouts.app :title="'Daftar Pendaftaran Pasien'">
    <section class="space-y-6">
        <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Daftar Pendaftaran Pasien</h2>
                <p class="mt-1 text-sm text-slate-600">Pantau identitas pasien dan status kunjungan rawat jalan dari satu layar kerja.</p>
            </div>

            <a href="{{ route('patients.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
                Tambah Pendaftaran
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
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('patients.edit', $visit) }}" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                            Edit
                                        </a>
                                        @if ($visit->assessment)
                                            <a href="{{ route('assessments.edit', $visit->assessment) }}" class="rounded-xl border border-cyan-200 px-3 py-2 text-xs font-semibold text-cyan-700 transition hover:bg-cyan-50">
                                                Edit asesmen
                                            </a>
                                        @elseif ($visit->status !== \App\Models\Visit::STATUS_CANCELLED)
                                            <a href="{{ route('assessments.create', $visit) }}" class="rounded-xl border border-cyan-200 px-3 py-2 text-xs font-semibold text-cyan-700 transition hover:bg-cyan-50">
                                                Isi asesmen
                                            </a>
                                        @endif
                                        <a href="{{ route('assessments.history', $visit->patient) }}" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                            Riwayat
                                        </a>
                                        <form action="{{ route('patients.cancel', $visit) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                                Batalkan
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
