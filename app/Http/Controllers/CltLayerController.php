<?php

namespace App\Http\Controllers;

use App\Contracts\Repositories\CltLayupRepositoryInterface;
use App\Contracts\Services\CltLayerServiceInterface;
use App\Http\Requests\CltLayer\StoreCltLayerRequest;
use App\Http\Requests\CltLayer\UpdateCltLayerRequest;
use App\Models\CltLayer;
use Illuminate\Http\Request;

class CltLayerController extends Controller
{
    public function __construct(
        private readonly CltLayerServiceInterface $layerService,
        private readonly CltLayupRepositoryInterface $layupRepository
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', CltLayer::class);

        $layupId = $request->integer('layup');
        $layers = $this->layerService->paginate($layupId);

        return view('pages.clt-layer.index', compact('layers', 'layupId'));
    }

    public function create(Request $request)
    {
        $this->authorize('create', CltLayer::class);

        $layups = $this->layupRepository->allOrderedWithSupplier();
        $selectedLayup = $request->integer('layup')
            ? $layups->firstWhere('id', $request->integer('layup'))
            : null;

        return view('pages.clt-layer.create', compact('layups', 'selectedLayup'));
    }

    public function store(StoreCltLayerRequest $request)
    {
        $layer = $this->layerService->create($request->validated());

        return redirect()
            ->route('clt-layup.show', $layer->clt_layup_id)
            ->with('status', "Layer L{$layer->layer_order} created successfully.");
    }

    public function show(CltLayer $cltLayer)
    {
        $this->authorize('view', $cltLayer);

        $cltLayer = $this->layerService->getShowData($cltLayer);

        return view('pages.clt-layer.show', compact('cltLayer'));
    }

    public function edit(CltLayer $cltLayer)
    {
        $this->authorize('update', $cltLayer);

        $layups = $this->layupRepository->allOrderedWithSupplier();
        $cltLayer = $this->layerService->getShowData($cltLayer);

        return view('pages.clt-layer.edit', compact('cltLayer', 'layups'));
    }

    public function update(UpdateCltLayerRequest $request, CltLayer $cltLayer)
    {
        $cltLayer = $this->layerService->update($cltLayer, $request->validated());

        return redirect()
            ->route('clt-layup.show', $cltLayer->clt_layup_id)
            ->with('status', "Layer L{$cltLayer->layer_order} updated successfully.");
    }

    public function destroy(CltLayer $cltLayer)
    {
        $this->authorize('delete', $cltLayer);

        $layupId = $cltLayer->clt_layup_id;
        $label = 'L'.$cltLayer->layer_order;
        $this->layerService->delete($cltLayer);

        return redirect()
            ->route('clt-layup.show', $layupId)
            ->with('status', "Layer {$label} deleted successfully.");
    }
}
