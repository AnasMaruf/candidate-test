<?php

namespace App\Contracts\Services;

use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

interface SupplierServiceInterface
{
    public function paginate(string $search): LengthAwarePaginator;

    public function exportCsv(string $search): StreamedResponse;

    public function create(array $data): Supplier;

    public function update(Supplier $supplier, array $data): Supplier;

    public function delete(Supplier $supplier): void;

    public function getShowData(Supplier $supplier): array;
}
