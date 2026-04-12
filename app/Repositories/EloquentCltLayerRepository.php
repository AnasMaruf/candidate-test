<?php

namespace App\Repositories;

use App\Contracts\Repositories\CltLayerRepositoryInterface;
use App\Models\CltLayer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentCltLayerRepository implements CltLayerRepositoryInterface
{
    public function paginate(?int $layupId, int $perPage = 12): LengthAwarePaginator
    {
        $query = CltLayer::query()
            ->with('cltLayup.supplier')
            ->whereHas('cltLayup.supplier')
            ->orderBy('layer_order');

        if ($layupId) {
            $query->where('clt_layup_id', $layupId);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function create(array $data): CltLayer
    {
        return CltLayer::create($data);
    }

    public function update(CltLayer $layer, array $data): CltLayer
    {
        $layer->update($data);

        return $layer->refresh();
    }

    public function delete(CltLayer $layer): void
    {
        $layer->delete();
    }

    public function findForShow(CltLayer $layer): CltLayer
    {
        $layer->load('cltLayup.supplier');

        return $layer;
    }
}
