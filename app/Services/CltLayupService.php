<?php

namespace App\Services;

use App\Contracts\Repositories\CltLayupRepositoryInterface;
use App\Contracts\Services\CltLayupServiceInterface;
use App\Models\CltLayup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CltLayupService implements CltLayupServiceInterface
{
    public function __construct(
        private readonly CltLayupRepositoryInterface $layups
    ) {}

    public function paginate(?int $supplierId): LengthAwarePaginator
    {
        return $this->layups->paginate($supplierId);
    }

    public function create(array $data): CltLayup
    {
        return $this->layups->create($data);
    }

    public function update(CltLayup $layup, array $data): CltLayup
    {
        return $this->layups->update($layup, $data);
    }

    public function delete(CltLayup $layup): void
    {
        $this->layups->delete($layup);
    }

    public function getShowData(CltLayup $layup): CltLayup
    {
        return $this->layups->findForShow($layup);
    }
}
