<?php

namespace App\Http\Controllers;

use App\Models\CltLayer;
use App\Models\CltLayup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CltLayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $layupId = $request->integer('layup');
        $query = CltLayer::query()->with('cltLayup.supplier')->orderBy('layer_order');

        if ($layupId) {
            $query->where('clt_layup_id', $layupId);
        }

        $layers = $query->paginate(12)->withQueryString();

        return view('pages.clt-layer.index', compact('layers', 'layupId'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $layups = CltLayup::with('supplier')->orderBy('name')->get();
        $selectedLayup = $request->integer('layup')
            ? CltLayup::with('supplier')->find($request->integer('layup'))
            : null;

        return view('pages.clt-layer.create', compact('layups', 'selectedLayup'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $layer = CltLayer::create($this->validatedData($request));

        return redirect()
            ->route('clt-layup.show', $layer->clt_layup_id)
            ->with('status', "Layer L{$layer->layer_order} created successfully.");
    }

    /**
     * Display the specified resource.
     */
    public function show(CltLayer $cltLayer)
    {
        $cltLayer->load('cltLayup.supplier');

        return view('pages.clt-layer.show', compact('cltLayer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CltLayer $cltLayer)
    {
        $layups = CltLayup::with('supplier')->orderBy('name')->get();
        $cltLayer->load('cltLayup.supplier');

        return view('pages.clt-layer.edit', compact('cltLayer', 'layups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CltLayer $cltLayer)
    {
        $cltLayer->update($this->validatedData($request));

        return redirect()
            ->route('clt-layup.show', $cltLayer->clt_layup_id)
            ->with('status', "Layer L{$cltLayer->layer_order} updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CltLayer $cltLayer)
    {
        $layupId = $cltLayer->clt_layup_id;
        $label = 'L' . $cltLayer->layer_order;
        $cltLayer->delete();

        return redirect()
            ->route('clt-layup.show', $layupId)
            ->with('status', "Layer {$label} deleted successfully.");
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'clt_layup_id' => ['required', 'integer', Rule::exists('clt_layups', 'id')],
            'layer_order' => ['required', 'integer', 'min:1', 'max:99'],
            'thickness' => ['required', 'numeric', 'min:0.01'],
            'width' => ['required', 'numeric', 'min:1'],
            'angle' => ['required', Rule::in([0, 90, '0', '90'])],
            'grade' => ['required', 'string', 'max:50'],
        ]);
    }
}
