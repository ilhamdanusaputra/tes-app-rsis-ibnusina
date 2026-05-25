<x-layouts.app :title="'Riwayat Asesmen Pasien'">
    <section class="space-y-6">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Riwayat Asesmen Pasien</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $patient->name }} · {{ $patient->gender }} · {{ $patient->phone_number }}</p>
        </div>

        <section class="space-y-4">
            @forelse ($visits as $visit)
                <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-3 border-b border-slate-100 pb-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-cyan-700">{{ $visit->visit_date->translatedFormat('d M Y') }}</p>
                            <h3 class="text-base font-semibold text-slate-900">{{ $visit->assessment->initial_diagnosis }}</h3>
                            <p class="text-sm text-slate-600">{{ $visit->clinic->name }} · {{ $visit->doctor->name }}</p>
                        </div>

                        <a href="{{ route('assessments.edit', $visit->assessment) }}" class="inline-flex rounded-2xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                            Edit asesmen
                        </a>
                    </div>

                    <dl class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Keluhan</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ $visit->assessment->chief_complaint }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Tekanan Darah</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ $visit->assessment->blood_pressure }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Suhu</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ $visit->assessment->body_temperature }} °C</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Berat</dt>
                            <dd class="mt-1 text-sm text-slate-700">{{ $visit->assessment->body_weight }} kg</dd>
                        </div>
                    </dl>

                    <div class="mt-4 grid gap-4 lg:grid-cols-2">
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Terapi</p>
                            <p class="mt-2 text-sm text-slate-700">{{ $visit->assessment->therapy }}</p>
                        </div>
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Catatan Dokter</p>
                            <p class="mt-2 text-sm text-slate-700">{{ $visit->assessment->doctor_notes ?: '-' }}</p>
                        </div>
                    </div>
                </article>
            @empty
                <section class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500 shadow-sm">
                    Belum ada riwayat asesmen untuk pasien ini.
                </section>
            @endforelse
        </section>
    </section>
</x-layouts.app>
