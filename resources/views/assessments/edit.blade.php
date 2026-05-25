<x-layouts.app :title="'Edit Asesmen Rawat Jalan'">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6 flex flex-col gap-2">
            <h2 class="text-lg font-semibold text-slate-900">Edit Asesmen Rawat Jalan</h2>
            <p class="text-sm text-slate-600">
                Pasien: <span class="font-semibold text-slate-800">{{ $visit->patient->name }}</span>
                · Dokter {{ $visit->doctor->name }}
            </p>
        </div>

        <form action="{{ route('assessments.update', $assessment) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            @include('assessments.partials.form', ['assessment' => $assessment, 'visit' => $visit])
        </form>
    </section>
</x-layouts.app>
