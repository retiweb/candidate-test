<x-app-layout>
    <div class="max-w-[95%] mx-auto py-6 space-y-6" x-data="{
        index: 0,
        layups: @js($layups),
        async resolve(layupId, action) {
            if (!confirm('Are you sure?')) return;

            const res = await fetch(`/conflict/${layupId}/resolve`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                },
                body: JSON.stringify({
                    action: action
                })
            });

            const data = await res.json();

            if (data.success) {
                this.layups.splice(this.index, 1);

                if (this.index >= this.layups.length) {
                    this.index = Math.max(this.layups.length - 1, 0);
                }
            }
        }
    }">

        <!-- HEADER -->
        <div class="flex items-center justify-between px-6 py-4 bg-white border shadow-sm rounded-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold text-gray-800">
                        Conflict Resolution — Import Review
                    </h2>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-orange-100 text-orange-700">
                        Needs Review
                    </span>
                </div>
                <p class="text-sm text-gray-500">
                    Review discrepancies between imported data and existing database records.
                </p>
            </div>

            <a href="{{ route('suppliers.index') }}" class="px-4 py-2 text-sm border rounded-lg hover:bg-gray-100">
                Back to Supplier
            </a>
        </div>

        <!-- MAIN CONTENT -->
        <div class="grid grid-cols-12 gap-6">

            <!-- SIDEBAR -->
            <aside class="col-span-3 p-4 space-y-4 bg-white border shadow-sm rounded-xl">

                <div>
                    <h4 class="mb-2 text-xs font-bold text-gray-400 uppercase"
                        x-text="`Conflict Layups ${layups.length}`"></h4>

                    <div class="space-y-2">

                        <template x-for="(layup, i) in layups" :key="layup.id">
                            <button @click="index = i" class="w-full p-3 text-left"
                                :class="index === i ? 'border-green-400 bg-green-50' : ''">
                                <p class="font-semibold" x-text="layup.name"></p>
                                <p class="text-xs text-gray-500">
                                    <span x-text="layup.conflicts.length"></span> conflict layers
                                </p>
                            </button>
                        </template>
                    </div>
                </div>
            </aside>

            <!-- COMPARISON -->
            <main class="col-span-9 p-6 space-y-6 bg-white border shadow-sm rounded-xl">

                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">
                        <p x-text="`${layups[index].name} Comparasion`"></p>
                        <span x-text="`${layups[index].layers.length} Layers`"
                            class="ml-2 px-2 py-0.5 text-xs bg-gray-100 rounded-full">
                        </span>
                    </h3>

                    <span class="text-xs text-gray-400">
                        Differences highlighted in <span class="text-red-500">red</span>
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-6">

                    <!-- EXISTING -->
                    <div class="p-4 space-y-3 border rounded-xl">
                        <div>
                            <h4 class="font-semibold">Existing Version</h4>
                            <p class="text-xs text-gray-500">Current Database</p>
                        </div>

                        <table class="w-full text-sm">
                            <thead class="text-gray-400">
                                <tr>
                                    <th>Order</th>
                                    <th>Thickness</th>
                                    <th>Width</th>
                                    <th>Angle</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <template x-for="layer in layups[index].layers" :key="layer.id">
                                    <tr :class="layer.is_conflict ? 'bg-orange-700 rounded-md' : ''">
                                        <td x-text="layer.layer_order"></td>
                                        <td x-text="Number(layer.thickness).toString()"></td>
                                        <td x-text="Number(layer.width).toString()"></td>
                                        <td x-text="`${layer.angle}°`"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <template x-if="layups.length > 0">
                            <button @click="resolve(layups[index].id, 'keep')"
                                class="w-full py-2 mt-3 border rounded-lg hover:bg-gray-100">
                                Keep Existing
                            </button>
                        </template>
                    </div>

                    <!-- IMPORT -->
                    <div class="p-4 space-y-3 border border-green-400 rounded-xl bg-green-50">
                        <div>
                            <h4 class="font-semibold">Importing Version</h4>
                            <p class="text-xs text-gray-500">Incoming File</p>
                        </div>

                        <table class="w-full text-sm">
                            <thead class="text-gray-400">
                                <tr>
                                    <th>Order</th>
                                    <th>Thickness</th>
                                    <th>Width</th>
                                    <th>Angle</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <template x-for="layer in layups[index].layer_conflicts" :key="layer.id">
                                    <tr :class="layer.is_conflict ? 'bg-orange-700 rounded-md' : ''">
                                        <td x-text="layer.layer_order"></td>
                                        <td x-text="Number(layer.thickness).toString()"></td>
                                        <td x-text="Number(layer.width).toString()"></td>
                                        <td x-text="`${layer.angle}°`"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>

                        <template x-if="layups.length > 0">
                            <button @click="resolve(layups[index].id, 'accept')"
                                class="w-full py-2 mt-3 text-white bg-green-600 rounded-lg hover:bg-green-700">
                                ✓ Accept New
                            </button>
                        </template>
                    </div>

                </div>

                <!-- FOOTER NAV -->
                <div class="flex items-center justify-between pt-4 border-t">
                    <button class="text-sm text-gray-500 hover:text-gray-700" @click="if(0 < index) index-- ">
                        ← Previous Conflict
                    </button>

                    <span class="text-sm text-gray-400">
                        <span x-text="index + 1"></span> of <span x-text="layups.length"></span> discrepancies
                    </span>

                    <button @click="if(index < layups.length - 1) index++"
                        class="text-sm text-gray-500 hover:text-gray-700">
                        Next Conflict →
                    </button>
                </div>

            </main>

        </div>
    </div>

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition
            class="fixed z-50 flex items-center gap-3 px-4 py-3 text-white bg-green-600 rounded-lg shadow-lg top-5 right-5">
            <x-lucide-check-circle class="w-5 h-5" />
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition
            class="fixed z-50 flex items-start max-w-md gap-3 px-4 py-3 text-red-800 bg-red-100 border border-red-300 rounded-lg shadow-lg top-20 right-5">
            <x-lucide-alert-circle class="w-6 h-6 mt-0.5 text-red-600" />

            <div class="text-sm">
                <p class="mb-1 font-semibold">Terjadi Kesalahan</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

            <button @click="show = false" class="ml-2 text-red-600 hover:text-red-800">
                ✕
            </button>
        </div>
    @endif
</x-app-layout>
