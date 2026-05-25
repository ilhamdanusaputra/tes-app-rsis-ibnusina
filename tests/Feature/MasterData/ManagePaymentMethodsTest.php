<?php

namespace Tests\Feature\MasterData;

use App\Models\PaymentMethod;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagePaymentMethodsTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_method_listing_renders_seeded_rows(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $response = $this->get(route('master-data.payment-methods.index'));

        $response->assertOk();
        $response->assertSee('Master Data Jenis Pembayaran');
        $response->assertSee(PaymentMethod::query()->firstOrFail()->name);
    }

    public function test_creating_a_payment_method_persists_the_row(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('master-data.payment-methods.store'), [
            'name' => 'Perusahaan',
        ]);

        $response->assertRedirect(route('master-data.payment-methods.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('payment_methods', [
            'name' => 'Perusahaan',
        ]);
    }

    public function test_updating_a_payment_method_changes_the_stored_name(): void
    {
        $this->actingAsAdmin();

        $paymentMethod = PaymentMethod::factory()->create([
            'name' => 'Lama',
        ]);

        $response = $this->put(route('master-data.payment-methods.update', $paymentMethod), [
            'name' => 'Baru',
        ]);

        $response->assertRedirect(route('master-data.payment-methods.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('payment_methods', [
            'id' => $paymentMethod->id,
            'name' => 'Baru',
        ]);
    }

    public function test_payment_method_validation_rejects_duplicate_name(): void
    {
        $this->actingAsAdmin();

        PaymentMethod::factory()->create([
            'name' => 'BPJS',
        ]);

        $response = $this->from(route('master-data.payment-methods.create'))
            ->post(route('master-data.payment-methods.store'), [
                'name' => 'BPJS',
            ]);

        $response->assertRedirect(route('master-data.payment-methods.create'));
        $response->assertSessionHasErrors('name');
    }

    public function test_deleting_a_referenced_payment_method_is_blocked(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create();

        $response = $this->delete(route('master-data.payment-methods.destroy', $visit->paymentMethod));

        $response->assertRedirect(route('master-data.payment-methods.index'));
        $response->assertSessionHasErrors('payment_method');

        $this->assertDatabaseHas('payment_methods', [
            'id' => $visit->payment_method_id,
        ]);
    }
}
