<x-layouts.app :title="'Tambah Poli'">
    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-[0.28em] text-cyan-700">Master Data</p>
            <h2 class="mt-2 text-lg font-semibold text-slate-900">Tambah Poli</h2>
            <p class="mt-1 text-sm text-slate-600">Tambahkan poli baru agar tersedia sebagai tujuan kunjungan pada form pendaftaran pasien.</p>
        </div>

        <form action="{{ route('master-data.clinics.store') }}" method="POST" class="space-y-8">
            @csrf
            @include('master-data.clinics.partials.form')
        </form>
    </section>
</x-layouts.app>
