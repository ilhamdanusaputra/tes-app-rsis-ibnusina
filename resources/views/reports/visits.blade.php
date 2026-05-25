<x-layouts.app :title="'Laporan Kunjungan'">
    <section class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Laporan Kunjungan</h2>
            <p class="mt-1 text-sm text-slate-600">Filter laporan berdasarkan pasien, tanggal, dokter, diagnosis, dan status kunjungan.</p>
        </div>

        <form action="{{ route('reports.visits') }}" method="GET" class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-4 lg:grid-cols-5">
                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Nama Pasien</span>
                    <input type="text" name="patient_name" value="{{ request('patient_name') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Tanggal Kunjungan</span>
                    <input type="date" name="visit_date" value="{{ request('visit_date') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Dokter</span>
                    <select name="doctor_id" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                        <option value="">Semua dokter</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" @selected((string) request('doctor_id') === (string) $doctor->id)>{{ $doctor->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Diagnosis</span>
                    <input type="text" name="diagnosis" value="{{ request('diagnosis') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">Status</span>
                    <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                        <option value="">Semua status</option>
                        @foreach ([\App\Models\Visit::STATUS_REGISTERED, \App\Models\Visit::STATUS_ASSESSED, \App\Models\Visit::STATUS_CANCELLED] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:justify-between">
                <p class="text-sm font-semibold text-slate-700">Total Kunjungan: {{ $totalVisits }}</p>
                <div class="flex gap-3">
                    <a href="{{ route('reports.visits') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Reset
                    </a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-slate-600">
                            <th class="px-4 py-3 font-semibold">Tanggal Kunjungan</th>
                            <th class="px-4 py-3 font-semibold">Nama Pasien</th>
                            <th class="px-4 py-3 font-semibold">Poli</th>
                            <th class="px-4 py-3 font-semibold">Dokter</th>
                            <th class="px-4 py-3 font-semibold">Diagnosis Awal</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($visits as $visit)
                            <tr>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->visit_date->translatedFormat('d M Y') }}</td>
                                <td class="px-4 py-4 font-medium text-slate-900">{{ $visit->patient->name }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->clinic->name }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->doctor->name }}</td>
                                <td class="px-4 py-4 text-slate-700">{{ $visit->assessment?->initial_diagnosis ?? '-' }}</td>
                                <td class="px-4 py-4">
                                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold capitalize text-slate-700">
                                        {{ $visit->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    @if ($visit->assessment)
                                        <a
                                            href="{{ route('assessments.edit', $visit->assessment) }}"
                                            class="inline-flex items-center justify-center rounded-2xl border border-cyan-200 px-3 py-2 text-xs font-semibold text-cyan-700 transition hover:bg-cyan-50"
                                        >
                                            Detail assessment
                                        </a>
                                    @else
                                        <span class="text-xs font-medium text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                                    Tidak ada data kunjungan yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</x-layouts.app>
