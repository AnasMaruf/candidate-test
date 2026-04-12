<?php

namespace App\Repositories;

use App\Contracts\Repositories\SupplierRepositoryInterface;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EloquentSupplierRepository implements SupplierRepositoryInterface
{
    public function paginateWithSearch(string $search, int $perPage = 5): LengthAwarePaginator
    {
        $query = Supplier::query()->withCount('cltLayups')->latest();

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function getForExport(string $search = ''): Collection
    {
        $query = Supplier::query()->withCount('cltLayups')->latest();

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        return $query->get();
    }

    public function create(array $data): Supplier
    {
        return Supplier::create($data);
    }

    public function update(Supplier $supplier, array $data): Supplier
    {
        $supplier->update($data);

        return $supplier->refresh();
    }

    public function delete(Supplier $supplier): void
    {
        $supplier->delete();
    }

    public function findForShow(Supplier $supplier, int $perPage = 4): array
    {
        $supplier->loadCount('cltLayups');
        $layups = $supplier->cltLayups()->latest()->paginate($perPage, ['*'], 'layups_page')->withQueryString();

        return compact('supplier', 'layups');
    }

    public function allOrdered(): Collection
    {
        return Supplier::query()->orderBy('name')->get();
    }
}
