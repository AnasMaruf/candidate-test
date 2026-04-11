@include('pages.supplier._form', [
    'action' => route('supplier.update', $supplier),
    'method' => 'PUT',
    'supplier' => $supplier,
    'title' => 'Edit Supplier',
    'description' => 'Update the supplier record and keep sourcing data current.',
    'submitLabel' => 'Save changes',
])
