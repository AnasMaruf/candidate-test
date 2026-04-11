<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-700">CLT Layer Detail</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">Layer L{{ $cltLayer->layer_order }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $cltLayer->cltLayup->name }} | {{ $cltLayer->cltLayup->supplier->name }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('clt-layer.edit', $cltLayer) }}" class="inline-flex items-center rounded-full bg-emerald-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-emerald-800">Edit layer</a>
                <a href="{{ route('clt-layup.show', $cltLayer->clt_layup_id) }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">Back to layup</a>
            </div>
        </div>
    </x-slot>

    <div class="bg-[#f7f5f1] py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-[24px] border border-[#e8e1d7] bg-white p-6 shadow-[0_18px_50px_rgba(54,44,25,0.08)]"><p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Order</p><p class="mt-3 text-lg font-semibold text-slate-900">L{{ $cltLayer->layer_order }}</p></div>
                <div class="rounded-[24px] border border-[#e8e1d7] bg-white p-6 shadow-[0_18px_50px_rgba(54,44,25,0.08)]"><p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Thickness</p><p class="mt-3 text-lg font-semibold text-slate-900">{{ number_format($cltLayer->thickness, 0) }}mm</p></div>
                <div class="rounded-[24px] border border-[#e8e1d7] bg-white p-6 shadow-[0_18px_50px_rgba(54,44,25,0.08)]"><p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Width</p><p class="mt-3 text-lg font-semibold text-slate-900">{{ number_format($cltLayer->width, 0) }}mm</p></div>
                <div class="rounded-[24px] border border-[#e8e1d7] bg-white p-6 shadow-[0_18px_50px_rgba(54,44,25,0.08)]"><p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-400">Orientation</p><p class="mt-3 text-lg font-semibold text-slate-900">{{ $cltLayer->orientation_label }}</p></div>
            </div>
        </div>
    </div>
</x-app-layout>
