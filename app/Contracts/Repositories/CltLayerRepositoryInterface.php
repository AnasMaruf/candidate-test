<?php

namespace App\Contracts\Repositories;

use App\Models\CltLayer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CltLayerRepositoryInterface
{
    public function paginate(?int $layupId, int $perPage = 12): LengthAwarePaginator;

    public function create(array $data): CltLayer;

    public function update(CltLayer $layer, array $data): CltLayer;

    public function delete(CltLayer $layer): void;

    public function findForShow(CltLayer $layer): CltLayer;
}
