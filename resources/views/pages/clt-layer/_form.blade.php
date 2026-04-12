@props([
    'action',
    'method' => 'POST',
    'layer' => null,
    'layups',
    'selectedLayup' => null,
    'submitLabel' => 'Save layer',
    'title' => 'Layer Form',
    'description' => 'Create or update a CLT layer in the selected layup.',
])

<x-app-layout>
    <x-slot name="header">
        @php
            $backTarget = old('clt_layup_id', $layer?->clt_layup_id ?? $selectedLayup?->id);
            $selectedAngle = (string) old('angle', $layer?->angle?->value ?? \App\Enums\LayerAngle::Longitudinal->value);
            $selectedGrade = old('grade', $layer?->grade?->value ?? \App\Enums\LayerGrade::C24->value);
        @endphp
        <div class="flex items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.3em] text-emerald-700">CLT Layers</p>
                <h1 class="mt-1 text-2xl font-semibold text-slate-900">{{ $title }}</h1>
                <p class="mt-1 text-sm text-slate-500">{{ $description }}</p>
            </div>
            <a href="{{ $backTarget ? route('clt-layup.show', $backTarget) : route('clt-layer.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
                Back to layup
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
                            <label for="clt_layup_id" class="mb-2 block text-sm font-medium text-slate-700">Layup</label>
                            <select id="clt_layup_id" name="clt_layup_id" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @foreach ($layups as $layup)
                                    <option value="{{ $layup->id }}" @selected((string) old('clt_layup_id', $layer?->clt_layup_id ?? $selectedLayup?->id) === (string) $layup->id)>
                                        {{ $layup->name }} | {{ $layup->supplier?->name ?? 'Unknown supplier' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('clt_layup_id')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="layer_order" class="mb-2 block text-sm font-medium text-slate-700">Layer order</label>
                            <input id="layer_order" name="layer_order" type="number" min="1" value="{{ old('layer_order', $layer?->layer_order ?? 1) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('layer_order')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="thickness" class="mb-2 block text-sm font-medium text-slate-700">Thickness (mm)</label>
                            <input id="thickness" name="thickness" type="number" step="0.01" min="0.01" value="{{ old('thickness', $layer?->thickness) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('thickness')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="width" class="mb-2 block text-sm font-medium text-slate-700">Width (mm)</label>
                            <input id="width" name="width" type="number" step="0.01" min="1" value="{{ old('width', $layer?->width) }}" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100" />
                            @error('width')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="angle" class="mb-2 block text-sm font-medium text-slate-700">Angle</label>
                            <select id="angle" name="angle" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @foreach (\App\Enums\LayerAngle::options() as $value => $label)
                                    <option value="{{ $value }}" @selected($selectedAngle === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('angle')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="grade" class="mb-2 block text-sm font-medium text-slate-700">Grade</label>
                            <select id="grade" name="grade" class="block w-full rounded-2xl border border-[#ddd4c8] bg-[#fcfbf9] px-4 py-3 text-sm text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                @foreach (\App\Enums\LayerGrade::values() as $grade)
                                    <option value="{{ $grade }}" @selected($selectedGrade === $grade)>{{ $grade }}</option>
                                @endforeach
                            </select>
                            @error('grade')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3 border-t border-[#efe7dc] pt-6">
                        <a href="{{ $backTarget ? route('clt-layup.show', $backTarget) : route('clt-layer.index') }}" class="inline-flex items-center rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:bg-slate-50">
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
