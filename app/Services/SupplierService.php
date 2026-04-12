<?php

namespace App\Services;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Contracts\Services\SupplierServiceInterface;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupplierService implements SupplierServiceInterface
{
    public function __construct(
        private readonly SupplierRepositoryInterface $suppliers
    ) {}

    public function paginate(string $search): LengthAwarePaginator
    {
        return $this->suppliers->paginateWithSearch(trim($search));
    }

    public function exportCsv(string $search): StreamedResponse
    {
        $suppliers = $this->suppliers->getForExport(trim($search));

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
                fn ($value) => '"'.str_replace('"', '""', (string) $value).'"'
            )->implode(','))
            ->implode("\n");

        return response()->streamDownload(
            fn () => print ($csv),
            'suppliers.csv',
            [
                'Content-Type' => 'text/csv',
            ]
        );
    }

    public function create(array $data): Supplier
    {
        return $this->suppliers->create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        return $this->suppliers->update($supplier, $data);
    }

    public function delete(Supplier $supplier): void
    {
        $this->suppliers->delete($supplier);
    }

    public function getShowData(Supplier $supplier): array
    {
        return $this->suppliers->findForShow($supplier);
    }
}
