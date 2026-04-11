@props([
    'action',
    'method' => 'POST',
    'layup' => null,
    'suppliers',
    'selectedSupplier' => null,
    'submitLabel' => 'Save layup',
    'title' => 'Layup Form',
    'description' => 'Create or update a layup under the selected supplier.',
])

<x-app-layout>
    <x-slot name="header">
        @php
            $backTarget = old('supplier_id', $layup?->supplier_id ?? $selectedSupplier?->id);
        @endphp
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-700">Layups</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
            </div>
            <a
                href="{{ $backTarget ? route('supplier.show', $backTarget) : route('supplier.index') }}"
                class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
            >
                Back to supplier
            </a>
        </div>
    </x-slot>

    <div class="bg-[#f7f5f1] py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                <form method="POST" action="{{ $action }}" class="px-6 py-6 sm:px-8">
                    @csrf
                    @if ($method !== 'POST')
                        @method($method)
                    @endif

                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="supplier_id" class="mb-2 block text-sm font-medium text-slate-700">Supplier</label>
                            <select id="supplier_id" name="supplier_id" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $layup?->supplier_id ?? $selectedSupplier?->id) === (string) $supplier->id)>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Layup name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $layup?->name) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('name')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="thickness" class="mb-2 block text-sm font-medium text-slate-700">Thickness</label>
                            <input id="thickness" name="thickness" type="text" value="{{ old('thickness', $layup?->thickness) }}" placeholder="e.g. 175mm" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('thickness')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="ply_count" class="mb-2 block text-sm font-medium text-slate-700">Ply count</label>
                            <input id="ply_count" name="ply_count" type="number" min="1" value="{{ old('ply_count', $layup?->ply_count ?? 3) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('ply_count')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="species_grade" class="mb-2 block text-sm font-medium text-slate-700">Species / Grade</label>
                            <input id="species_grade" name="species_grade" type="text" value="{{ old('species_grade', $layup?->species_grade) }}" placeholder="e.g. Spruce / No. 2" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('species_grade')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="revision" class="mb-2 block text-sm font-medium text-slate-700">Revision</label>
                            <input id="revision" name="revision" type="text" value="{{ old('revision', $layup?->revision ?? 'Rev 1') }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('revision')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="mb-2 block text-sm font-medium text-slate-700">Status</label>
                            <select id="status" name="status" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @foreach (['active' => 'Active', 'draft' => 'Draft', 'archived' => 'Archived'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status', $layup?->status ?? 'draft') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="primary_contact" class="mb-2 block text-sm font-medium text-slate-700">Primary contact</label>
                            <input id="primary_contact" name="primary_contact" type="text" value="{{ old('primary_contact', $layup?->primary_contact) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('primary_contact')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="location" class="mb-2 block text-sm font-medium text-slate-700">Location</label>
                            <input id="location" name="location" type="text" value="{{ old('location', $layup?->location) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('location')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="material_certification" class="mb-2 block text-sm font-medium text-slate-700">Material certification</label>
                            <input id="material_certification" name="material_certification" type="text" value="{{ old('material_certification', $layup?->material_certification) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('material_certification')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="audit_date" class="mb-2 block text-sm font-medium text-slate-700">Audit date</label>
                            <input id="audit_date" name="audit_date" type="date" value="{{ old('audit_date', $layup?->audit_date?->format('Y-m-d')) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('audit_date')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-[#efe7dc] pt-6">
                        <a href="{{ $backTarget ? route('supplier.show', $backTarget) : route('supplier.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                            Cancel
                        </a>
                        <button type="submit" class="inline-flex items-center rounded-full bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-800">
                            {{ $submitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
