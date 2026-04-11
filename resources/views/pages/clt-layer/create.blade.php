@include('pages.clt-layer._form', [
    'action' => route('clt-layer.store'),
    'layups' => $layups,
    'selectedLayup' => $selectedLayup,
    'title' => 'Add CLT Layer',
    'description' => 'Create a new layer inside the selected layup.',
    'submitLabel' => 'Create layer',
])
