<?php

namespace Tests\Feature;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use ZipArchive;

class LayupImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_download_excel_import_template(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);

        $response = $this
            ->actingAs($user)
            ->get(route('supplier.layups.import-template', $supplier));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('Content-Disposition', 'attachment; filename=layup-import-template.xlsx');
    }

    public function test_export_download_contains_clt_layups_from_database(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $layup = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));
        CltLayer::create($this->layerData($layup->id, 1, 35, 120, 0));
        CltLayer::create($this->layerData($layup->id, 2, 30, 120, 90));

        $response = $this
            ->actingAs($user)
            ->get(route('supplier.layups.export', $supplier));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->assertHeader('Content-Disposition', 'attachment; filename=layup-export.xlsx');
        $file = $response->baseResponse->getFile();
        $this->assertNotNull($file);

        $headers = $this->readSpreadsheetHeaderRow($file->getPathname());

        $this->assertSame([
            'name',
            'thickness',
            'ply_count',
            'species_grade',
            'revision',
            'status',
        ], $headers);
    }

    public function test_skip_conflict_keeps_existing_flat_layup(): void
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

    public function test_reimporting_identical_flat_data_is_reported_as_unchanged(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $response = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,100mm,3,Spruce / No. 2,Rev 1,draft"),
                'conflict_strategy' => 'skip',
            ]);

        $response->assertRedirect(route('supplier.show', $supplier));
        $response->assertSessionHas('import_report', function (array $report): bool {
            return ($report['unchanged'] ?? null) === 1
                && ($report['created'] ?? null) === 0
                && ($report['updated'] ?? null) === 0
                && str_contains((string) ($report['status'] ?? ''), 'no changes');
        });
    }

    public function test_overwrite_conflict_updates_existing_flat_layup(): void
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

    public function test_dry_run_reports_changes_without_persisting_them(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $existing = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $response = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'overwrite',
                'dry_run' => '1',
            ]);

        $response->assertRedirect(route('supplier.show', $supplier));
        $response->assertSessionHas('import_report', function (array $report): bool {
            return ($report['dry_run'] ?? false) === true
                && ($report['updated'] ?? null) === 1
                && str_contains((string) ($report['status'] ?? ''), 'Dry run');
        });
        $this->assertDatabaseHas('clt_layups', [
            'id' => $existing->id,
            'thickness' => '100mm',
            'ply_count' => 3,
            'revision' => 'Rev 1',
            'status' => 'draft',
        ]);
    }

    public function test_manual_conflict_resolution_accepts_incoming_flat_layup(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $existing = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $previewResponse = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'manual',
                'dry_run' => '1',
            ]);

        $previewResponse->assertRedirect(route('supplier.show', $supplier));
        $previewResponse->assertSessionHas('import_preview');

        $importPreview = $previewResponse->getSession()->get('import_preview');
        $pendingImportId = $importPreview['pending_import_id'];
        $conflictKey = $importPreview['conflicts'][0]['key'];

        $finalResponse = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'pending_import_id' => $pendingImportId,
                'conflict_resolutions' => [
                    $conflictKey => 'incoming',
                ],
            ]);

        $finalResponse->assertRedirect(route('supplier.show', $supplier));
        $this->assertDatabaseHas('clt_layups', [
            'id' => $existing->id,
            'name' => 'Wall Panel',
            'thickness' => '240mm',
            'ply_count' => 5,
            'revision' => 'Rev 2',
            'status' => 'active',
        ]);
    }

    public function test_manual_conflict_resolution_requires_dry_run(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));

        $response = $this
            ->actingAs($user)
            ->from(route('supplier.show', $supplier))
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->csvUpload("name,thickness,ply_count,species_grade,revision,status\nWall Panel,240mm,5,Spruce / No. 2,Rev 2,active"),
                'conflict_strategy' => 'manual',
            ]);

        $response->assertRedirect(route('supplier.show', $supplier));
        $response->assertSessionHasErrors(['import_file']);
    }

    public function test_duplicate_conflict_creates_imported_copy_for_flat_layup(): void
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

    public function test_reject_conflict_aborts_import_when_existing_layer_differs(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $layup = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));
        CltLayer::create($this->layerData($layup->id, 1, 35, 120, 0));

        $response = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->jsonUpload([
                    'layups' => [[
                        'name' => 'Wall Panel',
                        'thickness' => '100mm',
                        'ply_count' => 1,
                        'species_grade' => 'Spruce / No. 2',
                        'revision' => 'Rev 1',
                        'status' => 'draft',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 40, 'width' => 120, 'angle' => 0, 'grade' => 'C24'],
                        ],
                    ]],
                ]),
                'conflict_strategy' => 'reject',
            ]);

        $response->assertRedirect(route('supplier.show', $supplier));
        $response->assertSessionHas('import_report');
        $this->assertDatabaseHas('clt_layers', [
            'clt_layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 35.00,
        ]);
        $this->assertDatabaseCount('clt_layers', 1);
    }

    public function test_skip_conflict_keeps_existing_layer_but_imports_new_layer(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $layup = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));
        CltLayer::create($this->layerData($layup->id, 1, 35, 120, 0));

        $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->jsonUpload([
                    'layups' => [[
                        'name' => 'Wall Panel',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 40, 'width' => 120, 'angle' => 0, 'grade' => 'C24'],
                            ['layer_order' => 2, 'thickness' => 25, 'width' => 120, 'angle' => 90, 'grade' => 'C24'],
                        ],
                    ]],
                ]),
                'conflict_strategy' => 'skip',
            ]);

        $this->assertDatabaseHas('clt_layers', [
            'clt_layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 35.00,
        ]);
        $this->assertDatabaseHas('clt_layers', [
            'clt_layup_id' => $layup->id,
            'layer_order' => 2,
            'thickness' => 25.00,
            'angle' => 90,
        ]);
    }

    public function test_manual_conflict_resolution_accepts_incoming_layer(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Nordic Timber']);
        $layup = CltLayup::create($this->layupData($supplier->id, 'Wall Panel', '100mm'));
        CltLayer::create($this->layerData($layup->id, 1, 35, 120, 0));

        $previewResponse = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'import_file' => $this->jsonUpload([
                    'layups' => [[
                        'name' => 'Wall Panel',
                        'layers' => [
                            ['layer_order' => 1, 'thickness' => 40, 'width' => 120, 'angle' => 90, 'grade' => 'C24'],
                        ],
                    ]],
                ]),
                'conflict_strategy' => 'manual',
                'dry_run' => '1',
            ]);

        $previewResponse->assertRedirect(route('supplier.show', $supplier));
        $previewResponse->assertSessionHas('import_preview');

        $importPreview = $previewResponse->getSession()->get('import_preview');
        $pendingImportId = $importPreview['pending_import_id'];
        $conflictKey = $importPreview['conflicts'][0]['key'];

        $finalResponse = $this
            ->actingAs($user)
            ->post(route('supplier.layups.import', $supplier), [
                'pending_import_id' => $pendingImportId,
                'conflict_resolutions' => [
                    $conflictKey => 'incoming',
                ],
            ]);

        $finalResponse->assertRedirect(route('supplier.show', $supplier));
        $this->assertDatabaseHas('clt_layers', [
            'clt_layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 40.00,
            'angle' => 90,
        ]);
    }

    private function csvUpload(string $contents): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('layups.csv', $contents);
    }

    private function jsonUpload(array $contents): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            'layups.json',
            json_encode($contents, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
        );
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
        ];
    }

    private function layerData(int $layupId, int $order, float $thickness, float $width, int $angle): array
    {
        return [
            'clt_layup_id' => $layupId,
            'layer_order' => $order,
            'thickness' => $thickness,
            'width' => $width,
            'angle' => $angle,
            'grade' => 'C24',
        ];
    }

    private function readSpreadsheetHeaderRow(string $path): array
    {
        $zip = new ZipArchive();
        $opened = $zip->open($path);

        $this->assertTrue($opened === true);

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        $this->assertIsString($sheetXml);

        preg_match('/<row r="1">(.*?)<\/row>/s', $sheetXml, $rowMatch);
        $this->assertArrayHasKey(1, $rowMatch);

        preg_match_all('/<t>([^<]+)<\/t>/', $rowMatch[1], $matches);

        return $matches[1] ?? [];
    }
}
