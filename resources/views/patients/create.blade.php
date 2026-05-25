<x-layouts.app :title="'Pendaftaran Pasien Baru'">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Pendaftaran Pasien Baru</h2>
            <p class="mt-1 text-sm text-slate-600">Lengkapi identitas pasien dan data kunjungan pada satu formulir kerja.</p>
        </div>

        <form action="{{ route('patients.store') }}" method="POST" class="space-y-8">
            @csrf
            @include('patients.partials.form')
        </form>
    </section>
</x-layouts.app>
