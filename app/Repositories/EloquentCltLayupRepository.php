<?php

namespace App\Repositories;

use App\Contracts\Repositories\CltLayupRepositoryInterface;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EloquentCltLayupRepository implements CltLayupRepositoryInterface
{
    public function paginate(?int $supplierId, int $perPage = 10): LengthAwarePaginator
    {
        $query = CltLayup::query()
            ->with('supplier')
            ->whereHas('supplier')
            ->latest();

        if ($supplierId) {
            $query->where('supplier_id', $supplierId);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function create(array $data): CltLayup
    {
        return CltLayup::create($data);
    }

    public function update(CltLayup $layup, array $data): CltLayup
    {
        $layup->update($data);

        return $layup->refresh();
    }

    public function delete(CltLayup $layup): void
    {
        $layup->delete();
    }

    public function findForShow(CltLayup $layup): CltLayup
    {
        $layup->load([
            'supplier',
            'cltLayers' => fn ($query) => $query->orderBy('layer_order'),
        ]);

        return $layup;
    }

    public function forSupplierExport(Supplier $supplier): Collection
    {
        return $supplier->cltLayups()->latest()->get();
    }

    public function allExistingForSupplierImport(Supplier $supplier): Collection
    {
        return $supplier->cltLayups()
            ->with(['cltLayers' => fn ($query) => $query->orderBy('layer_order')])
            ->get();
    }

    public function createDuplicateForSupplier(Supplier $supplier, array $data, string $baseName): CltLayup
    {
        $data['name'] = $this->generateImportedLayupName($supplier, $baseName);

        return $this->create($data);
    }

    public function allOrderedWithSupplier(): Collection
    {
        return CltLayup::query()
            ->with('supplier')
            ->whereHas('supplier')
            ->orderBy('name')
            ->get();
    }

    private function generateImportedLayupName(Supplier $supplier, string $baseName): string
    {
        $suffix = ' (imported)';
        $candidate = $baseName.$suffix;
        $counter = 2;

        while ($supplier->cltLayups()->where('name', $candidate)->exists()) {
            $candidate = $baseName.$suffix.' '.$counter;
            $counter++;
        }

        return $candidate;
    }
}
