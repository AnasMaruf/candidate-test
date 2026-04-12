<?php

namespace Tests\Unit\Http\Requests;

use App\Http\Requests\CltLayer\StoreCltLayerRequest;
use App\Http\Requests\CltLayup\StoreCltLayupRequest;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class FormRequestValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_supplier_form_request_requires_name(): void
    {
        $validator = Validator::make([], (new StoreSupplierRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }

    public function test_layup_form_request_rejects_invalid_status(): void
    {
        $supplier = Supplier::factory()->create();

        $validator = Validator::make([
            'supplier_id' => $supplier->id,
            'name' => 'Panel',
            'thickness' => '100mm',
            'ply_count' => 3,
            'species_grade' => 'Spruce / No. 2',
            'revision' => 'Rev 1',
            'status' => 'invalid',
        ], (new StoreCltLayupRequest)->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('status', $validator->errors()->toArray());
    }

    public function test_layer_form_request_accepts_valid_payload(): void
    {
        $layup = CltLayup::factory()->create();

        $validator = Validator::make([
            'clt_layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 35,
            'width' => 120,
            'angle' => 90,
            'grade' => 'C24',
        ], (new StoreCltLayerRequest)->rules());

        $this->assertFalse($validator->fails());
    }
}
