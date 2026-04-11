<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->string('search'));

        $query = Supplier::query()->withCount('cltLayups')->latest();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        if ($request->boolean('export')) {
            $suppliers = $query->get();

            $lines = collect([
                ['Name', 'Code', 'Total Layups', 'Created At'],
            ])->merge(
                $suppliers->map(fn (Supplier $supplier) => [
                    $supplier->name,
                    $supplier->supplier_code,
                    $supplier->clt_layups_count,
                    optional($supplier->created_at)?->format('Y-m-d H:i:s'),
                ])
            );

            $csv = $lines
                ->map(fn (array $line) => collect($line)->map(
                    fn ($value) => '"' . str_replace('"', '""', (string) $value) . '"'
                )->implode(','))
                ->implode("\n");

            return response($csv, Response::HTTP_OK, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="suppliers.csv"',
            ]);
        }

        $suppliers = $query->paginate(5)->withQueryString();

        return view('pages.supplier.index', compact('suppliers', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $supplier = Supplier::create($this->validatedData($request));

        return redirect()
            ->route('supplier.index')
            ->with('status', "Supplier {$supplier->name} created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        $supplier->loadCount('cltLayups');
        $primaryLayup = $supplier->cltLayups()->latest()->first();
        $layups = $supplier->cltLayups()->latest()->paginate(4, ['*'], 'layups_page')->withQueryString();

        return view('pages.supplier.show', compact('supplier', 'layups', 'primaryLayup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        return view('pages.supplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $supplier->update($this->validatedData($request));

        return redirect()
            ->route('supplier.index')
            ->with('status', "Supplier {$supplier->name} updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Supplier $supplier)
    {
        $name = $supplier->name;
        $supplier->delete();

        return redirect()
            ->route('supplier.index')
            ->with('status', "Supplier {$name} deleted successfully.");
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);
    }
}
