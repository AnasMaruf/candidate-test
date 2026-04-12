<?php

namespace App\Contracts\Services;

use App\Models\CltLayer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CltLayerServiceInterface
{
    public function paginate(?int $layupId): LengthAwarePaginator;

    public function create(array $data): CltLayer;

    public function update(CltLayer $layer, array $data): CltLayer;

    public function delete(CltLayer $layer): void;

    public function getShowData(CltLayer $layer): CltLayer;
}
