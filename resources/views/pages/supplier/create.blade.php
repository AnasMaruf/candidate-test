@include('pages.supplier._form', [
    'action' => route('supplier.store'),
    'title' => 'Add Supplier',
    'description' => 'Create a new timber supplier for your sourcing workflow.',
    'submitLabel' => 'Create supplier',
])
