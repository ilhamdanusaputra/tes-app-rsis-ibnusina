<x-layouts.app :title="'Asesmen Rawat Jalan'">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex flex-col gap-2">
            <h2 class="text-lg font-semibold text-slate-900">Asesmen Rawat Jalan</h2>
            <p class="text-sm text-slate-600">
                Pasien: <span class="font-semibold text-slate-800">{{ $visit->patient->name }}</span>
                · Kunjungan {{ $visit->visit_date->translatedFormat('d M Y') }}
                · {{ $visit->clinic->name }}
            </p>
        </div>

        <form action="{{ route('assessments.store', $visit) }}" method="POST" class="space-y-8">
            @csrf
            @include('assessments.partials.form', ['visit' => $visit])
        </form>
    </section>
</x-layouts.app>
