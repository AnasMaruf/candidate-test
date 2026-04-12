<?php

namespace Tests\Feature;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CltLayupCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_and_delete_layup(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();

        $createResponse = $this
            ->actingAs($user)
            ->post(route('clt-layup.store'), [
                'supplier_id' => $supplier->id,
                'name' => 'Wall Panel',
                'thickness' => '100mm',
                'ply_count' => 3,
                'species_grade' => 'Spruce / No. 2',
                'revision' => 'Rev 1',
                'status' => 'draft',
            ]);

        $layup = CltLayup::query()->firstOrFail();

        $createResponse->assertRedirect(route('supplier.show', $supplier));
        $this->assertDatabaseHas('clt_layups', [
            'id' => $layup->id,
            'name' => 'Wall Panel',
        ]);

        $updateResponse = $this
            ->actingAs($user)
            ->put(route('clt-layup.update', $layup), [
                'supplier_id' => $supplier->id,
                'name' => 'Floor Panel',
                'thickness' => '140mm',
                'ply_count' => 5,
                'species_grade' => 'Pine / C24',
                'revision' => 'Rev 2',
                'status' => 'active',
            ]);

        $updateResponse->assertRedirect(route('supplier.show', $supplier));
        $this->assertDatabaseHas('clt_layups', [
            'id' => $layup->id,
            'name' => 'Floor Panel',
            'status' => 'active',
        ]);

        $deleteResponse = $this
            ->actingAs($user)
            ->delete(route('clt-layup.destroy', $layup));

        $deleteResponse->assertRedirect(route('supplier.show', $supplier));
        $this->assertDatabaseMissing('clt_layups', [
            'id' => $layup->id,
        ]);
    }

    public function test_layup_store_validation_rejects_invalid_status(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('clt-layup.create'))
            ->post(route('clt-layup.store'), [
                'supplier_id' => $supplier->id,
                'name' => 'Wall Panel',
                'thickness' => '100mm',
                'ply_count' => 3,
                'species_grade' => 'Spruce / No. 2',
                'revision' => 'Rev 1',
                'status' => 'invalid',
            ]);

        $response
            ->assertRedirect(route('clt-layup.create'))
            ->assertSessionHasErrors(['status']);
    }
}
