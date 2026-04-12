<?php

namespace App\Contracts\Services;

use App\Models\CltLayup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CltLayupServiceInterface
{
    public function paginate(?int $supplierId): LengthAwarePaginator;

    public function create(array $data): CltLayup;

    public function update(CltLayup $layup, array $data): CltLayup;

    public function delete(CltLayup $layup): void;

    public function getShowData(CltLayup $layup): CltLayup;
}
