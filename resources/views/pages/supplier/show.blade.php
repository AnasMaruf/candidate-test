<x-app-layout>
    <x-slot name="header">
        <div class="space-y-5">
            <nav class="text-sm text-slate-400">
                <a href="{{ route('supplier.index') }}" class="transition hover:text-slate-600">Suppliers</a>
                <span class="mx-2">/</span>
                <span class="text-slate-500">{{ $supplier->name }}</span>
            </nav>

            <div class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white px-6 py-6 shadow-[0_18px_50px_rgba(54,44,25,0.08)] sm:px-8">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h1 class="text-3xl font-semibold tracking-tight text-slate-900">{{ $supplier->name }}</h1>
                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                Active Partner
                            </span>
                        </div>
                        <p class="mt-3 text-sm text-slate-400">ID | {{ $supplier->supplier_code }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('supplier.edit', $supplier) }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                            Edit Supplier
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-[22px] border border-[#e8e1d7] bg-white px-5 py-4 shadow-[0_18px_50px_rgba(54,44,25,0.06)]">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Primary Contact</p>
                    <p class="mt-3 text-sm font-medium text-slate-900">{{ $primaryLayup?->primary_contact ?? 'Not set yet' }}</p>
                </div>
                <div class="rounded-[22px] border border-[#e8e1d7] bg-white px-5 py-4 shadow-[0_18px_50px_rgba(54,44,25,0.06)]">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Location</p>
                    <p class="mt-3 text-sm font-medium text-slate-900">{{ $primaryLayup?->location ?? 'Not set yet' }}</p>
                </div>
                <div class="rounded-[22px] border border-[#e8e1d7] bg-white px-5 py-4 shadow-[0_18px_50px_rgba(54,44,25,0.06)]">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Material Certifications</p>
                    <p class="mt-3 text-sm font-medium text-slate-900">{{ $primaryLayup?->material_certification ?? 'Not set yet' }}</p>
                </div>
                <div class="rounded-[22px] border border-[#e8e1d7] bg-white px-5 py-4 shadow-[0_18px_50px_rgba(54,44,25,0.06)]">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Last Audit Date</p>
                    <p class="mt-3 text-sm font-medium text-slate-900">{{ $supplier->latestAuditDate() ?? 'Not set yet' }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            importModalOpen: {{ $errors->has('import_file') ? 'true' : 'false' }},
            conflictDetailOpen: false,
            importFileName: '',
            conflictStrategy: '{{ old('conflict_strategy', 'skip') }}',
            activeConflict: 0,
            conflicts: [
                {
                    code: 'CLT-5-150-L',
                    note: 'Conflict in layers 2 & 4',
                    status: 'open',
                    existingUpdatedAt: 'Oct 12, 2023',
                    sourceLine: 'Line 34 in CSV',
                    existing: [
                        { order: 1, thickness: '40', width: '150', angle: '0' },
                        { order: 2, thickness: '30', width: '150', angle: '90' },
                        { order: 3, thickness: '40', width: '150', angle: '0' },
                        { order: 4, thickness: '30', width: '150', angle: '90' },
                        { order: 5, thickness: '40', width: '150', angle: '0' },
                    ],
                    incoming: [
                        { order: 1, thickness: '40', width: '150', angle: '0', changed: false },
                        { order: 2, thickness: '35', width: '150', angle: '90', changed: true },
                        { order: 3, thickness: '40', width: '150', angle: '0', changed: false },
                        { order: 4, thickness: '35', width: '150', angle: '90', changed: true },
                        { order: 5, thickness: '40', width: '150', angle: '0', changed: false },
                    ]
                },
                {
                    code: 'CLT-3-120-S',
                    note: 'Thickness mismatch',
                    status: 'open',
                    existingUpdatedAt: 'Jan 08, 2024',
                    sourceLine: 'Line 41 in CSV',
                    existing: [
                        { order: 1, thickness: '35', width: '120', angle: '0' },
                        { order: 2, thickness: '25', width: '120', angle: '90' },
                        { order: 3, thickness: '35', width: '120', angle: '0' },
                    ],
                    incoming: [
                        { order: 1, thickness: '40', width: '120', angle: '0', changed: true },
                        { order: 2, thickness: '25', width: '120', angle: '90', changed: false },
                        { order: 3, thickness: '40', width: '120', angle: '0', changed: true },
                    ]
                },
                {
                    code: 'CLT-7-200-H',
                    note: 'Angle deviation',
                    status: 'open',
                    existingUpdatedAt: 'Feb 18, 2024',
                    sourceLine: 'Line 52 in CSV',
                    existing: [
                        { order: 1, thickness: '45', width: '200', angle: '0' },
                        { order: 2, thickness: '35', width: '200', angle: '90' },
                        { order: 3, thickness: '45', width: '200', angle: '0' },
                    ],
                    incoming: [
                        { order: 1, thickness: '45', width: '200', angle: '0', changed: false },
                        { order: 2, thickness: '35', width: '200', angle: '0', changed: true },
                        { order: 3, thickness: '45', width: '200', angle: '0', changed: false },
                    ]
                },
                {
                    code: 'CLT-3-180-std',
                    note: 'Resolved',
                    status: 'resolved',
                    existingUpdatedAt: 'Mar 05, 2024',
                    sourceLine: 'Line 12 in CSV',
                    existing: [
                        { order: 1, thickness: '30', width: '180', angle: '0' },
                        { order: 2, thickness: '30', width: '180', angle: '90' },
                        { order: 3, thickness: '30', width: '180', angle: '0' },
                    ],
                    incoming: [
                        { order: 1, thickness: '30', width: '180', angle: '0', changed: false },
                        { order: 2, thickness: '30', width: '180', angle: '90', changed: false },
                        { order: 3, thickness: '30', width: '180', angle: '0', changed: false },
                    ]
                }
            ],
            get openConflicts() {
                return this.conflicts.filter(conflict => conflict.status === 'open');
            },
            get resolvedConflicts() {
                return this.conflicts.filter(conflict => conflict.status === 'resolved');
            },
            openConflictDetail() {
                this.activeConflict = 0;
                this.conflictDetailOpen = true;
            },
            nextConflict() {
                if (this.activeConflict < this.openConflicts.length - 1) this.activeConflict++;
            },
            previousConflict() {
                if (this.activeConflict > 0) this.activeConflict--;
            },
            selectConflict(index) {
                this.activeConflict = index;
            }
        }"
        class="bg-[#f7f5f1] py-10"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('import_report'))
                @php($report = session('import_report'))
                <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-900">
                    <p class="font-semibold">{{ $report['status'] }}</p>
                    <p class="mt-2">
                        Strategy: <span class="font-medium capitalize">{{ $report['strategy'] }}</span> |
                        Created: <span class="font-medium">{{ $report['created'] }}</span> |
                        Updated: <span class="font-medium">{{ $report['updated'] }}</span> |
                        Duplicated: <span class="font-medium">{{ $report['duplicated'] }}</span> |
                        Skipped: <span class="font-medium">{{ $report['skipped'] }}</span>
                    </p>
                    @if (! empty($report['conflicts']))
                        <p class="mt-2 text-xs text-amber-800">
                            Conflicts: {{ implode(', ', array_slice($report['conflicts'], 0, 5)) }}
                            @if (count($report['conflicts']) > 5)
                                , and more
                            @endif
                        </p>
                    @endif
                </div>
            @endif

            <section class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                <div class="flex flex-col gap-4 border-b border-[#efe7dc] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">Associated Layups</h2>
                        <p class="mt-1 text-sm text-slate-500">Manage all layups linked to this supplier.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="importModalOpen = true"
                            class="inline-flex items-center rounded-full border border-[#e4dbcf] bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50"
                        >
                            Import
                        </button>
                        <a href="{{ route('supplier.layups.export', $supplier) }}" class="inline-flex items-center rounded-full border border-[#e4dbcf] bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                            Export
                        </a>
                        <a href="{{ route('clt-layup.create', ['supplier' => $supplier->id]) }}" class="inline-flex items-center rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                            + Add Layup
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#efe7dc] text-left">
                        <thead class="bg-[#fcfaf7]">
                            <tr class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
                                <th class="px-6 py-4">Layup ID</th>
                                <th class="px-6 py-4">Name</th>
                                <th class="px-6 py-4">Thickness</th>
                                <th class="px-6 py-4">Ply Count</th>
                                <th class="px-6 py-4">Species/Grade</th>
                                <th class="px-6 py-4">Revision</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1ebe2]">
                            @forelse ($layups as $layup)
                                <tr class="text-sm text-slate-600">
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-slate-500">{{ $layup->layup_code }}</td>
                                    <td class="px-6 py-4 font-medium text-slate-900">{{ $layup->name }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">{{ $layup->thickness }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex min-w-8 items-center justify-center rounded-md bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-700">
                                            {{ $layup->ply_count }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4">{{ $layup->species_grade }}</td>
                                    <td class="whitespace-nowrap px-6 py-4 text-slate-500">{{ $layup->revision }}</td>
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $layup->status_badge_classes }}">
                                            {{ ucfirst($layup->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('clt-layup.show', $layup) }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                                                View
                                            </a>
                                            <a href="{{ route('clt-layup.edit', $layup) }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('clt-layup.destroy', $layup) }}" onsubmit="return confirm('Delete this layup?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-full border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center">
                                        <div class="mx-auto max-w-sm">
                                            <h3 class="text-lg font-semibold text-slate-900">No layups linked yet</h3>
                                            <p class="mt-2 text-sm text-slate-500">Start by adding the first layup for this supplier.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col gap-4 border-t border-[#efe7dc] px-6 py-4 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                    <p>Showing {{ $layups->count() }} of {{ $supplier->clt_layups_count }} layups</p>
                    {{ $layups->onEachSide(1)->links() }}
                </div>
            </section>
        </div>

        <div
            x-cloak
            x-show="importModalOpen"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-slate-900/45"
            @click="importModalOpen = false"
        ></div>

        <div
            x-cloak
            x-show="importModalOpen"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
        >
            <div
                class="w-full max-w-md rounded-[26px] border border-[#e7dfd4] bg-white shadow-[0_25px_80px_rgba(38,31,18,0.22)]"
                @click.stop
            >
                <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-900">Import Layup Data</h3>
                    </div>
                    <button
                        type="button"
                        @click="importModalOpen = false"
                        class="rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                    >
                        <span class="sr-only">Close</span>
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.22 4.22a.75.75 0 0 1 1.06 0L10 8.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L11.06 10l4.72 4.72a.75.75 0 1 1-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 0 1-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <form method="POST" action="{{ route('supplier.layups.import', $supplier) }}" enctype="multipart/form-data" class="space-y-5 px-6 py-5">
                    @csrf
                    <label class="block cursor-pointer rounded-[18px] border border-dashed border-slate-300 bg-[#fbfaf8] px-6 py-8 text-center transition hover:border-emerald-400 hover:bg-emerald-50/30">
                        <input
                            name="import_file"
                            type="file"
                            accept=".csv,.xlsx"
                            class="hidden"
                            @change="importFileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                        >
                        <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M3.5 13A3.5 3.5 0 0 0 7 16.5h6A3.5 3.5 0 1 0 12.645 9.57a5 5 0 0 0-9.395 1.68A3 3 0 0 0 3.5 13Zm6.03-4.28a.75.75 0 0 1 .94 0l2 1.75a.75.75 0 1 1-.99 1.12l-.72-.63V14a.75.75 0 0 1-1.5 0v-3.04l-.72.63a.75.75 0 0 1-.99-1.12l2-1.75Z" />
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-slate-700">Click to upload or drag and drop</p>
                        <p class="mt-1 text-xs text-slate-400">CSV or XLSX files with layup columns</p>
                        <p x-show="importFileName" x-text="importFileName" class="mt-3 text-xs font-medium text-emerald-700"></p>
                    </label>
                    @error('import_file')
                        <p class="-mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror

                    <div>
                        <p class="text-sm font-medium text-slate-700">Required Conflict Handling</p>
                        <div class="mt-3 overflow-hidden rounded-2xl border border-[#ebe3d8]">
                            <button
                                type="button"
                                @click="conflictStrategy = 'skip'"
                                :class="conflictStrategy === 'skip' ? 'bg-slate-50 text-slate-900' : 'bg-white text-slate-500'"
                                class="flex w-full items-center justify-between border-b border-[#efe7dc] px-4 py-3 text-sm transition"
                            >
                                <span>Skip Conflict</span>
                                <span class="text-xs text-slate-400">Safe</span>
                            </button>
                            <button
                                type="button"
                                @click="conflictStrategy = 'overwrite'"
                                :class="conflictStrategy === 'overwrite' ? 'bg-amber-50 text-amber-900' : 'bg-white text-slate-500'"
                                class="flex w-full items-center justify-between border-b border-[#efe7dc] px-4 py-3 text-sm transition"
                            >
                                <span>Overwrite Existing</span>
                                <span class="text-xs text-slate-400">Risky</span>
                            </button>
                            <button
                                type="button"
                                @click="conflictStrategy = 'duplicate'"
                                :class="conflictStrategy === 'duplicate' ? 'bg-emerald-50 text-emerald-900' : 'bg-white text-slate-500'"
                                class="flex w-full items-center justify-between border-b border-[#efe7dc] px-4 py-3 text-sm transition"
                            >
                                <span>Duplicate Layup</span>
                                <span class="text-xs text-slate-400">Creates copy</span>
                            </button>
                            <button
                                type="button"
                                @click="conflictStrategy = 'reject'"
                                :class="conflictStrategy === 'reject' ? 'bg-rose-50 text-rose-900' : 'bg-white text-slate-500'"
                                class="flex w-full items-center justify-between px-4 py-3 text-sm transition"
                            >
                                <span>Reject Entire Import</span>
                                <span class="text-xs text-slate-400">Risky</span>
                            </button>
                        </div>
                        <input type="hidden" name="conflict_strategy" :value="conflictStrategy">
                    </div>

                    <button
                        type="button"
                        @click="openConflictDetail()"
                        class="block w-full rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-left transition hover:border-rose-300 hover:bg-rose-100/70"
                    >
                        <p class="text-sm font-semibold text-rose-700">Potential Conflicts Detected</p>
                        <p class="mt-1 text-xs leading-5 text-rose-600">
                            Conflict is matched by layup name within this supplier. Duplicate will add a suffix like <span class="font-semibold">"(imported)"</span>.
                        </p>
                    </button>

                    <div class="flex items-center justify-end gap-3 border-t border-[#efe7dc] pt-4">
                        <button
                            type="button"
                            @click="importModalOpen = false"
                            class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            class="inline-flex items-center rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800"
                        >
                            Confirm Import
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-cloak
            x-show="conflictDetailOpen"
            x-transition.opacity
            class="fixed inset-0 z-[60] bg-slate-900/55"
            @click="conflictDetailOpen = false"
        ></div>

        <div
            x-cloak
            x-show="conflictDetailOpen"
            x-transition
            class="fixed inset-0 z-[70] flex items-center justify-center p-4"
        >
            <div
                class="flex h-[min(88vh,760px)] w-full max-w-6xl flex-col overflow-hidden rounded-[28px] border border-[#e7dfd4] bg-white shadow-[0_30px_90px_rgba(38,31,18,0.26)]"
                @click.stop
            >
                <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-slate-900">Conflict Resolution: Import <span class="text-slate-500">[2023-10-CLT-Specs.csv]</span></h3>
                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Needs Review</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">Please review discrepancies between incoming data and existing records.</p>
                    </div>
                    <button
                        type="button"
                        @click="conflictDetailOpen = false"
                        class="rounded-full p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M4.22 4.22a.75.75 0 0 1 1.06 0L10 8.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L11.06 10l4.72 4.72a.75.75 0 1 1-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 0 1-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <div class="grid min-h-0 flex-1 grid-cols-[260px_1fr]">
                    <aside class="border-r border-[#efe7dc] bg-[#fcfaf7] p-4">
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700">
                            Conflicting Layups (<span x-text="openConflicts.length"></span>)
                        </div>

                        <div class="mt-4 space-y-2">
                            <template x-for="(conflict, index) in openConflicts" :key="conflict.code">
                                <button
                                    type="button"
                                    @click="selectConflict(index)"
                                    :class="activeConflict === index ? 'border-emerald-300 bg-emerald-50' : 'border-[#ebe3d8] bg-white'"
                                    class="block w-full rounded-2xl border px-4 py-3 text-left transition"
                                >
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900" x-text="conflict.code"></p>
                                            <p class="mt-1 text-xs text-slate-500" x-text="conflict.note"></p>
                                        </div>
                                        <span class="mt-1 h-2.5 w-2.5 rounded-full bg-rose-400"></span>
                                    </div>
                                </button>
                            </template>
                        </div>

                        <div class="mt-6">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">Resolved</p>
                            <div class="mt-2 space-y-2">
                                <template x-for="conflict in resolvedConflicts" :key="conflict.code">
                                    <div class="flex items-center justify-between rounded-2xl border border-[#ebe3d8] bg-white px-4 py-3">
                                        <div>
                                            <p class="text-sm font-medium text-slate-700" x-text="conflict.code"></p>
                                            <p class="text-xs text-slate-400" x-text="conflict.note"></p>
                                        </div>
                                        <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700">✓</span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </aside>

                    <section class="flex min-h-0 flex-col">
                        <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-4">
                            <h4 class="text-lg font-semibold text-slate-900">
                                <span x-text="openConflicts[activeConflict]?.code"></span> Comparison
                            </h4>
                            <p class="text-xs font-medium text-slate-400">Difference highlighted in red</p>
                        </div>

                        <div class="grid min-h-0 flex-1 grid-cols-1 gap-4 p-4 xl:grid-cols-2">
                            <div class="overflow-hidden rounded-[24px] border border-[#ebe3d8] bg-white">
                                <div class="border-b border-[#efe7dc] px-5 py-4">
                                    <h5 class="text-sm font-semibold text-slate-900">Existing Version</h5>
                                    <p class="mt-1 text-xs text-slate-400">Last updated: <span x-text="openConflicts[activeConflict]?.existingUpdatedAt"></span></p>
                                </div>
                                <div class="overflow-auto">
                                    <table class="min-w-full text-left">
                                        <thead class="bg-[#fcfaf7]">
                                            <tr class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">
                                                <th class="px-4 py-3">Order</th>
                                                <th class="px-4 py-3">Thickness (mm)</th>
                                                <th class="px-4 py-3">Width (mm)</th>
                                                <th class="px-4 py-3">Angle (°)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#f1ebe2]">
                                            <template x-for="row in openConflicts[activeConflict]?.existing || []" :key="'existing-' + row.order">
                                                <tr class="text-sm text-slate-700">
                                                    <td class="px-4 py-3" x-text="row.order"></td>
                                                    <td class="px-4 py-3" x-text="row.thickness"></td>
                                                    <td class="px-4 py-3" x-text="row.width"></td>
                                                    <td class="px-4 py-3" x-text="row.angle"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-4">
                                    <button type="button" class="inline-flex w-full items-center justify-center rounded-full border border-[#cfe0d7] bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                                        Keep Existing
                                    </button>
                                </div>
                            </div>

                            <div class="overflow-hidden rounded-[24px] border border-[#ebe3d8] bg-white">
                                <div class="border-b border-[#efe7dc] px-5 py-4">
                                    <h5 class="text-sm font-semibold text-slate-900">Importing Version</h5>
                                    <p class="mt-1 text-xs text-slate-400">Source: <span x-text="openConflicts[activeConflict]?.sourceLine"></span></p>
                                </div>
                                <div class="overflow-auto">
                                    <table class="min-w-full text-left">
                                        <thead class="bg-[#fcfaf7]">
                                            <tr class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">
                                                <th class="px-4 py-3">Order</th>
                                                <th class="px-4 py-3">Thickness (mm)</th>
                                                <th class="px-4 py-3">Width (mm)</th>
                                                <th class="px-4 py-3">Angle (°)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#f1ebe2]">
                                            <template x-for="row in openConflicts[activeConflict]?.incoming || []" :key="'incoming-' + row.order">
                                                <tr :class="row.changed ? 'bg-rose-50 text-rose-700' : 'text-slate-700'" class="text-sm">
                                                    <td class="px-4 py-3" x-text="row.order"></td>
                                                    <td class="px-4 py-3" x-text="row.thickness"></td>
                                                    <td class="px-4 py-3" x-text="row.width"></td>
                                                    <td class="px-4 py-3" x-text="row.angle"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="p-4">
                                    <button type="button" class="inline-flex w-full items-center justify-center rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                                        Accept New
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-[#efe7dc] px-6 py-4 text-sm">
                            <button type="button" @click="previousConflict()" class="text-slate-500 transition hover:text-slate-700">
                                ← Previous Conflict
                            </button>
                            <p class="font-medium text-slate-500">
                                <span x-text="activeConflict + 1"></span> of <span x-text="openConflicts.length"></span> discrepancies
                            </p>
                            <button type="button" @click="nextConflict()" class="text-slate-500 transition hover:text-slate-700">
                                Next Conflict →
                            </button>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
