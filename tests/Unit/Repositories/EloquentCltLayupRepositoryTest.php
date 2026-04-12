<?php

namespace Tests\Unit\Repositories;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Repositories\EloquentCltLayupRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EloquentCltLayupRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_repository_can_generate_unique_imported_name(): void
    {
        $supplier = Supplier::factory()->create();
        CltLayup::factory()->for($supplier)->create(['name' => 'Wall Panel']);
        CltLayup::factory()->for($supplier)->create(['name' => 'Wall Panel (imported)']);

        $repository = new EloquentCltLayupRepository;

        $duplicate = $repository->createDuplicateForSupplier($supplier, [
            'supplier_id' => $supplier->id,
            'name' => 'Wall Panel',
            'thickness' => '140mm',
            'ply_count' => 5,
            'species_grade' => 'Pine / C24',
            'revision' => 'Rev 2',
            'status' => 'active',
        ], 'Wall Panel');

        $this->assertSame('Wall Panel (imported) 2', $duplicate->name);
    }

    public function test_repository_filters_paginated_list_by_supplier(): void
    {
        $supplierA = Supplier::factory()->create();
        $supplierB = Supplier::factory()->create();
        CltLayup::factory()->count(2)->for($supplierA)->create();
        CltLayup::factory()->count(1)->for($supplierB)->create();

        $repository = new EloquentCltLayupRepository;
        $results = $repository->paginate($supplierA->id, 10);

        $this->assertCount(2, $results->items());
        $this->assertTrue(collect($results->items())->every(fn (CltLayup $layup) => $layup->supplier_id === $supplierA->id));
    }
}
