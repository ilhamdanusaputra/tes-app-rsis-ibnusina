@php
    $patient = $visit->patient ?? null;
    $selectedVisitDate = old('visit_date', isset($visit) ? $visit->visit_date?->format('Y-m-d') : null);
    $selectedClinicId = old('clinic_id', $visit->clinic_id ?? '');
    $selectedDoctorId = old('doctor_id', $visit->doctor_id ?? '');
    $selectedPaymentMethodId = old('payment_method_id', $visit->payment_method_id ?? '');
@endphp

<div class="grid gap-8 lg:grid-cols-[1.2fr,0.8fr]">
    <section class="space-y-5">
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Data Pasien</h3>
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <label class="space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-700">Nama Pasien</span>
                <input type="text" name="name" value="{{ old('name', $patient?->name) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Tanggal Lahir</span>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $patient?->date_of_birth?->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Jenis Kelamin</span>
                <select name="gender" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                    <option value="">Pilih jenis kelamin</option>
                    @foreach (['Laki-laki', 'Perempuan'] as $gender)
                        <option value="{{ $gender }}" @selected(old('gender', $patient?->gender) === $gender)>{{ $gender }}</option>
                    @endforeach
                </select>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">No HP</span>
                <input type="text" name="phone_number" value="{{ old('phone_number', $patient?->phone_number) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2 md:col-span-2">
                <span class="text-sm font-medium text-slate-700">Alamat</span>
                <textarea name="address" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">{{ old('address', $patient?->address) }}</textarea>
            </label>
        </div>
    </section>

    <section class="space-y-5 rounded-3xl bg-slate-50 p-5">
        <div>
            <h3 class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Data Kunjungan</h3>
            <p class="mt-2 text-sm text-slate-600">
                Opsi poli, dokter, dan jenis pembayaran dikelola dari menu master data di sidebar.
            </p>
        </div>

        <div class="grid gap-5">
            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Tanggal Kunjungan</span>
                <input type="date" name="visit_date" value="{{ $selectedVisitDate }}" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Poli Tujuan</span>
                <select name="clinic_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                    <option value="">Pilih poli</option>
                    @foreach ($clinics as $clinic)
                        <option value="{{ $clinic->id }}" @selected((string) $selectedClinicId === (string) $clinic->id)>{{ $clinic->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Dokter</span>
                <select name="doctor_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                    <option value="">Pilih dokter</option>
                    @foreach ($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected((string) $selectedDoctorId === (string) $doctor->id)>{{ $doctor->name }}</option>
                    @endforeach
                </select>
            </label>

            <label class="space-y-2">
                <span class="text-sm font-medium text-slate-700">Jenis Pembayaran</span>
                <select name="payment_method_id" class="w-full rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm focus:border-cyan-500 focus:outline-none focus:ring-4 focus:ring-cyan-100">
                    <option value="">Pilih pembayaran</option>
                    @foreach ($paymentMethods as $paymentMethod)
                        <option value="{{ $paymentMethod->id }}" @selected((string) $selectedPaymentMethodId === (string) $paymentMethod->id)>{{ $paymentMethod->name }}</option>
                    @endforeach
                </select>
            </label>
        </div>
    </section>
</div>

<div class="flex flex-col gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('patients.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
        Kembali ke daftar
    </a>

    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-cyan-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-800">
        Simpan Data
    </button>
</div>
