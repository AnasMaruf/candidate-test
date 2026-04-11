<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900">{{ __('Suppliers') }}</h1>
                <p class="mt-2 text-sm text-slate-500">Manage timber suppliers and material sourcing.</p>
            </div>
            <a
                href="{{ route('supplier.create') }}"
                class="inline-flex items-center rounded-full bg-emerald-700 px-5 py-3 text-sm font-medium text-white shadow-sm transition hover:bg-emerald-800"
            >
                + Add Supplier
            </a>
        </div>
    </x-slot>

    <div class="bg-[#f7f5f1] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <form action="{{ route('supplier.index') }}" method="GET" class="w-full max-w-md">
                    <div class="flex items-center gap-3 rounded-2xl border border-[#e4dbcf] bg-white px-4 py-3 shadow-sm">
                        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 3.471 9.768l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 9 3.5ZM5 9a4 4 0 1 1 8 0a4 4 0 0 1-8 0Z" clip-rule="evenodd" />
                        </svg>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            placeholder="Search suppliers by name..."
                            class="w-full border-0 bg-transparent p-0 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                        />
                    </div>
                </form>

                <div class="flex items-center gap-3 self-end">
                    <a
                        href="{{ route('supplier.index') }}"
                        class="inline-flex items-center rounded-full border border-[#e4dbcf] bg-white px-4 py-2.5 text-sm font-medium text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                    >
                        Filter
                    </a>
                    <a
                        href="{{ route('supplier.index', ['search' => $search, 'export' => 1]) }}"
                        class="inline-flex items-center rounded-full border border-[#e4dbcf] bg-white px-4 py-2.5 text-sm font-medium text-slate-600 shadow-sm transition hover:border-slate-300 hover:bg-slate-50"
                    >
                        Export
                    </a>
                </div>
            </div>

            <div class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#efe7dc] text-left">
                        <thead class="bg-[#fcfaf7]">
                            <tr class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">Total Layups</th>
                                <th class="px-6 py-4">Created At</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1ebe2]">
                            @forelse ($suppliers as $supplier)
                                <tr class="align-top text-sm text-slate-600">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-sm font-semibold text-emerald-700">
                                                {{ $supplier->initials }}
                                            </div>
                                            <div>
                                                <a href="{{ route('supplier.show', $supplier) }}" class="font-semibold text-slate-900 transition hover:text-emerald-700">
                                                    {{ $supplier->name }}
                                                </a>
                                                <p class="mt-1 text-xs uppercase tracking-[0.12em] text-slate-400">
                                                    ID: {{ $supplier->supplier_code }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 font-medium text-slate-700">{{ $supplier->clt_layups_count }}</td>
                                    <td class="px-6 py-5">{{ $supplier->created_at?->format('M d, Y') ?? '-' }}</td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('supplier.show', $supplier) }}"
                                                class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                                            >
                                                View
                                            </a>
                                            <a
                                                href="{{ route('supplier.edit', $supplier) }}"
                                                class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                                            >
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('supplier.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier?');">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="rounded-full border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="mx-auto max-w-sm">
                                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#f5f1eb] text-slate-400">
                                                <svg class="h-7 w-7" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 3.471 9.768l3.63 3.63a.75.75 0 1 0 1.06-1.06l-3.63-3.63A5.5 5.5 0 0 0 9 3.5ZM5 9a4 4 0 1 1 8 0a4 4 0 0 1-8 0Z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <h2 class="mt-4 text-lg font-semibold text-slate-900">No suppliers found</h2>
                                            <p class="mt-2 text-sm text-slate-500">Try another search keyword or add your first supplier.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-4 border-t border-[#efe7dc] px-6 py-4 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                    <p>
                        Showing {{ $suppliers->firstItem() ?? 0 }} to {{ $suppliers->lastItem() ?? 0 }} of {{ $suppliers->total() }} results.
                    </p>
                    {{ $suppliers->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
