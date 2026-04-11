@props([
    'action',
    'method' => 'POST',
    'supplier' => null,
    'submitLabel' => 'Save supplier',
    'title' => 'Supplier Form',
    'description' => 'Create or update supplier information.',
])

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-700">Suppliers</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
            </div>
            <a
                href="{{ route('supplier.index') }}"
                class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
            >
                Back to list
            </a>
        </div>
    </x-slot>

    <div class="bg-[#f7f5f1] py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                <div class="border-b border-[#efe7dc] px-6 py-5 sm:px-8">
                    <h2 class="text-lg font-semibold text-slate-900">Supplier Information</h2>
                    <p class="mt-1 text-sm text-slate-500">Only the supplier name is required with the current schema.</p>
                </div>

                <form method="POST" action="{{ $action }}" class="space-y-6 px-6 py-6 sm:px-8">
                    @csrf
                    @if ($method !== 'POST')
                        @method($method)
                    @endif

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Supplier name</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $supplier?->name) }}"
                            placeholder="Enter supplier company name"
                            class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                        />
                        @error('name')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-[#efe7dc] pt-6">
                        <a
                            href="{{ route('supplier.index') }}"
                            class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                        >
                            Cancel
                        </a>
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-full bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-800"
                        >
                            {{ $submitLabel }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
