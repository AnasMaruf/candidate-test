<?php

namespace Tests\Feature;

use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class LayupImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_skip_conflict_keeps_existing_layup(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $existing = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $response = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'skip',
            ]);

        $response->assertRedirect(route('supplier.show', $supplier));
        $this->assertDatabaseHas('clt_layups', [
            'id' => $existing->id,
            'name' => 'Wall Panel',
            'thickness' => '100mm',
        ]);
    }

    public function test_overwrite_conflict_updates_existing_layup(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $existing = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'overwrite',
            ]);

        $this->assertDatabaseHas('clt_layups', [
            'id' => $existing->id,
            'name' => 'Wall Panel',
            'thickness' => '240mm',
            'ply_count' => 5,
        ]);
    }

    public function test_duplicate_conflict_creates_imported_copy(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'duplicate',
            ]);

        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $supplier->id,
            'name' => 'Wall Panel (imported)',
            'thickness' => '240mm',
        ]);
    }

    public function test_reject_conflict_aborts_import(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $response = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'reject',
            ]);

        $response->assertRedirect(route('supplier.show', $supplier));
        $response->assertSessionHas('import_report');
        $this->assertDatabaseCount('clt_layups', 1);
    }

    private function csvUpload(string $contents): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('layups.csv', $contents);
    }

    private function layupData(int $supplierId, string $name, string $thickness): array
    {
        return [
            'supplier_id' => $supplierId,
            'name' => $name,
            'thickness' => $thickness,
            'ply_count' => 3,
            'species_grade' => 'Spruce / No. 2',
            'revision' => 'Rev 1',
            'status' => 'draft',
            'primary_contact' => null,
            'location' => null,
            'material_certification' => null,
            'audit_date' => null,
        ];
    }
}
