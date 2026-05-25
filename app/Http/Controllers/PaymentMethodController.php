<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentMethodRequest;
use App\Http\Requests\UpdatePaymentMethodRequest;
use App\Models\PaymentMethod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    /**
     * Display a listing of payment methods.
     */
    public function index(): View
    {
        return view('master-data.payment-methods.index', [
            'paymentMethods' => PaymentMethod::query()
                ->withCount('visits')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new payment method.
     */
    public function create(): View
    {
        return view('master-data.payment-methods.create', [
            'paymentMethod' => new PaymentMethod,
        ]);
    }

    /**
     * Store a newly created payment method.
     */
    public function store(StorePaymentMethodRequest $request): RedirectResponse
    {
        PaymentMethod::query()->create($request->validated());

        return redirect()
            ->route('master-data.payment-methods.index')
            ->with('status', 'Data jenis pembayaran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified payment method.
     */
    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('master-data.payment-methods.edit', [
            'paymentMethod' => $paymentMethod,
        ]);
    }

    /**
     * Update the specified payment method.
     */
    public function update(UpdatePaymentMethodRequest $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $paymentMethod->update($request->validated());

        return redirect()
            ->route('master-data.payment-methods.index')
            ->with('status', 'Data jenis pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified payment method.
     */
    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->visits()->exists()) {
            return redirect()
                ->route('master-data.payment-methods.index')
                ->withErrors([
                    'payment_method' => 'Jenis pembayaran tidak dapat dihapus karena sudah dipakai pada data kunjungan.',
                ]);
        }

        $paymentMethod->delete();

        return redirect()
            ->route('master-data.payment-methods.index')
            ->with('status', 'Data jenis pembayaran berhasil dihapus.');
    }
}
