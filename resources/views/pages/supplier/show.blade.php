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

            <section class="overflow-hidden rounded-[18px] border border-[#dde3ea] bg-white shadow-[0_14px_36px_rgba(15,23,42,0.05)]">
                <div class="grid md:grid-cols-2 xl:grid-cols-4">
                    <div class="px-7 py-7 xl:border-r xl:border-[#dde3ea]">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.14em] text-[#9aa3b2]">Primary Contact</p>
                        <div class="mt-3 flex items-center gap-3 text-[16px] text-[#273548]">
                            <svg class="h-5 w-5 text-[#4a8b67]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v11a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5v-11Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 7 7 5 7-5" />
                            </svg>
                            <span>engineering@nordic.ca</span>
                        </div>
                    </div>
                    <div class="border-t border-[#dde3ea] px-7 py-7 md:border-t-0 md:border-l xl:border-l-0 xl:border-r">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.14em] text-[#9aa3b2]">Location</p>
                        <div class="mt-3 flex items-center gap-3 text-[16px] text-[#273548]">
                            <svg class="h-5 w-5 text-[#4a8b67]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s6-5.686 6-11a6 6 0 1 0-12 0c0 5.314 6 11 6 11Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            <span>Montreal, QC, Canada</span>
                        </div>
                    </div>
                    <div class="border-t border-[#dde3ea] px-7 py-7 xl:border-l-0 xl:border-r md:xl:border-r-[#dde3ea]">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.14em] text-[#9aa3b2]">Material Certifications</p>
                        <div class="mt-3 flex items-center gap-3 text-[16px] text-[#273548]">
                            <svg class="h-5 w-5 text-[#4a8b67]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.2 2.02 2.97-.3.88 2.86 2.66 1.36-1.13 2.76 1.13 2.76-2.66 1.36-.88 2.86-2.97-.3L12 21l-2.2-2.02-2.97.3-.88-2.86-2.66-1.36 1.13-2.76L3.3 9.64l2.66-1.36.88-2.86 2.97.3L12 3Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="m9.5 12 1.7 1.7 3.3-3.4" />
                            </svg>
                            <span>SPF No. 1/2, D. Fir-L</span>
                        </div>
                    </div>
                    <div class="border-t border-[#dde3ea] px-7 py-7 md:border-l xl:border-l-0">
                        <p class="text-[12px] font-semibold uppercase tracking-[0.14em] text-[#9aa3b2]">Last Audit Date</p>
                        <div class="mt-3 flex items-center gap-3 text-[16px] text-[#273548]">
                            <svg class="h-5 w-5 text-[#4a8b67]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3m8-3v3M4 9h16M5 5.5h14A1.5 1.5 0 0 1 20.5 7v12A1.5 1.5 0 0 1 19 20.5H5A1.5 1.5 0 0 1 3.5 19V7A1.5 1.5 0 0 1 5 5.5Z" />
                            </svg>
                            <span>Oct 12, 2023</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </x-slot>

    @php($importPreview = session('import_preview'))
    <div
        x-data="{
            importModalOpen: {{ ($errors->has('import_file') && ! $importPreview) ? 'true' : 'false' }},
            conflictDetailOpen: {{ $importPreview ? 'true' : 'false' }},
            importFileName: '',
            conflictStrategy: '{{ old('conflict_strategy', 'skip') }}',
            dryRun: {{ old('dry_run') ? 'true' : 'false' }},
            activeConflict: 0,
            pendingImportId: @js($importPreview['pending_import_id'] ?? null),
            previewFileName: @js($importPreview['file_name'] ?? null),
            conflicts: @js($importPreview['conflicts'] ?? []),
            resolutions: @js(old('conflict_resolutions') ? json_decode(old('conflict_resolutions'), true) : []),
            strategyOptions: {
                skip: 'Skip conflicts (Default)',
                overwrite: 'Overwrite existing',
                duplicate: 'Duplicate layup',
                reject: 'Reject entire import',
                manual: 'Resolve manually'
            },
            get openConflicts() {
                return this.conflicts;
            },
            get canOpenConflictPreview() {
                return this.dryRun && this.openConflicts.length > 0;
            },
            currentConflict() {
                return this.openConflicts[this.activeConflict] || null;
            },
            openConflictDetail() {
                if (! this.canOpenConflictPreview) return;
                this.activeConflict = 0;
                this.conflictDetailOpen = true;
            },
            nextConflict() {
                if (this.openConflicts.length === 0) return;
                this.activeConflict = (this.activeConflict + 1) % this.openConflicts.length;
            },
            previousConflict() {
                if (this.openConflicts.length === 0) return;
                this.activeConflict = (this.activeConflict - 1 + this.openConflicts.length) % this.openConflicts.length;
            },
            selectConflict(index) {
                this.activeConflict = index;
            },
            chooseResolution(decision) {
                const conflict = this.currentConflict();
                if (! conflict) return;
                this.resolutions[conflict.key] = decision;
            },
            isResolved(conflict) {
                return ['existing', 'incoming'].includes(this.resolutions[conflict.key]);
            },
            resolutionFor(conflict) {
                return this.resolutions[conflict.key] || null;
            },
            allResolved() {
                return this.openConflicts.length > 0 && this.openConflicts.every(conflict => this.isResolved(conflict));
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
                    <div class="flex items-center gap-2">
                        <p class="font-semibold">{{ $report['status'] }}</p>
                        @if (! empty($report['dry_run']))
                            <span class="rounded-full bg-white px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-amber-700 ring-1 ring-inset ring-amber-200">Dry Run</span>
                        @endif
                    </div>
                    <p class="mt-2">
                        Strategy: <span class="font-medium capitalize">{{ $report['strategy'] }}</span> |
                        Created: <span class="font-medium">{{ $report['created'] }}</span> |
                        Updated: <span class="font-medium">{{ $report['updated'] }}</span> |
                        Duplicated: <span class="font-medium">{{ $report['duplicated'] }}</span> |
                        Skipped: <span class="font-medium">{{ $report['skipped'] }}</span> |
                        Unchanged: <span class="font-medium">{{ $report['unchanged'] ?? 0 }}</span>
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
                            accept=".csv,.xlsx,.json"
                            class="hidden"
                            @change="importFileName = $event.target.files[0] ? $event.target.files[0].name : ''"
                        >
                        <div class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path d="M3.5 13A3.5 3.5 0 0 0 7 16.5h6A3.5 3.5 0 1 0 12.645 9.57a5 5 0 0 0-9.395 1.68A3 3 0 0 0 3.5 13Zm6.03-4.28a.75.75 0 0 1 .94 0l2 1.75a.75.75 0 1 1-.99 1.12l-.72-.63V14a.75.75 0 0 1-1.5 0v-3.04l-.72.63a.75.75 0 0 1-.99-1.12l2-1.75Z" />
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-slate-700">Click to upload or drag and drop</p>
                        <p class="mt-1 text-xs text-slate-400">CSV, XLSX, or JSON files. Use the Excel template below as the import reference.</p>
                        <p x-show="importFileName" x-text="importFileName" class="mt-3 text-xs font-medium text-emerald-700"></p>
                    </label>
                    @error('import_file')
                        <p class="-mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror

                    <div>
                        <p class="text-sm font-medium text-[#4c3b32]">Conflict Resolution Strategy</p>
                        <div class="mt-3 relative">
                            <select
                                name="conflict_strategy"
                                x-model="conflictStrategy"
                                class="w-full appearance-none rounded-[22px] border border-[#e7e1db] bg-white px-6 py-5 pr-14 text-[17px] font-medium text-[#4c3b32] shadow-[0_2px_8px_rgba(15,23,42,0.05)] focus:border-[#bfa694] focus:outline-none focus:ring-2 focus:ring-[#eadfd5]"
                            >
                                <option value="skip">Skip conflicts (Default)</option>
                                <option value="overwrite">Overwrite existing</option>
                                <option value="duplicate">Duplicate layup</option>
                                <option value="reject">Reject entire import</option>
                                <option value="manual">Resolve manually</option>
                            </select>
                            <svg class="pointer-events-none absolute right-6 top-1/2 h-6 w-6 -translate-y-1/2 text-slate-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.08 1.04l-4.25 4.51a.75.75 0 0 1-1.08 0l-4.25-4.51a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>

                    <label class="flex items-start justify-between gap-4 rounded-[22px] border border-[#e7e1db] bg-white px-6 py-6 shadow-[0_2px_8px_rgba(15,23,42,0.04)]">
                        <div class="flex items-start gap-4">
                            <input
                                type="checkbox"
                                name="dry_run"
                                value="1"
                                x-model="dryRun"
                                class="mt-1 h-7 w-7 rounded-xl border-[#ddd4c8] text-emerald-700 focus:ring-emerald-200"
                            >
                            <div>
                                <p class="text-[17px] font-medium text-[#4c3b32]">Run as Dry Run</p>
                                <p class="mt-2 text-sm leading-6 text-slate-400">Simulate the import process without saving changes to the database.</p>
                            </div>
                        </div>
                        <svg class="mt-1 h-8 w-8 text-[#4c3b32]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-4 0v5.382l-5.447 7.624A3 3 0 0 0 8 21h8a3 3 0 0 0 2.447-4.994L13 8.382V3" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14h5" />
                        </svg>
                    </label>

                    <a
                        href="{{ route('supplier.layups.import-template', $supplier) }}"
                        class="flex items-center justify-between rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-left transition hover:border-sky-300 hover:bg-sky-100/70"
                    >
                        <div>
                            <p class="text-sm font-semibold text-sky-800">Download Import Template</p>
                            <p class="mt-1 text-xs leading-5 text-sky-700">Unduh contoh `Excel (.xlsx)` dengan kolom yang sesuai dengan importer saat ini. Jika di-upload ulang tanpa perubahan, hasilnya akan tercatat sebagai `unchanged`, bukan conflict.</p>
                        </div>
                        <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-sky-700 ring-1 ring-inset ring-sky-200">XLSX</span>
                    </a>

                    <div class="hidden">
                        <p class="text-sm font-medium text-slate-700">Required Conflict Handling</p>
                        <p class="mt-2 text-xs leading-5 text-slate-500">
                            Conflict hanya muncul jika layup dengan nama yang sama sudah ada pada supplier ini dan data incoming berbeda dari data existing. Jika file yang di-upload identik, hasil import akan ditandai sebagai <span class="font-semibold text-slate-700">unchanged</span>, bukan conflict.
                        </p>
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
                                class="flex w-full items-center justify-between border-b border-[#efe7dc] px-4 py-3 text-sm transition"
                            >
                                <span>Reject Entire Import</span>
                                <span class="text-xs text-slate-400">Risky</span>
                            </button>
                            <button
                                type="button"
                                @click="conflictStrategy = 'manual'"
                                :class="conflictStrategy === 'manual' ? 'bg-sky-50 text-sky-900' : 'bg-white text-slate-500'"
                                class="flex w-full items-center justify-between px-4 py-3 text-sm transition"
                            >
                                <span>Resolve Manually</span>
                                <span class="text-xs text-slate-400">Side-by-side review</span>
                            </button>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="openConflictDetail()"
                        :disabled="!canOpenConflictPreview"
                        :class="canOpenConflictPreview ? 'border-[#efc9c2] bg-[#fff7f6] hover:border-[#dca9a0] hover:bg-[#fff1ef]' : 'cursor-not-allowed border-[#e7e1db] bg-white'"
                        class="block w-full rounded-[22px] border px-8 py-8 text-left transition"
                    >
                        <div class="flex items-start gap-5">
                            <div class="mt-1 shrink-0">
                                <svg class="h-10 w-10" :class="canOpenConflictPreview ? 'text-[#b45d51]' : 'text-slate-300'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.72 3h16.92a2 2 0 0 0 1.72-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                </svg>
                            </div>
                            <div>
                                <p :class="canOpenConflictPreview ? 'text-[#b45d51]' : 'text-slate-700'" class="text-[17px] font-semibold">Potential Conflicts Detected</p>
                                <p :class="canOpenConflictPreview ? 'text-[#c07b73]' : 'text-slate-500'" class="mt-3 text-[15px] leading-8">
                                    <span x-show="!dryRun">
                                        Conflict preview hanya tersedia saat <span class="font-semibold">Dry Run</span> dicentang.
                                    </span>
                                    <span x-show="dryRun && openConflicts.length === 0">
                                        Dry run belum menemukan discrepancy terhadap data existing di database.
                                    </span>
                                    <span x-show="canOpenConflictPreview">
                                        <span x-text="openConflicts.length"></span> discrepancies differ from current supplier data in the database.
                                        <span class="underline underline-offset-4">View details</span>
                                    </span>
                                </p>
                            </div>
                        </div>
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
            <form
                method="POST"
                action="{{ route('supplier.layups.import', $supplier) }}"
                class="flex h-[min(88vh,760px)] w-full max-w-6xl flex-col overflow-hidden rounded-[28px] border border-[#e7dfd4] bg-white shadow-[0_30px_90px_rgba(38,31,18,0.26)]"
                @click.stop
            >
                @csrf
                <input type="hidden" name="pending_import_id" :value="pendingImportId">
                <template x-for="conflict in openConflicts" :key="'resolution-' + conflict.key">
                    <input type="hidden" :name="'conflict_resolutions[' + conflict.key + ']'" :value="resolutionFor(conflict) || ''">
                </template>

                <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-4">
                    <div>
                        <div class="flex items-center gap-3">
                            <h3 class="text-lg font-semibold text-slate-900">Conflict Resolution: Import <span class="text-slate-500" x-text="previewFileName ? '[' + previewFileName + ']' : ''"></span></h3>
                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-semibold text-amber-700">Needs Review</span>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">Review each discrepancy and choose whether to keep existing data or accept the incoming version.</p>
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
                            Discrepancies (<span x-text="openConflicts.length"></span>)
                        </div>

                        <div class="mt-4 space-y-2">
                            <template x-for="(conflict, index) in openConflicts" :key="conflict.key">
                                <button
                                    type="button"
                                    @click="selectConflict(index)"
                                    :class="activeConflict === index ? 'border-emerald-300 bg-emerald-50' : 'border-[#ebe3d8] bg-white'"
                                    class="block w-full rounded-2xl border px-4 py-3 text-left transition"
                                >
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900" x-text="conflict.label"></p>
                                            <p class="mt-1 text-xs text-slate-500" x-text="conflict.note"></p>
                                        </div>
                                        <span
                                            :class="isResolved(conflict) ? 'bg-emerald-400' : 'bg-rose-400'"
                                            class="mt-1 h-2.5 w-2.5 rounded-full"
                                        ></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </aside>

                    <section class="flex min-h-0 flex-col">
                        <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-4">
                            <div>
                                <h4 class="text-lg font-semibold text-slate-900" x-text="currentConflict()?.label || 'No conflicts'"></h4>
                                <p class="mt-1 text-xs font-medium text-slate-400">Field-level differences are highlighted.</p>
                            </div>
                            <p class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.14em] text-slate-500" x-text="currentConflict()?.type || ''"></p>
                        </div>

                        <div class="grid min-h-0 flex-1 grid-cols-1 gap-4 p-4 xl:grid-cols-2">
                            <div class="overflow-hidden rounded-[24px] border border-[#ebe3d8] bg-white">
                                <div class="border-b border-[#efe7dc] px-5 py-4">
                                    <h5 class="text-sm font-semibold text-slate-900">Existing Version</h5>
                                    <p class="mt-1 text-xs text-slate-400">Current supplier data</p>
                                </div>
                                <div class="divide-y divide-[#f1ebe2]">
                                    <template x-for="(label, field) in currentConflict()?.field_labels || {}" :key="'existing-' + field">
                                        <div :class="currentConflict()?.diff_fields.includes(field) ? 'bg-rose-50' : 'bg-white'" class="grid grid-cols-[160px_1fr] gap-4 px-5 py-4 text-sm">
                                            <p class="font-medium text-slate-500" x-text="label"></p>
                                            <p class="font-semibold text-slate-900" x-text="currentConflict()?.existing?.[field] || '—'"></p>
                                        </div>
                                    </template>
                                </div>
                                <div class="p-4">
                                    <button
                                        type="button"
                                        @click="chooseResolution('existing')"
                                        :class="currentConflict() && resolutionFor(currentConflict()) === 'existing' ? 'border-slate-900 bg-slate-900 text-white' : 'border-[#cfe0d7] bg-white text-slate-700'"
                                        class="inline-flex w-full items-center justify-center rounded-full border px-4 py-2.5 text-sm font-medium transition hover:border-slate-300 hover:bg-slate-50"
                                    >
                                        Keep Existing
                                    </button>
                                </div>
                            </div>

                            <div class="overflow-hidden rounded-[24px] border border-[#ebe3d8] bg-white">
                                <div class="border-b border-[#efe7dc] px-5 py-4">
                                    <h5 class="text-sm font-semibold text-slate-900">Incoming Version</h5>
                                    <p class="mt-1 text-xs text-slate-400">Imported file data</p>
                                </div>
                                <div class="divide-y divide-[#f1ebe2]">
                                    <template x-for="(label, field) in currentConflict()?.field_labels || {}" :key="'incoming-' + field">
                                        <div :class="currentConflict()?.diff_fields.includes(field) ? 'bg-emerald-50' : 'bg-white'" class="grid grid-cols-[160px_1fr] gap-4 px-5 py-4 text-sm">
                                            <p class="font-medium text-slate-500" x-text="label"></p>
                                            <p class="font-semibold text-slate-900" x-text="currentConflict()?.incoming?.[field] || '—'"></p>
                                        </div>
                                    </template>
                                </div>
                                <div class="p-4">
                                    <button
                                        type="button"
                                        @click="chooseResolution('incoming')"
                                        :class="currentConflict() && resolutionFor(currentConflict()) === 'incoming' ? 'bg-emerald-700 text-white' : 'bg-white text-slate-700 border border-emerald-200'"
                                        class="inline-flex w-full items-center justify-center rounded-full px-4 py-2.5 text-sm font-medium transition hover:bg-emerald-800 hover:text-white"
                                    >
                                        Accept Incoming
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-[#efe7dc] px-6 py-4 text-sm">
                            <button type="button" @click="previousConflict()" class="text-slate-500 transition hover:text-slate-700">
                                ← Previous Conflict
                            </button>
                            <p class="font-medium text-slate-500">
                                <span x-text="openConflicts.length ? activeConflict + 1 : 0"></span> of <span x-text="openConflicts.length"></span> discrepancies
                            </p>
                            <div class="flex items-center gap-3">
                                <button type="button" @click="nextConflict()" class="text-slate-500 transition hover:text-slate-700">
                                    Next Conflict →
                                </button>
                                <button
                                    type="submit"
                                    :disabled="!allResolved()"
                                    :class="allResolved() ? 'bg-emerald-700 text-white hover:bg-emerald-800' : 'cursor-not-allowed bg-slate-200 text-slate-500'"
                                    class="rounded-full px-4 py-2.5 text-sm font-medium transition"
                                >
                                    Apply Resolutions
                                </button>
                            </div>
                        </div>
                    </section>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
