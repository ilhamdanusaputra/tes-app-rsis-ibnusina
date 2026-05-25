<x-layouts.app :title="'Edit Pendaftaran Pasien'">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Edit Pendaftaran Pasien</h2>
            <p class="mt-1 text-sm text-slate-600">Perbarui identitas pasien dan rincian kunjungan tanpa menghilangkan riwayat.</p>
        </div>

        <form action="{{ route('patients.update', $visit) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            @include('patients.partials.form', ['visit' => $visit])
        </form>
    </section>
</x-layouts.app>
