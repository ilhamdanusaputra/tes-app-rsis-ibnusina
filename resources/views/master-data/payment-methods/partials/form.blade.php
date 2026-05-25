<div class="space-y-6">
    <label class="space-y-2">
        <span class="text-sm font-medium text-slate-700">Jenis Pembayaran</span>
        <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
    </label>
</div>

<div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('master-data.payment-methods.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Kembali ke daftar
    </a>

    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
        Simpan Data
    </button>
</div>
