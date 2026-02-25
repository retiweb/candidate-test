<x-app-layout>
    <div x-data="{
        showCreateLayer: false,
        showDeleteLayerModal: false,
        selectedLayerId: null,
        showUpdateLayup: false,
        showEditLayer: false,
        selectedLayer: null
    }" class="py-12">
        <div class="mx-auto space-y-5 max-2-8xl sm:px-6 lg:px-10">
            <div class="flex items-center justify-between">
                <div class="flex gap-3">
                    <p class="text-lg text-gray-600">Suppliers</p>
                    <p class="text-lg text-gray-600">/</p>
                    <a href="{{ route('suppliers.show', $layup->supplier->id) }}" class="text-lg font-bold text-gray-900 cursor-pointer">{{ $layup->supplier->name ?? '-' }}</a>
                    <p class="text-lg text-gray-600">/</p>
                    <p class="text-lg text-gray-600">Layup</p>
                    <p class="text-lg text-gray-600">/</p>
                    <p class="text-lg text-gray-600">L-{{ $layup->id ?? 0 }}-A</p>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('layup.create-duplicate', $layup->id) }}" class="flex items-center gap-2 px-3 py-3 bg-white rounded-md">
                        <x-lucide-copy class="w-4 h-4 text-gray-500" />
                        <p class="font-semibold text-gray-500">Duplicate</p>
                    </a>
                    <div @click="showUpdateLayup = true"
                        class="flex items-center gap-2 px-3 py-3 bg-green-500 rounded-md cursor-pointer hover:bg-green-700">
                        <x-lucide-save class="w-4 h-4 text-white" />
                        <p class="font-semibold text-white">Edit Layup</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-6 gap-6 p-5 bg-white border border-gray-200 rounded-xl">

                <!-- LEFT MAIN INFO -->
                <div class="col-span-2 space-y-1">
                    <div class="flex items-center gap-3">
                        <h1 class="text-xl font-bold text-gray-900">
                            Layup Specification: L-{{ $layup->id }}-X
                        </h1>
                        <span
                            class="px-3 py-0.5 text-xs font-semibold rounded-full
                            {{ $layup->status == 'active' ? 'bg-green-200 text-green-800' : '' }}
                            {{ $layup->status == 'draft' ? 'bg-yellow-200 text-yellow-800' : '' }}
                            {{ $layup->status == 'archived' ? 'bg-gray-200 text-gray-800' : '' }}
                        ">
                            {{ $layup->status }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500">
                        Standard 5-layer panel for residential structural walls.
                    </p>
                </div>

                <!-- CREATED BY -->
                <div class="pl-6 border-l">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Created By</p>
                    <p class="text-sm font-bold text-gray-800">{{ $layup->supplier->name ?? '-' }}</p>
                </div>

                <!-- LAST MODIFIED -->
                <div class="pl-6 border-l">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Last Modified</p>
                    <p class="text-sm font-bold text-gray-800">{{ $layup->updated_at->format('M d, Y') ?? '-' }}</p>
                </div>

                <!-- TOTAL THICKNESS -->
                <div class="pl-6 border-l">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Total Thickness</p>
                    <p class="text-lg font-bold text-green-600"> {{ $layup->layers->sum('thickness') }}mm</p>
                </div>

                <!-- TOTAL LAYERS -->
                <div class="pl-6 border-l">
                    <p class="text-xs font-semibold text-gray-400 uppercase">Total Layers</p>
                    <p class="text-lg font-bold text-green-600">{{ sizeof($layup->layers) }}</p>
                </div>

            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-4">
                    <div class="flex flex-col gap-3">
                        <div class="flex justify-between">
                            <h4 class="text-2xl font-bold text-gray-900">Layer Composition</h4>
                            <button @click="showCreateLayer = true"
                                class="flex items-center gap-2 p-2 text-lg text-green-600 rounded-md hover:bg-green-100">
                                <x-lucide-plus class="w-4 h-4 text-green-600 " />Add Layer
                            </button>
                        </div>
                        <div class="overflow-x-auto border border-gray-200 rounded-lg">
                            <table class="w-full border-collapse">
                                <thead class="text-gray-600 bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-sm font-semibold text-left">LAYUP ID</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-left">THICKNESS</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-left">WIDTH</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-left">ANGLE</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-left">GRADE</th>
                                        <th class="px-4 py-3 text-sm font-semibold text-left">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-100">
                                    @foreach ($layup->layers as $layer)
                                        <tr class="transition hover:bg-gray-50">
                                            <td class="px-4 py-3">
                                                <span>
                                                    <x-lucide-grip-vertical
                                                        class="px-1 text-gray-400 bg-gray-200 rounded-md w-7 h-7" />
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">{{ (int) $layer->thickness }}mm</td>
                                            <td class="px-4 py-3">{{ (int) $layer->width }}mm</td>
                                            <td class=px-4 py-3">
                                                <span class="flex items-center w-12 gap-2 p-1 bg-gray-200 rounded-lg">
                                                    <x-lucide-arrow-up class="w-4 h-4" />
                                                    <p class="text-xs text0gray-900">{{ (int) $layer->angle }}°</p>
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">{{ $layer->grade }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex justify-end gap-2">
                                                    <button
                                                        @click="
                                                            showEditLayer = true;
                                                            selectedLayer = @js($layer);
                                                        "
                                                        class="p-2 text-yellow-600 transition rounded-md hover:bg-red-50">
                                                        <x-lucide-edit class="w-5 h-5" />
                                                    </button>
                                                    <button
                                                        @click="
                                                            showDeleteLayerModal = true;
                                                            selectedLayerId = {{ $layer->id }};
                                                            name = '{{ $layer->id }}';
                                                        "
                                                        class="p-2 text-red-600 transition rounded-md hover:bg-red-50">
                                                        <x-lucide-trash class="w-5 h-5" />
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="flex w-full gap-2 p-4 bg-gray-200 border-gray-300 rounded-md border-3">
                        <x-lucide-info class="w-5 h-5 text-orange-700" />
                        <div class="flex flex-col">
                            <p class="font-bold text-gray-900">Enginnering Note</p>
                            <p class="text-gray-400">Ensure bonding pressure is adjusted for varying layer grades
                                (C24/C16 mix). Verify
                                alignment of 90°
                                transverse layers.</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-white shadow rounded-xl">

                    <!-- Header -->
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold">Structure Visualizer</h2>

                        <div class="flex gap-4 text-sm">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded bg-[#f0d9b5]"></span>
                                Longitudinal (0°)
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded bg-[#d6a36a]"></span>
                                Transverse (90°)
                            </div>
                        </div>
                    </div>

                    <div class="relative flex justify-center">

                        <!-- Axis -->
                        <div class="absolute top-0 bottom-0 left-0 flex flex-col justify-between text-xs text-gray-400">
                            <span>TOP<br>(OUTSIDE)</span>
                            <span>BOTTOM<br>(INSIDE)</span>
                        </div>

                        <!-- Layers Stack -->
                        <div class="bg-gray-50 p-6 rounded-xl w-[280px] space-y-2">

                            @foreach ($layup->layers as $layer)
                                <div class="flex items-center justify-between px-4 py-3 font-medium text-center rounded-lg"
                                    :class="{
                                        'bg-[#d6a36a]': {{ $layer->angle }} <= 90,
                                        'bg-[#f0d9b5]': {{ $layer->angle }} > 90
                                    }">
                                    <span>
                                        {{ $layer->name ?? 'Layer ' . $layer->layer_order }}
                                        ({{ (int) $layer->thickness }} mm)
                                    </span>

                                    <span class="flex items-center">
                                        {{-- Vertical (0°) --}}
                                        @if ($layer->angle == 0)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 15l7-7 7 7" />
                                            </svg>
                                        @endif

                                        {{-- Horizontal (90°) --}}
                                        @if ($layer->angle == 90)
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 rotate-90"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 15l7-7 7 7" />
                                            </svg>
                                        @endif
                                    </span>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <!-- Footer -->
                    <p class="mt-4 text-xs text-center text-gray-400">
                        Cross-Laminated Structural Assembly
                    </p>

                </div>
            </div>

        </div>

        <x-modal.create-layer-component layupId="{{ $layup->id }}" />
        <x-modal.update-layup-component :layup="$layup" />
        <x-modal.update-layer-component />
        <x-modal.delete-layer-component />
    </div>

    <script>
    </script>
</x-app-layout>
