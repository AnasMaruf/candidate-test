@include('pages.clt-layup._form', [
    'action' => route('clt-layup.store'),
    'suppliers' => $suppliers,
    'selectedSupplier' => $selectedSupplier,
    'title' => 'Add Layup',
    'description' => 'Create a new layup and attach it to a supplier.',
    'submitLabel' => 'Create layup',
])
