<?php

namespace App\Http\Controllers;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class CltLayupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $supplierId = $request->integer('supplier');
        $query = CltLayup::query()->with('supplier')->latest();

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        $layups = $query->paginate(10)->withQueryString();

        return view('pages.clt-layup.index', compact('layups', 'supplierId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $selectedSupplier = $request->integer('supplier')
            ? Supplier::find($request->integer('supplier'))
            : null;

        return view('pages.clt-layup.create', compact('suppliers', 'selectedSupplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $layup = CltLayup::create($this->validatedData($request));

        return redirect()
            ->route('supplier.show', $layup->supplier_id)
            ->with('status', "Layup {$layup->name} created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(CltLayup $cltLayup)
    {
        $cltLayup->load([
            'supplier',
            'cltLayers' => fn ($query) => $query->orderBy('layer_order'),
        ]);

        return view('pages.clt-layup.show', compact('cltLayup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CltLayup $cltLayup)
    {
        $suppliers = Supplier::orderBy('name')->get();
        $cltLayup->load('supplier');

        return view('pages.clt-layup.edit', compact('cltLayup', 'suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CltLayup $cltLayup)
    {
        $cltLayup->update($this->validatedData($request));

        return redirect()
            ->route('supplier.show', $cltLayup->supplier_id)
            ->with('status', "Layup {$cltLayup->name} updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CltLayup $cltLayup)
    {
        $supplierId = $cltLayup->supplier_id;
        $name = $cltLayup->name;
        $cltLayup->delete();

        return redirect()
            ->route('supplier.show', $supplierId)
            ->with('status', "Layup {$name} deleted successfully.");
    }

    public function export(Supplier $supplier)
    {
        $layups = $supplier->cltLayups()->latest()->get();

        $lines = collect([
            ['Layup ID', 'Name', 'Thickness', 'Ply Count', 'Species/Grade', 'Revision', 'Status'],
        ])->merge(
            $layups->map(fn (CltLayup $layup) => [
                $layup->layup_code,
                $layup->name,
                $layup->thickness,
                $layup->ply_count,
                $layup->species_grade,
                $layup->revision,
                ucfirst($layup->status),
            ])
        );

        $csv = $lines
            ->map(fn (array $line) => collect($line)->map(
                fn ($value) => '"' . str_replace('"', '""', (string) $value) . '"'
            )->implode(','))
            ->implode("\n");

        return response($csv, Response::HTTP_OK, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="supplier-layups.csv"',
        ]);
    }

    public function import(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'import_file' => ['required', 'file', 'extensions:csv,xlsx'],
            'conflict_strategy' => ['required', Rule::in(['skip', 'overwrite', 'duplicate', 'reject'])],
        ], [
            'import_file.extensions' => 'The import file must be a file of type: csv, xlsx.',
        ]);

        $rows = $this->parseImportRows($validated['import_file']);

        if ($rows === []) {
            return redirect()
                ->route('supplier.show', $supplier)
                ->withErrors(['import_file' => 'The uploaded file does not contain any importable rows.'])
                ->withInput();
        }

        $existingByName = $supplier->cltLayups()
            ->get()
            ->keyBy(fn (CltLayup $layup) => mb_strtolower(trim($layup->name)));

        $conflicts = collect($rows)
            ->filter(fn (array $row) => $existingByName->has(mb_strtolower(trim($row['name']))))
            ->map(fn (array $row) => $row['name'])
            ->values();

        if ($validated['conflict_strategy'] === 'reject' && $conflicts->isNotEmpty()) {
            return redirect()
                ->route('supplier.show', $supplier)
                ->with('import_report', [
                    'strategy' => 'reject',
                    'status' => 'Import aborted due to conflicts.',
                    'conflicts' => $conflicts->all(),
                    'created' => 0,
                    'updated' => 0,
                    'duplicated' => 0,
                    'skipped' => $conflicts->count(),
                ]);
        }

        $report = [
            'strategy' => $validated['conflict_strategy'],
            'status' => 'Layup import completed.',
            'conflicts' => $conflicts->all(),
            'created' => 0,
            'updated' => 0,
            'duplicated' => 0,
            'skipped' => 0,
        ];

        DB::transaction(function () use ($rows, $supplier, $validated, &$report): void {
            foreach ($rows as $row) {
                $existing = $supplier->cltLayups()
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($row['name']))])
                    ->first();

                if (! $existing) {
                    CltLayup::create($this->importableLayupData($row, $supplier->id));
                    $report['created']++;
                    continue;
                }

                switch ($validated['conflict_strategy']) {
                    case 'skip':
                        $report['skipped']++;
                        break;
                    case 'overwrite':
                        $existing->update($this->importableLayupData($row, $supplier->id));
                        $report['updated']++;
                        break;
                    case 'duplicate':
                        $duplicateData = $this->importableLayupData($row, $supplier->id);
                        $duplicateData['name'] = $this->generateImportedLayupName($supplier, $row['name']);
                        CltLayup::create($duplicateData);
                        $report['duplicated']++;
                        break;
                }
            }
        });

        return redirect()
            ->route('supplier.show', $supplier)
            ->with('status', $report['status'])
            ->with('import_report', $report);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'supplier_id' => ['required', 'integer', Rule::exists('suppliers', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'thickness' => ['required', 'string', 'max:50'],
            'ply_count' => ['required', 'integer', 'min:1', 'max:99'],
            'species_grade' => ['required', 'string', 'max:255'],
            'revision' => ['required', 'string', 'max:50'],
            'status' => ['required', Rule::in(['active', 'draft', 'archived'])],
            'primary_contact' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'material_certification' => ['nullable', 'string', 'max:255'],
            'audit_date' => ['nullable', 'date'],
        ]);
    }

    private function parseImportRows(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match ($extension) {
            'csv' => $this->parseDelimitedRows($file->getRealPath()),
            'xlsx' => $this->parseXlsxRows($file->getRealPath()),
            default => [],
        };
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
        $zip = new ZipArchive();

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

        $xml->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $rows = [];

        foreach ($xml->xpath('//main:sheetData/main:row') ?: [] as $rowNode) {
            $row = [];

            foreach ($rowNode->xpath('./main:c') ?: [] as $cell) {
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

        $xml->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

        return collect($xml->xpath('//main:si') ?: [])
            ->map(function ($stringItem): string {
                $parts = $stringItem->xpath('.//main:t') ?: [];

                return collect($parts)
                    ->map(fn ($part) => (string) $part)
                    ->implode('');
            })
            ->all();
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

            $mappedRows[] = [
                'name' => $mapped['name'],
                'thickness' => ($mapped['thickness'] ?? null) ?: '0mm',
                'ply_count' => (int) (($mapped['ply_count'] ?? null) ?: 1),
                'species_grade' => ($mapped['species_grade'] ?? null) ?: 'Not specified',
                'revision' => ($mapped['revision'] ?? null) ?: 'Rev 1',
                'status' => in_array($mapped['status'] ?? '', ['active', 'draft', 'archived'], true) ? $mapped['status'] : 'draft',
                'primary_contact' => ($mapped['primary_contact'] ?? null) ?: null,
                'location' => ($mapped['location'] ?? null) ?: null,
                'material_certification' => ($mapped['material_certification'] ?? null) ?: null,
                'audit_date' => ($mapped['audit_date'] ?? null) ?: null,
            ];
        }

        return $mappedRows;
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
            'primary_contact' => $row['primary_contact'],
            'location' => $row['location'],
            'material_certification' => $row['material_certification'],
            'audit_date' => $row['audit_date'] ?: null,
        ];
    }

    private function generateImportedLayupName(Supplier $supplier, string $baseName): string
    {
        $suffix = ' (imported)';
        $candidate = $baseName . $suffix;
        $counter = 2;

        while ($supplier->cltLayups()->where('name', $candidate)->exists()) {
            $candidate = $baseName . $suffix . ' ' . $counter;
            $counter++;
        }

        return $candidate;
    }
}
