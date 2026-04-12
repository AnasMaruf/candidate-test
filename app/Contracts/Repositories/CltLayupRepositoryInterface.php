<?php

namespace App\Contracts\Repositories;

use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CltLayupRepositoryInterface
{
    public function paginate(?int $supplierId, int $perPage = 10): LengthAwarePaginator;

    public function create(array $data): CltLayup;

    public function update(CltLayup $layup, array $data): CltLayup;

    public function delete(CltLayup $layup): void;

    public function findForShow(CltLayup $layup): CltLayup;

    public function forSupplierExport(Supplier $supplier): Collection;

    public function allExistingForSupplierImport(Supplier $supplier): Collection;

    public function createDuplicateForSupplier(Supplier $supplier, array $data, string $baseName): CltLayup;

    public function allOrderedWithSupplier(): Collection;
}
