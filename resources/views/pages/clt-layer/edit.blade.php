@include('pages.clt-layer._form', [
    'action' => route('clt-layer.update', $cltLayer),
    'method' => 'PUT',
    'layer' => $cltLayer,
    'layups' => $layups,
    'selectedLayup' => $cltLayer->cltLayup,
    'title' => 'Edit CLT Layer',
    'description' => 'Update composition details for this layer.',
    'submitLabel' => 'Save changes',
])
