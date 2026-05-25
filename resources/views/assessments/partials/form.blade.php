@php
    $assessment = $assessment ?? null;
@endphp

<div class="grid gap-8 lg:grid-cols-[0.8fr,1.2fr]">
    <section class="space-y-5 rounded-3xl bg-slate-50 p-5">
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Ringkasan Kunjungan</h3>
        </div>

        <dl class="grid gap-4 text-sm text-slate-700">
            <div>
                <dt class="font-medium text-slate-500">Pasien</dt>
                <dd class="mt-1 font-semibold text-slate-900">{{ $visit->patient->name }}</dd>
            </div>
            <div>
                <dt class="font-medium text-slate-500">Tanggal Kunjungan</dt>
                <dd class="mt-1">{{ $visit->visit_date->translatedFormat('d M Y') }}</dd>
            </div>
            <div>
                <dt class="font-medium text-slate-500">Poli</dt>
                <dd class="mt-1">{{ $visit->clinic->name }}</dd>
            </div>
            <div>
                <dt class="font-medium text-slate-500">Dokter</dt>
                <dd class="mt-1">{{ $visit->doctor->name }}</dd>
            </div>
        </dl>
    </section>

    <section class="space-y-5">
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Data Asesmen</h3>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <label class="space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-700">Keluhan Utama</span>
                <textarea name="chief_complaint" rows="3" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">{{ old('chief_complaint', $assessment?->chief_complaint) }}</textarea>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Tekanan Darah</span>
                <input type="text" name="blood_pressure" value="{{ old('blood_pressure', $assessment?->blood_pressure) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Suhu Tubuh</span>
                <input type="number" step="0.1" name="body_temperature" value="{{ old('body_temperature', $assessment?->body_temperature) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Berat Badan</span>
                <input type="number" step="0.1" name="body_weight" value="{{ old('body_weight', $assessment?->body_weight) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Diagnosis Awal</span>
                <input type="text" name="initial_diagnosis" value="{{ old('initial_diagnosis', $assessment?->initial_diagnosis) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-700">Tindakan / Terapi</span>
                <textarea name="therapy" rows="3" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">{{ old('therapy', $assessment?->therapy) }}</textarea>
            </label>

            <label class="space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-700">Catatan Dokter</span>
                <textarea name="doctor_notes" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">{{ old('doctor_notes', $assessment?->doctor_notes) }}</textarea>
            </label>
        </div>
    </section>
</div>

<div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('patients.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Kembali ke daftar
    </a>

    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
        Simpan Asesmen
    </button>
</div>
