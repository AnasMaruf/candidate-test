<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CltLayerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_update_and_delete_layer(): void
    {
        $user = User::factory()->create();
        $layup = CltLayup::factory()->create();

        $createResponse = $this
            ->actingAs($user)
            ->post(route('clt-layer.store'), [
                'clt_layup_id' => $layup->id,
                'layer_order' => 1,
                'thickness' => 35,
                'width' => 120,
                'angle' => 0,
                'grade' => 'C24',
            ]);

        $layer = CltLayer::query()->firstOrFail();

        $createResponse->assertRedirect(route('clt-layup.show', $layup));
        $this->assertDatabaseHas('clt_layers', [
            'id' => $layer->id,
            'layer_order' => 1,
        ]);

        $updateResponse = $this
            ->actingAs($user)
            ->put(route('clt-layer.update', $layer), [
                'clt_layup_id' => $layup->id,
                'layer_order' => 2,
                'thickness' => 40,
                'width' => 140,
                'angle' => 90,
                'grade' => 'C16',
            ]);

        $updateResponse->assertRedirect(route('clt-layup.show', $layup));
        $this->assertDatabaseHas('clt_layers', [
            'id' => $layer->id,
            'layer_order' => 2,
            'angle' => 90,
            'grade' => 'C16',
        ]);

        $deleteResponse = $this
            ->actingAs($user)
            ->delete(route('clt-layer.destroy', $layer));

        $deleteResponse->assertRedirect(route('clt-layup.show', $layup));
        $this->assertDatabaseMissing('clt_layers', [
            'id' => $layer->id,
        ]);
    }

    public function test_layer_store_validation_rejects_invalid_angle(): void
    {
        $user = User::factory()->create();
        $layup = CltLayup::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from(route('clt-layer.create'))
            ->post(route('clt-layer.store'), [
                'clt_layup_id' => $layup->id,
                'layer_order' => 1,
                'thickness' => 35,
                'width' => 120,
                'angle' => 45,
                'grade' => 'C24',
            ]);

        $response
            ->assertRedirect(route('clt-layer.create'))
            ->assertSessionHasErrors(['angle']);
    }
}
