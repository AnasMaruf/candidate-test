<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-700">CLT Layers</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">{{ __('Layer Registry') }}</h1>
            <p class="mt-1 text-sm text-slate-500">Browse and maintain CLT composition layers.</p>
        </div>
    </x-slot>

    <div class="bg-[#f7f5f1] py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-5 flex items-center justify-between gap-4">
                <p class="text-sm text-slate-500">
                    @if ($layupId)
                        Filtered by layup #{{ $layupId }}
                    @else
                        Showing all layers
                    @endif
                </p>
                <a href="{{ route('clt-layer.create', $layupId ? ['layup' => $layupId] : []) }}" class="inline-flex items-center rounded-full bg-emerald-700 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-800">
                    + Add Layer
                </a>
            </div>

            <div class="overflow-hidden rounded-[28px] border border-[#e8e1d7] bg-white shadow-[0_18px_50px_rgba(54,44,25,0.08)]">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#efe7dc]">
                        <thead class="bg-[#fcfaf7]">
                            <tr class="text-left text-xs font-semibold uppercase tracking-[0.16em] text-slate-400">
                                <th class="px-6 py-4">Order</th>
                                <th class="px-6 py-4">Layup</th>
                                <th class="px-6 py-4">Thickness</th>
                                <th class="px-6 py-4">Angle</th>
                                <th class="px-6 py-4">Grade</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1ebe2]">
                            @forelse ($layers as $layer)
                                <tr class="text-sm text-slate-600">
                                    <td class="px-6 py-4 font-medium text-slate-900">L{{ $layer->layer_order }}</td>
                                    <td class="px-6 py-4">{{ $layer->cltLayup->name }}</td>
                                    <td class="px-6 py-4">{{ number_format($layer->thickness, 0) }}mm</td>
                                    <td class="px-6 py-4">{{ $layer->orientation_label }}</td>
                                    <td class="px-6 py-4"><span class="inline-flex rounded-full px-3 py-1 text-xs font-medium {{ $layer->grade_badge_classes }}">{{ $layer->grade?->value }}</span></td>
                                    <td class="px-6 py-4">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('clt-layer.show', $layer) }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600">View</a>
                                            <a href="{{ route('clt-layer.edit', $layer) }}" class="rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600">Edit</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">No layers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-[#efe7dc] px-6 py-4">
                    {{ $layers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
