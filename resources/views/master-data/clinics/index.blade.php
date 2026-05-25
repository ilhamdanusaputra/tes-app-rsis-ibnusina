<x-layouts.app :title="'Master Data Poli'">
    <section class="space-y-6">
        <div class="flex flex-col gap-4 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.28em] text-cyan-700">Master Data</p>
                <h2 class="mt-2 text-lg font-semibold text-slate-900">Master Data Poli</h2>
                <p class="mt-1 text-sm text-slate-600">Kelola daftar poli tujuan yang tersedia untuk pendaftaran kunjungan rawat jalan.</p>
            </div>

            <a href="{{ route('master-data.clinics.create') }}" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
                Tambah Poli
            </a>
        </div>

        <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr class="text-left text-slate-600">
                            <th class="px-4 py-3 font-semibold">Nama Poli</th>
                            <th class="px-4 py-3 font-semibold">Dipakai Kunjungan</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($clinics as $clinic)
                            <tr>
                                <td class="px-4 py-4 font-medium text-slate-900">{{ $clinic->name }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $clinic->visits_count }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('master-data.clinics.edit', $clinic) }}" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                            Edit
                                        </a>
                                        <form action="{{ route('master-data.clinics.destroy', $clinic) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-12 text-center text-slate-500">Belum ada data poli.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </section>
</x-layouts.app>
