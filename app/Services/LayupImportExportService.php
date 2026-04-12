<?php

namespace App\Services;

use App\Contracts\Repositories\CltLayerRepositoryInterface;
use App\Contracts\Repositories\CltLayupRepositoryInterface;
use App\Contracts\Services\LayupImportExportServiceInterface;
use App\Enums\ImportConflictStrategy;
use App\Enums\LayerAngle;
use App\Enums\LayerGrade;
use App\Enums\LayupStatus;
use BackedEnum;
use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class LayupImportExportService implements LayupImportExportServiceInterface
{
    private const LAYER_CONFLICT_FIELDS = ['thickness', 'width', 'angle'];

    private const XLSX_MAIN_NAMESPACE = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const LAYUP_SPREADSHEET_HEADERS = [
        'name',
        'thickness',
        'ply_count',
        'species_grade',
        'revision',
        'status',
    ];

    public function __construct(
        private readonly CltLayupRepositoryInterface $layups,
        private readonly CltLayerRepositoryInterface $layers
    ) {}

    public function export(Supplier $supplier): BinaryFileResponse
    {
        $rows = $this->layups->forSupplierExport($supplier)
            ->map(fn (CltLayup $layup) => $this->spreadsheetLayupRow($layup))
            ->values()
            ->all();

        $filePath = $this->buildSpreadsheet(self::LAYUP_SPREADSHEET_HEADERS, $rows, 'Supplier Export');

        return response()->download(
            $filePath,
            'layup-export.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function importTemplate(): BinaryFileResponse
    {
        $rows = [
            [
                'name' => 'Example Wall Panel',
                'thickness' => '100mm',
                'ply_count' => 3,
                'species_grade' => 'Spruce / No. 2',
                'revision' => 'Rev 1',
                'status' => LayupStatus::Draft->value,
            ],
            [
                'name' => 'Example Floor Panel',
                'thickness' => '140mm',
                'ply_count' => 5,
                'species_grade' => 'Pine / C24',
                'revision' => 'Rev 2',
                'status' => LayupStatus::Active->value,
            ],
        ];

        $filePath = $this->buildSpreadsheet(self::LAYUP_SPREADSHEET_HEADERS, $rows, 'Import Template');

        return response()->download(
            $filePath,
            'layup-import-template.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    public function import(Supplier $supplier, UploadedFile $file, string $strategy, bool $dryRun = false): array
    {
        if ($strategy === ImportConflictStrategy::Manual->value && ! $dryRun) {
            return [
                'type' => 'validation_error',
                'message' => 'Enable Dry Run to use manual conflict resolution.',
            ];
        }

        $rows = $this->parseImportRows($file);

        if ($rows === []) {
            return [
                'type' => 'validation_error',
                'message' => 'The uploaded file does not contain any importable rows.',
            ];
        }

        $preview = $this->buildConflictPreview($supplier, $rows);

        if ($dryRun && $strategy === ImportConflictStrategy::Manual->value && $preview['conflicts'] !== []) {
            return [
                'type' => 'manual_preview',
                'preview' => $this->storeManualPreview($supplier, $rows, $file->getClientOriginalName(), $preview['conflicts']),
            ];
        }

        if ($strategy === ImportConflictStrategy::Reject->value && $preview['conflicts'] !== []) {
            return [
                'strategy' => ImportConflictStrategy::Reject->value,
                'status' => $dryRun
                    ? 'Dry run detected conflicts. No changes were saved.'
                    : 'Import aborted due to conflicts.',
                'conflicts' => $this->conflictLabels($preview['conflicts']),
                'created' => 0,
                'updated' => 0,
                'duplicated' => 0,
                'skipped' => count($preview['conflicts']),
                'unchanged' => 0,
                'dry_run' => $dryRun,
            ];
        }

        return $this->performImport($supplier, $rows, $strategy, [], $preview['conflicts'], $dryRun);
    }

    public function completePendingImport(Supplier $supplier, string $pendingImportId, array|string $conflictResolutions): array
    {
        $pendingImport = session("pending_imports.{$pendingImportId}");

        abort_unless(is_array($pendingImport) && (int) $pendingImport['supplier_id'] === $supplier->id, 404);

        $resolutions = is_array($conflictResolutions)
            ? $conflictResolutions
            : json_decode($conflictResolutions, true);

        if (! is_array($resolutions)) {
            return [
                'type' => 'validation_error',
                'message' => 'Conflict resolutions payload is invalid.',
            ];
        }

        $conflictKeys = collect($pendingImport['conflicts'] ?? [])->pluck('key')->all();
        $allResolved = collect($conflictKeys)->every(
            fn (string $key) => in_array($resolutions[$key] ?? null, ['existing', 'incoming'], true)
        );

        if (! $allResolved) {
            return [
                'type' => 'manual_preview',
                'preview' => [
                    'pending_import_id' => $pendingImportId,
                    'file_name' => $pendingImport['file_name'] ?? 'import.json',
                    'conflicts' => $pendingImport['conflicts'] ?? [],
                ],
                'status' => 'Please resolve every conflict before continuing.',
            ];
        }

        $report = $this->performImport(
            $supplier,
            $pendingImport['rows'] ?? [],
            'manual',
            $resolutions,
            $pendingImport['conflicts'] ?? []
        );

        session()->forget("pending_imports.{$pendingImportId}");

        return $report;
    }

    private function storeManualPreview(Supplier $supplier, array $rows, string $fileName, array $conflicts): array
    {
        $pendingImportId = (string) Str::uuid();

        session()->put("pending_imports.{$pendingImportId}", [
            'supplier_id' => $supplier->id,
            'rows' => $rows,
            'file_name' => $fileName,
            'conflicts' => $conflicts,
        ]);

        return [
            'pending_import_id' => $pendingImportId,
            'file_name' => $fileName,
            'conflicts' => $conflicts,
        ];
    }

    private function parseImportRows(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match ($extension) {
            'csv' => $this->parseDelimitedRows($file->getRealPath()),
            'xlsx' => $this->parseXlsxRows($file->getRealPath()),
            'json' => $this->parseJsonRows($file->getRealPath()),
            default => [],
        };
    }

    private function parseJsonRows(string $path): array
    {
        $contents = file_get_contents($path);

        if (! is_string($contents) || trim($contents) === '') {
            return [];
        }

        $decoded = json_decode($contents, true);

        if (! is_array($decoded)) {
            return [];
        }

        $layups = $decoded['layups'] ?? $decoded;

        if (! is_array($layups)) {
            return [];
        }

        return collect($layups)
            ->filter(fn ($layup) => is_array($layup) && trim((string) ($layup['name'] ?? '')) !== '')
            ->map(fn (array $layup) => $this->normalizeImportedLayup($layup))
            ->values()
            ->all();
    }

    private function parseDelimitedRows(string $path): array
    {
        $handle = fopen($path, 'r');

        if (! $handle) {
            return [];
        }

        $header = fgetcsv($handle);

        if (! is_array($header)) {
            fclose($handle);

            return [];
        }

        $rows = [];

        while (($data = fgetcsv($handle)) !== false) {
            $rows[] = $data;
        }

        fclose($handle);

        return $this->mapImportedRows($header, $rows);
    }

    private function parseXlsxRows(string $path): array
    {
        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            return [];
        }

        $sharedStrings = $this->extractSharedStrings($zip);
        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();

        if (! is_string($sheetXml) || trim($sheetXml) === '') {
            return [];
        }

        $xml = simplexml_load_string($sheetXml);

        if (! $xml) {
            return [];
        }

        $this->registerSpreadsheetNamespace($xml);
        $rows = [];

        foreach ($this->spreadsheetXPath($xml, '//main:sheetData/main:row', '//sheetData/row') as $rowNode) {
            $this->registerSpreadsheetNamespace($rowNode);
            $row = [];

            foreach ($this->spreadsheetXPath($rowNode, './main:c', './c') as $cell) {
                $reference = (string) $cell['r'];
                $columnIndex = $this->columnReferenceToIndex($reference);
                $type = (string) $cell['t'];
                $valueNode = $cell->v;
                $inlineText = $cell->is->t ?? null;

                $value = '';
                if ($type === 's') {
                    $sharedIndex = (int) ($valueNode ?? 0);
                    $value = $sharedStrings[$sharedIndex] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = trim((string) $inlineText);
                } else {
                    $value = trim((string) ($valueNode ?? ''));
                }

                $row[$columnIndex] = $value;
            }

            if ($row !== []) {
                ksort($row);
                $rows[] = array_values($row);
            }
        }

        if ($rows === []) {
            return [];
        }

        $header = array_shift($rows);

        return $this->mapImportedRows($header, $rows);
    }

    private function extractSharedStrings(ZipArchive $zip): array
    {
        $sharedStringsXml = $zip->getFromName('xl/sharedStrings.xml');

        if (! is_string($sharedStringsXml) || trim($sharedStringsXml) === '') {
            return [];
        }

        $xml = simplexml_load_string($sharedStringsXml);

        if (! $xml) {
            return [];
        }

        $this->registerSpreadsheetNamespace($xml);

        return collect($this->spreadsheetXPath($xml, '//main:si', '//si'))
            ->map(function ($stringItem): string {
                $this->registerSpreadsheetNamespace($stringItem);
                $parts = $this->spreadsheetXPath($stringItem, './/main:t', './/t');

                return collect($parts)
                    ->map(fn ($part) => (string) $part)
                    ->implode('');
            })
            ->all();
    }

    private function registerSpreadsheetNamespace(\SimpleXMLElement $xml): void
    {
        $xml->registerXPathNamespace('main', self::XLSX_MAIN_NAMESPACE);
    }

    private function spreadsheetXPath(\SimpleXMLElement $xml, string $namespacedQuery, string $fallbackQuery): array
    {
        $this->registerSpreadsheetNamespace($xml);

        $results = $xml->xpath($namespacedQuery);

        if (is_array($results)) {
            return $results;
        }

        $fallbackResults = $xml->xpath($fallbackQuery);

        return is_array($fallbackResults) ? $fallbackResults : [];
    }

    private function mapImportedRows(array $header, array $rows): array
    {
        $header = collect($header)
            ->map(fn ($column) => trim(mb_strtolower((string) $column)))
            ->all();

        $mappedRows = [];

        foreach ($rows as $data) {
            if (count(array_filter($data, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $mapped = [];
            foreach ($header as $index => $column) {
                $mapped[$column] = isset($data[$index]) ? trim((string) $data[$index]) : null;
            }

            if (($mapped['name'] ?? '') === '') {
                continue;
            }

            $mappedRows[] = $this->normalizeImportedLayup($mapped);
        }

        return $mappedRows;
    }

    private function normalizeImportedLayup(array $row): array
    {
        return [
            'name' => trim((string) ($row['name'] ?? '')),
            'thickness' => ($row['thickness'] ?? null) ?: '0mm',
            'ply_count' => max((int) (($row['ply_count'] ?? null) ?: 1), 1),
            'species_grade' => ($row['species_grade'] ?? null) ?: 'Not specified',
            'revision' => ($row['revision'] ?? null) ?: 'Rev 1',
            'status' => LayupStatus::tryFrom((string) ($row['status'] ?? ''))?->value ?? LayupStatus::Draft->value,
            'layers' => collect($row['layers'] ?? [])
                ->filter(fn ($layer) => is_array($layer) && isset($layer['layer_order']))
                ->map(fn (array $layer) => $this->normalizeImportedLayer($layer))
                ->sortBy('layer_order')
                ->values()
                ->all(),
        ];
    }

    private function normalizeImportedLayer(array $layer): array
    {
        return [
            'layer_order' => max((int) ($layer['layer_order'] ?? 1), 1),
            'thickness' => (float) ($layer['thickness'] ?? 0),
            'width' => (float) ($layer['width'] ?? 0),
            'angle' => LayerAngle::tryFrom((int) ($layer['angle'] ?? LayerAngle::Longitudinal->value))?->value ?? LayerAngle::Longitudinal->value,
            'grade' => LayerGrade::tryFrom((string) (($layer['grade'] ?? null) ?: LayerGrade::C24->value))?->value ?? LayerGrade::C24->value,
        ];
    }

    private function columnReferenceToIndex(string $reference): int
    {
        preg_match('/^[A-Z]+/', strtoupper($reference), $matches);
        $letters = $matches[0] ?? 'A';
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return max($index - 1, 0);
    }

    private function importableLayupData(array $row, int $supplierId): array
    {
        return [
            'supplier_id' => $supplierId,
            'name' => $row['name'],
            'thickness' => $row['thickness'],
            'ply_count' => max((int) $row['ply_count'], 1),
            'species_grade' => $row['species_grade'],
            'revision' => $row['revision'],
            'status' => $row['status'],
        ];
    }

    private function spreadsheetLayupRow(CltLayup $layup): array
    {
        return [
            'name' => $layup->name,
            'thickness' => $layup->thickness,
            'ply_count' => $layup->ply_count,
            'species_grade' => $layup->species_grade,
            'revision' => $layup->revision,
            'status' => $this->scalarValue($layup->status),
        ];
    }

    private function importableLayerData(array $layer, int $layupId): array
    {
        return [
            'clt_layup_id' => $layupId,
            'layer_order' => (int) $layer['layer_order'],
            'thickness' => (float) $layer['thickness'],
            'width' => (float) $layer['width'],
            'angle' => (int) $layer['angle'],
            'grade' => $layer['grade'],
        ];
    }

    private function buildConflictPreview(Supplier $supplier, array $rows): array
    {
        $existingLayups = $this->layups->allExistingForSupplierImport($supplier)
            ->keyBy(fn (CltLayup $layup) => mb_strtolower(trim($layup->name)));

        $conflicts = [];

        foreach ($rows as $row) {
            $existingLayup = $existingLayups->get(mb_strtolower(trim($row['name'])));

            if (! $existingLayup) {
                continue;
            }

            if ($row['layers'] === []) {
                $diffFields = $this->diffLayupFields($existingLayup, $row);

                if ($diffFields !== []) {
                    $conflicts[] = $this->makeLayupConflictPayload($existingLayup, $row, $diffFields);
                }

                continue;
            }

            $existingLayers = $existingLayup->cltLayers->keyBy('layer_order');

            foreach ($row['layers'] as $layer) {
                $existingLayer = $existingLayers->get((int) $layer['layer_order']);

                if (! $existingLayer) {
                    continue;
                }

                $diffFields = $this->diffLayerFields($existingLayer, $layer);

                if ($diffFields === []) {
                    continue;
                }

                $conflicts[] = $this->makeLayerConflictPayload($existingLayup, $existingLayer, $layer, $diffFields, $row['name']);
            }
        }

        return ['conflicts' => $conflicts];
    }

    private function performImport(
        Supplier $supplier,
        array $rows,
        string $strategy,
        array $resolutions = [],
        array $previewConflicts = [],
        bool $dryRun = false
    ): array {
        $report = [
            'strategy' => $strategy,
            'status' => $dryRun ? 'Dry run completed. No changes were saved.' : 'Layup import completed.',
            'conflicts' => $this->conflictLabels($previewConflicts),
            'created' => 0,
            'updated' => 0,
            'duplicated' => 0,
            'skipped' => 0,
            'unchanged' => 0,
            'dry_run' => $dryRun,
        ];

        DB::transaction(function () use ($supplier, $rows, $strategy, $resolutions, $dryRun, &$report): void {
            $existingLayups = $this->layups->allExistingForSupplierImport($supplier)
                ->keyBy(fn (CltLayup $layup) => mb_strtolower(trim($layup->name)));

            foreach ($rows as $row) {
                $existingLayup = $existingLayups->get(mb_strtolower(trim($row['name'])));

                if (! $existingLayup) {
                    $report['created']++;

                    if (! $dryRun) {
                        $createdLayup = $this->layups->create($this->importableLayupData($row, $supplier->id));
                        $this->createImportedLayers($createdLayup, $row['layers']);
                        $existingLayups->put(mb_strtolower(trim($createdLayup->name)), $createdLayup->load('cltLayers'));
                    }

                    continue;
                }

                if ($row['layers'] === []) {
                    $diffFields = $this->diffLayupFields($existingLayup, $row);

                    if ($diffFields === []) {
                        $report['unchanged']++;

                        continue;
                    }

                    $this->handleFlatLayupConflict($supplier, $existingLayup, $row, $strategy, $resolutions, $report);

                    continue;
                }

                if ($strategy === ImportConflictStrategy::Overwrite->value && ! $dryRun) {
                    $this->layups->update($existingLayup, $this->importableLayupData($row, $supplier->id));
                }

                $existingLayers = $existingLayup->cltLayers->keyBy('layer_order');
                $hasLayerConflict = false;
                $acceptedIncoming = false;
                $hasNewLayer = false;

                foreach ($row['layers'] as $layer) {
                    $existingLayer = $existingLayers->get((int) $layer['layer_order']);

                    if (! $existingLayer) {
                        if (! $dryRun) {
                            $createdLayer = $this->layers->create($this->importableLayerData($layer, $existingLayup->id));
                            $existingLayers->put($createdLayer->layer_order, $createdLayer);
                        }
                        $hasNewLayer = true;

                        continue;
                    }

                    if ($this->diffLayerFields($existingLayer, $layer) === []) {
                        continue;
                    }

                    $hasLayerConflict = true;

                    if ($strategy === ImportConflictStrategy::Duplicate->value) {
                        continue;
                    }

                    $decision = $this->layerConflictDecision($strategy, $resolutions, $existingLayup->id, (int) $layer['layer_order']);

                    if ($decision === 'incoming') {
                        if (! $dryRun) {
                            $this->layers->update($existingLayer, $this->importableLayerData($layer, $existingLayup->id));
                        }
                        $acceptedIncoming = true;

                        continue;
                    }

                    $report['skipped']++;
                }

                if ($strategy === ImportConflictStrategy::Duplicate->value && $hasLayerConflict) {
                    $report['duplicated']++;

                    if (! $dryRun) {
                        $duplicateLayup = $this->layups->createDuplicateForSupplier(
                            $supplier,
                            $this->importableLayupData($row, $supplier->id),
                            $row['name']
                        );
                        $this->createImportedLayers($duplicateLayup, $row['layers']);
                    }

                    continue;
                }

                if (($strategy === ImportConflictStrategy::Overwrite->value && $hasLayerConflict) || ($strategy === ImportConflictStrategy::Manual->value && $acceptedIncoming)) {
                    $report['updated']++;

                    continue;
                }

                if (! $hasLayerConflict && ! $hasNewLayer) {
                    $report['unchanged']++;
                }
            }
        });

        if (
            $report['created'] === 0
            && $report['updated'] === 0
            && $report['duplicated'] === 0
            && $report['skipped'] === 0
            && $report['unchanged'] > 0
        ) {
            $report['status'] = $dryRun
                ? 'Dry run completed with no changes. Incoming data matches existing records.'
                : 'Import completed with no changes. Incoming data matches existing records.';
        }

        return $report;
    }

    private function createImportedLayers(CltLayup $layup, array $layers): void
    {
        foreach ($layers as $layer) {
            $this->layers->create($this->importableLayerData($layer, $layup->id));
        }
    }

    private function diffLayupFields(CltLayup $existingLayup, array $incomingLayup): array
    {
        $diffs = [];

        foreach (array_keys($this->layupFieldLabels()) as $field) {
            if ($this->scalarValue($existingLayup->{$field} ?? '') !== $this->scalarValue($incomingLayup[$field] ?? '')) {
                $diffs[] = $field;
            }
        }

        return $diffs;
    }

    private function diffLayerFields(CltLayer $existingLayer, array $incomingLayer): array
    {
        $diffs = [];

        foreach (self::LAYER_CONFLICT_FIELDS as $field) {
            if ($this->scalarValue($existingLayer->{$field} ?? '') !== $this->scalarValue($incomingLayer[$field] ?? '')) {
                $diffs[] = $field;
            }
        }

        return $diffs;
    }

    private function layupConflictValuesFromModel(CltLayup $layup): array
    {
        return collect(array_keys($this->layupFieldLabels()))
            ->mapWithKeys(fn (string $field) => [$field => $this->scalarValue($layup->{$field} ?? '')])
            ->all();
    }

    private function layupConflictValuesFromRow(array $row): array
    {
        return collect(array_keys($this->layupFieldLabels()))
            ->mapWithKeys(fn (string $field) => [$field => (string) ($row[$field] ?? '')])
            ->all();
    }

    private function layerConflictValuesFromModel(CltLayer $layer): array
    {
        return collect(array_keys($this->layerFieldLabels()))
            ->mapWithKeys(fn (string $field) => [$field => $this->scalarValue($layer->{$field} ?? '')])
            ->all();
    }

    private function layerConflictValuesFromRow(array $row): array
    {
        return collect(array_keys($this->layerFieldLabels()))
            ->mapWithKeys(fn (string $field) => [$field => (string) ($row[$field] ?? '')])
            ->all();
    }

    private function layupFieldLabels(): array
    {
        return [
            'thickness' => 'Thickness',
            'ply_count' => 'Ply Count',
            'species_grade' => 'Species / Grade',
            'revision' => 'Revision',
            'status' => 'Status',
        ];
    }

    private function layerFieldLabels(): array
    {
        return [
            'thickness' => 'Thickness',
            'width' => 'Width',
            'angle' => 'Angle',
            'grade' => 'Grade',
        ];
    }

    private function conflictLabels(array $conflicts): array
    {
        return collect($conflicts)->map(fn (array $conflict) => $conflict['label'] ?? 'Conflict')->all();
    }

    private function buildSpreadsheet(array $headers, array $rows, string $sheetName = 'Sheet1'): string
    {
        $filePath = tempnam(sys_get_temp_dir(), 'layup-template-');
        $zip = new ZipArchive;
        $zip->open($filePath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $sheetRows = [
            $headers,
            ...collect($rows)->map(
                fn (array $row) => collect($headers)->map(fn (string $header) => $this->scalarValue($row[$header] ?? ''))->all()
            )->all(),
        ];

        $sheetXml = $this->buildSheetXml($sheetRows);

        $zip->addFromString('[Content_Types].xml', $this->templateContentTypesXml());
        $zip->addFromString('_rels/.rels', $this->templateRootRelationshipsXml());
        $zip->addFromString('xl/workbook.xml', $this->templateWorkbookXml($sheetName));
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->templateWorkbookRelationshipsXml());
        $zip->addFromString('xl/styles.xml', $this->templateStylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        return $filePath;
    }

    private function buildSheetXml(array $rows): string
    {
        $rowXml = collect($rows)->map(function (array $row, int $rowIndex): string {
            $cells = collect($row)->map(function (string $value, int $columnIndex) use ($rowIndex): string {
                $cellReference = $this->spreadsheetColumnLabel($columnIndex).($rowIndex + 1);
                $escapedValue = htmlspecialchars($value, ENT_XML1);

                return '<c r="'.$cellReference.'" t="inlineStr"><is><t>'.$escapedValue.'</t></is></c>';
            })->implode('');

            return '<row r="'.($rowIndex + 1).'">'.$cells.'</row>';
        })->implode('');

        $dimension = 'A1:'.$this->spreadsheetColumnLabel(count($rows[0]) - 1).count($rows);

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<dimension ref="'.$dimension.'"/>'
            .'<sheetViews><sheetView workbookViewId="0"/></sheetViews>'
            .'<sheetFormatPr defaultRowHeight="15"/>'
            .'<cols>'
            .'<col min="1" max="1" width="24" customWidth="1"/>'
            .'<col min="2" max="2" width="14" customWidth="1"/>'
            .'<col min="3" max="3" width="12" customWidth="1"/>'
            .'<col min="4" max="4" width="20" customWidth="1"/>'
            .'<col min="5" max="10" width="18" customWidth="1"/>'
            .'</cols>'
            .'<sheetData>'.$rowXml.'</sheetData>'
            .'<pageMargins left="0.7" right="0.7" top="0.75" bottom="0.75" header="0.3" footer="0.3"/>'
            .'</worksheet>';
    }

    private function spreadsheetColumnLabel(int $index): string
    {
        $label = '';
        $index++;

        while ($index > 0) {
            $modulo = ($index - 1) % 26;
            $label = chr(65 + $modulo).$label;
            $index = intdiv($index - $modulo, 26);
            $index--;
        }

        return $label;
    }

    private function templateContentTypesXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
    <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
    <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>
XML;
    }

    private function templateRootRelationshipsXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML;
    }

    private function templateWorkbookXml(string $sheetName): string
    {
        $escapedSheetName = htmlspecialchars($sheetName, ENT_XML1);

        return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <sheets>
        <sheet name="{$escapedSheetName}" sheetId="1" r:id="rId1"/>
    </sheets>
</workbook>
XML;
    }

    private function templateWorkbookRelationshipsXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
    <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>
XML;
    }

    private function templateStylesXml(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
    <fonts count="1">
        <font>
            <sz val="11"/>
            <name val="Calibri"/>
        </font>
    </fonts>
    <fills count="1">
        <fill>
            <patternFill patternType="none"/>
        </fill>
    </fills>
    <borders count="1">
        <border/>
    </borders>
    <cellStyleXfs count="1">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0"/>
    </cellStyleXfs>
    <cellXfs count="1">
        <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    </cellXfs>
    <cellStyles count="1">
        <cellStyle name="Normal" xfId="0" builtinId="0"/>
    </cellStyles>
</styleSheet>
XML;
    }

    private function makeLayupConflictPayload(CltLayup $existingLayup, array $row, array $diffFields): array
    {
        return [
            'key' => 'layup:'.$existingLayup->id,
            'type' => 'layup',
            'label' => $row['name'],
            'note' => 'Layup fields differ: '.implode(', ', $diffFields),
            'diff_fields' => $diffFields,
            'field_labels' => $this->layupFieldLabels(),
            'existing' => $this->layupConflictValuesFromModel($existingLayup),
            'incoming' => $this->layupConflictValuesFromRow($row),
        ];
    }

    private function scalarValue(mixed $value): string
    {
        if ($value instanceof BackedEnum) {
            return (string) $value->value;
        }

        return (string) $value;
    }

    private function makeLayerConflictPayload(
        CltLayup $existingLayup,
        CltLayer $existingLayer,
        array $incomingLayer,
        array $diffFields,
        string $layupName
    ): array {
        $layerOrder = (int) $incomingLayer['layer_order'];

        return [
            'key' => 'layer:'.$existingLayup->id.':'.$layerOrder,
            'type' => 'layer',
            'label' => $layupName.' - L'.$layerOrder,
            'note' => 'Layer L'.$layerOrder.' differs: '.implode(', ', $diffFields),
            'diff_fields' => $diffFields,
            'field_labels' => $this->layerFieldLabels(),
            'existing' => $this->layerConflictValuesFromModel($existingLayer),
            'incoming' => $this->layerConflictValuesFromRow($incomingLayer),
        ];
    }

    private function handleFlatLayupConflict(
        Supplier $supplier,
        CltLayup $existingLayup,
        array $row,
        string $strategy,
        array $resolutions,
        array &$report
    ): void {
        switch ($strategy) {
            case ImportConflictStrategy::Skip->value:
                $report['skipped']++;

                return;
            case ImportConflictStrategy::Overwrite->value:
                if (! ($report['dry_run'] ?? false)) {
                    $this->layups->update($existingLayup, $this->importableLayupData($row, $supplier->id));
                }
                $report['updated']++;

                return;
            case ImportConflictStrategy::Duplicate->value:
                if (! ($report['dry_run'] ?? false)) {
                    $this->layups->createDuplicateForSupplier(
                        $supplier,
                        $this->importableLayupData($row, $supplier->id),
                        $row['name']
                    );
                }
                $report['duplicated']++;

                return;
            case ImportConflictStrategy::Manual->value:
                $decision = $resolutions['layup:'.$existingLayup->id] ?? 'existing';
                if ($decision === 'incoming') {
                    if (! ($report['dry_run'] ?? false)) {
                        $this->layups->update($existingLayup, $this->importableLayupData($row, $supplier->id));
                    }
                    $report['updated']++;

                    return;
                }

                $report['skipped']++;

                return;
        }
    }

    private function layerConflictDecision(string $strategy, array $resolutions, int $layupId, int $layerOrder): string
    {
        return match ($strategy) {
            ImportConflictStrategy::Overwrite->value => 'incoming',
            ImportConflictStrategy::Manual->value => $resolutions['layer:'.$layupId.':'.$layerOrder] ?? 'existing',
            default => 'existing',
        };
    }
}
