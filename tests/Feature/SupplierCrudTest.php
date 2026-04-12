<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_and_delete_supplier(): void
    {
        $user = User::factory()->create();

        $createResponse = $this
            ->actingAs($user)
            ->post(route('supplier.store'), [
                'name' => 'Nordic Timber',
            ]);

        $supplier = Supplier::query()->firstOrFail();

        $createResponse
            ->assertRedirect(route('supplier.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Nordic Timber',
        ]);

        $updateResponse = $this
            ->actingAs($user)
            ->put(route('supplier.update', $supplier), [
                'name' => 'Nordic Timber Updated',
            ]);

        $updateResponse
            ->assertRedirect(route('supplier.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Nordic Timber Updated',
        ]);

        $deleteResponse = $this
            ->actingAs($user)
            ->delete(route('supplier.destroy', $supplier));

        $deleteResponse
            ->assertRedirect(route('supplier.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('suppliers', [
            'id' => $supplier->id,
        ]);
    }

    public function test_store_supplier_uses_form_request_validation(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('supplier.create'))
            ->post(route('supplier.store'), [
                'name' => '',
            ]);

        $response
            ->assertRedirect(route('supplier.create'))
            ->assertSessionHasErrors(['name']);
    }

    public function test_supplier_show_uses_route_model_binding(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->get('/supplier/999999')
            ->assertNotFound();
    }
}
