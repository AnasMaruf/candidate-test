<?php

namespace App\Services;

use App\Contracts\Repositories\CltLayerRepositoryInterface;
use App\Contracts\Services\CltLayerServiceInterface;
use App\Models\CltLayer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CltLayerService implements CltLayerServiceInterface
{
    public function __construct(
        private readonly CltLayerRepositoryInterface $layers
    ) {}

    public function paginate(?int $layupId): LengthAwarePaginator
    {
        return $this->layers->paginate($layupId);
    }

    public function create(array $data): CltLayer
    {
        return $this->layers->create($data);
    }

    public function update(CltLayer $layer, array $data): CltLayer
    {
        return $this->layers->update($layer, $data);
    }

    public function delete(CltLayer $layer): void
    {
        $this->layers->delete($layer);
    }

    public function getShowData(CltLayer $layer): CltLayer
    {
        return $this->layers->findForShow($layer);
    }
}
