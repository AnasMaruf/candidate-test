<?php

namespace App\Http\Controllers;

use App\Contracts\Services\SupplierServiceInterface;
use App\Http\Requests\Supplier\StoreSupplierRequest;
use App\Http\Requests\Supplier\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(
        private readonly SupplierServiceInterface $supplierService
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Supplier::class);

        $search = trim((string) $request->string('search'));

        if ($request->boolean('export')) {
            return $this->supplierService->exportCsv($search);
        }

        $suppliers = $this->supplierService->paginate($search);

        return view('pages.supplier.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        $this->authorize('create', Supplier::class);

        return view('pages.supplier.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        $supplier = $this->supplierService->create($request->validated());

        return redirect()
            ->route('supplier.index')
            ->with('status', "Supplier {$supplier->name} created successfully.");
    }

    public function show(Supplier $supplier)
    {
        $this->authorize('view', $supplier);

        ['supplier' => $supplier, 'layups' => $layups] = $this->supplierService->getShowData($supplier);

        return view('pages.supplier.show', compact('supplier', 'layups'));
    }

    public function edit(Supplier $supplier)
    {
        $this->authorize('update', $supplier);

        return view('pages.supplier.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $supplier = $this->supplierService->update($supplier, $request->validated());

        return redirect()
            ->route('supplier.index')
            ->with('status', "Supplier {$supplier->name} updated successfully.");
    }

    public function destroy(Supplier $supplier)
    {
        $this->authorize('delete', $supplier);

        $name = $supplier->name;
        $this->supplierService->delete($supplier);

        return redirect()
            ->route('supplier.index')
            ->with('status', "Supplier {$name} deleted successfully.");
    }
}
