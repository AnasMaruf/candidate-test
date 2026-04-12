<x-app-layout>
    <x-slot name="header">
        <div class="space-y-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <nav class="text-sm text-slate-400">
                    <a href="{{ route('supplier.index') }}" class="transition hover:text-slate-600">Home</a>
                    <span class="mx-2">></span>
                    <a href="{{ route('supplier.show', $cltLayup->supplier_id) }}" class="transition hover:text-slate-600">Suppliers</a>
                    <span class="mx-2">></span>
                    <span class="text-slate-500">Layups</span>
                    <span class="mx-2">></span>
                    <span class="text-slate-500">{{ $cltLayup->layup_code }}</span>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="{{ route('clt-layup.create', ['supplier' => $cltLayup->supplier_id]) }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                        Duplicate
                    </a>
                    <a href="{{ route('clt-layup.edit', $cltLayup) }}" class="inline-flex items-center rounded-full bg-emerald-700 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                        Save Changes
                    </a>
                </div>
            </div>

            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                <div class="flex-1 overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white px-6 py-6 shadow-[0_18px_50px_rgba(54,44,25,0.08)] sm:px-8">
                    <div class="grid gap-5 lg:grid-cols-[1.7fr_repeat(4,minmax(0,1fr))] lg:items-center">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <h1 class="text-3xl font-semibold tracking-tight text-slate-900">Layup Specification: {{ $cltLayup->layup_code }}</h1>
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $cltLayup->status_badge_classes }}">
                                    {{ $cltLayup->status_label }}
                                </span>
                            </div>
                            <p class="mt-3 text-sm text-slate-500">{{ $cltLayup->name }}</p>
                        </div>

                        <div class="border-l border-[#efe7dc] pl-5">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">Created By</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">{{ $cltLayup->supplier->name }}</p>
                        </div>
                        <div class="border-l border-[#efe7dc] pl-5">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">Last Modified</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">{{ $cltLayup->updated_at?->format('M d, Y') ?? '-' }}</p>
                        </div>
                        <div class="border-l border-[#efe7dc] pl-5">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">Total Thickness</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">{{ number_format($cltLayup->totalThickness(), 0) }}mm</p>
                        </div>
                        <div class="border-l border-[#efe7dc] pl-5">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-400">Total Layers</p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">{{ $cltLayup->cltLayers->count() }} Layers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>

    @php
        $layers = $cltLayup->cltLayers;
        $minThickness = max((float) ($layers->min('thickness') ?? 1), 1);
        $maxThickness = max((float) ($layers->max('thickness') ?? 1), $minThickness);
        $minWidth = max((float) ($layers->min('width') ?? 1), 1);
        $maxWidth = max((float) ($layers->max('width') ?? 1), $minWidth);

        $scaleValue = function (float $value, float $min, float $max, float $outMin, float $outMax): float {
            if ($max === $min) {
                return ($outMin + $outMax) / 2;
            }

            return $outMin + (($value - $min) / ($max - $min)) * ($outMax - $outMin);
        };
    @endphp

    <div class="bg-[#f7f5f1] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
                <section class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                    <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-5">
                        <h2 class="text-xl font-semibold text-slate-900">Layer Composition</h2>
                        <a href="{{ route('clt-layer.create', ['layup' => $cltLayup->id]) }}" class="text-sm font-medium text-emerald-700 transition hover:text-emerald-800">
                            + Add Layer
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#efe7dc] text-left">
                            <thead class="bg-[#fcfaf7]">
                                <tr class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
                                    <th class="px-6 py-4">Order</th>
                                    <th class="px-6 py-4">Thickness</th>
                                    <th class="px-6 py-4">Width</th>
                                    <th class="px-6 py-4">Angle</th>
                                    <th class="px-6 py-4">Grade</th>
                                    <th class="px-6 py-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f1ebe2]">
                                @forelse ($cltLayup->cltLayers as $layer)
                                    <tr class="text-sm text-slate-600">
                                        <td class="px-6 py-4 font-medium text-slate-900">L{{ $layer->layer_order }}</td>
                                        <td class="px-6 py-4">{{ number_format($layer->thickness, 0) }}mm</td>
                                        <td class="px-6 py-4">{{ number_format($layer->width, 0) }}mm</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">{{ $layer->orientation_label }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $layer->grade_badge_classes }}">{{ $layer->grade?->value }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('clt-layer.show', $layer) }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">View</a>
                                                <a href="{{ route('clt-layer.edit', $layer) }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">Edit</a>
                                                <form method="POST" action="{{ route('clt-layer.destroy', $layer) }}" onsubmit="return confirm('Delete this layer?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="rounded-full border border-rose-200 px-3 py-1.5 text-xs font-medium text-rose-600 transition hover:bg-rose-50">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-16 text-center">
                                            <div class="mx-auto max-w-sm">
                                                <h3 class="text-lg font-semibold text-slate-900">No layers configured yet</h3>
                                                <p class="mt-2 text-sm text-slate-500">Add the first layer to build this layup composition.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="flex items-center justify-between border-t border-[#efe7dc] px-6 py-4 text-sm text-slate-500">
                        <p>Showing {{ $cltLayup->cltLayers->count() }} layers</p>
                        <p>Calculated Sum: {{ number_format($cltLayup->totalThickness(), 2) }} mm</p>
                    </div>

                    <div class="border-t border-[#efe7dc] bg-[#fcfaf7] px-6 py-5">
                        <h3 class="text-sm font-semibold text-slate-900">Engineering Note</h3>
                        <p class="mt-2 text-sm text-slate-500">
                            Ensure bonding pressure is adjusted for varying layer grades and verify alignment for transverse layers.
                        </p>
                    </div>
                </section>

                <section class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                    <div class="flex items-center justify-between border-b border-[#efe7dc] px-6 py-5">
                        <h2 class="text-xl font-semibold text-slate-900">Structure Visualizer</h2>
                        <div class="flex items-center gap-4 text-xs text-slate-400">
                            <span class="font-semibold text-amber-700">Longitudinal (0°)</span>
                            <span>Transverse (90°)</span>
                        </div>
                    </div>

                    <div class="px-6 py-8">
                        <div class="grid grid-cols-[auto_1fr_auto] items-stretch gap-4">
                            <div class="flex flex-col justify-between text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">
                                <span>Top<br>(Outside)</span>
                                <span>Bottom<br>(Inside)</span>
                            </div>

                            <div class="rounded-[24px] bg-[#fbf8f3] px-8 py-6">
                                <div class="space-y-2">
                                    @forelse ($cltLayup->cltLayers as $layer)
                                        @php
                                            $visualHeight = $scaleValue((float) $layer->thickness, $minThickness, $maxThickness, 44, 84);
                                            $visualWidth = $scaleValue((float) $layer->width, $minWidth, $maxWidth, 72, 100);
                                        @endphp
                                        <div
                                            class="mx-auto flex items-center justify-between rounded-sm border border-[#d1a873] px-5 text-sm font-semibold text-[#6d4c2f] shadow-sm transition-all"
                                            style="
                                                height: {{ number_format($visualHeight, 2, '.', '') }}px;
                                                width: {{ number_format($visualWidth, 2, '.', '') }}%;
                                                background-color: {{ $layer->angle?->value === \App\Enums\LayerAngle::Transverse->value ? '#d8ab72' : '#ead1aa' }};
                                            "
                                        >
                                            <span>L{{ $layer->layer_order }} ({{ number_format($layer->thickness, 0) }}mm)</span>
                                            <span>{{ number_format($layer->width, 0) }}mm | {{ $layer->orientation_label }}</span>
                                        </div>
                                    @empty
                                        <div class="rounded-xl border border-dashed border-[#d7c5ad] px-6 py-10 text-center text-sm text-slate-400">
                                            Layer stack will appear here after you add composition rows.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="flex items-end text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-300">
                                <span>Cross-Laminated Structural Assembly</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
