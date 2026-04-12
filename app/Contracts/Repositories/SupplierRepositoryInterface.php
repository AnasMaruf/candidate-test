<?php

namespace App\Contracts\Repositories;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface SupplierRepositoryInterface
{
    public function paginateWithSearch(string $search, int $perPage = 5): LengthAwarePaginator;

    public function getForExport(string $search = ''): Collection;

    public function create(array $data): Supplier;

    public function update(Supplier $supplier, array $data): Supplier;

    public function delete(Supplier $supplier): void;

    public function findForShow(Supplier $supplier, int $perPage = 4): array;

    public function allOrdered(): Collection;
}
