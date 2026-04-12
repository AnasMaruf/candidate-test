<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Contracts\Services\CltLayupServiceInterface;
use App\Contracts\Services\LayupImportExportServiceInterface;
use App\Http\Requests\CltLayup\ImportLayupRequest;
use App\Http\Requests\CltLayup\StoreCltLayupRequest;
use App\Http\Requests\CltLayup\UpdateCltLayupRequest;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Http\Request;

class CltLayupController extends Controller
{
    public function __construct(
        private readonly CltLayupServiceInterface $layupService,
        private readonly LayupImportExportServiceInterface $importExportService,
        private readonly SupplierRepositoryInterface $supplierRepository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', CltLayup::class);

        $supplierId = $request->integer('supplier');
        $layups = $this->layupService->paginate($supplierId);

        return view('pages.clt-layup.index', compact('layups', 'supplierId'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', CltLayup::class);

        $suppliers = $this->supplierRepository->allOrdered();
        $selectedSupplier = $request->integer('supplier')
            ? $suppliers->firstWhere('id', $request->integer('supplier'))
            : null;

        return view('pages.clt-layup.create', compact('suppliers', 'selectedSupplier'));
    }

    public function store(StoreCltLayupRequest $request)
    {
        $layup = $this->layupService->create($request->validated());

        return redirect()
            ->route('supplier.show', $layup->supplier_id)
            ->with('status', "Layup {$layup->name} created successfully.");
    }

    public function show(CltLayup $cltLayup)
    {
        $this->authorize('view', $cltLayup);

        $cltLayup = $this->layupService->getShowData($cltLayup);

        return view('pages.clt-layup.show', compact('cltLayup'));
    }

    public function edit(CltLayup $cltLayup)
    {
        $this->authorize('update', $cltLayup);

        $suppliers = $this->supplierRepository->allOrdered();
        $cltLayup = $this->layupService->getShowData($cltLayup);

        return view('pages.clt-layup.edit', compact('cltLayup', 'suppliers'));
    }

    public function update(UpdateCltLayupRequest $request, CltLayup $cltLayup)
    {
        $cltLayup = $this->layupService->update($cltLayup, $request->validated());

        return redirect()
            ->route('supplier.show', $cltLayup->supplier_id)
            ->with('status', "Layup {$cltLayup->name} updated successfully.");
    }

    public function destroy(CltLayup $cltLayup)
    {
        $this->authorize('delete', $cltLayup);

        $supplierId = $cltLayup->supplier_id;
        $name = $cltLayup->name;
        $this->layupService->delete($cltLayup);

        return redirect()
            ->route('supplier.show', $supplierId)
            ->with('status', "Layup {$name} deleted successfully.");
    }

    public function export(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        return $this->importExportService->export($supplier);
    }

    public function importTemplate(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        return $this->importExportService->importTemplate();
    }

    public function import(ImportLayupRequest $request, Supplier $supplier)
    {
        if ($request->filled('pending_import_id')) {
            $report = $this->importExportService->completePendingImport(
                $supplier,
                (string) $request->validated('pending_import_id'),
                $request->validated('conflict_resolutions')
            );

            return redirect()
                ->route('supplier.show', $supplier)
                ->with('status', $report['status'])
                ->with('import_report', $report);
        }

        $validated = $request->validated();
        $report = $this->importExportService->import(
            $supplier,
            $validated['import_file'],
            $validated['conflict_strategy'],
            (bool) ($validated['dry_run'] ?? false)
        );

        if (($report['type'] ?? null) === 'manual_preview') {
            return redirect()
                ->route('supplier.show', $supplier)
                ->with('import_preview', $report['preview']);
        }

        if (($report['type'] ?? null) === 'validation_error') {
            return redirect()
                ->route('supplier.show', $supplier)
                ->withErrors(['import_file' => $report['message']])
                ->withInput();
        }

        return redirect()
            ->route('supplier.show', $supplier)
            ->with('status', $report['status'])
            ->with('import_report', $report);
    }
}
