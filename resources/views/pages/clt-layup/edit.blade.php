@include('pages.clt-layup._form', [
    'action' => route('clt-layup.update', $cltLayup),
    'method' => 'PUT',
    'layup' => $cltLayup,
    'suppliers' => $suppliers,
    'selectedSupplier' => $cltLayup->supplier,
    'title' => 'Edit Layup',
    'description' => 'Update layup details and sourcing metadata.',
    'submitLabel' => 'Save changes',
])
