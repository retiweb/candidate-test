@props([
    'layupId' => null
])

<div>
    <!-- Modal -->
    <div x-show="showCreateLayer" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">
        <div @click.away="showCreateLayer = false" class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg">
            <h2 class="mb-4 text-lg font-semibold">Create New Layer</h2>

            <form action="{{ route('layers.store') }}" method="POST" class="space-y-4">
                @csrf

                <input type="hidden" name="layup_id" value="{{ $layupId }}">
                <!-- Layer Order -->
                <div>
                    <label class="block text-sm font-medium">Layer Order</label>
                    <input type="number" name="layer_order" min="1"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" placeholder="1, 2, 3..."
                        required>
                </div>

                <!-- Thickness -->
                <div>
                    <label class="block text-sm font-medium">Thickness (mm)</label>
                    <input type="number" step="0.01" name="thickness"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" required>
                </div>

                <!-- Width -->
                <div>
                    <label class="block text-sm font-medium">Width (mm)</label>
                    <input type="number" step="0.01" name="width"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" required>
                </div>

                <!-- Angle -->
                <div>
                    <label class="block text-sm font-medium">Angle (°)</label>
                    <input type="number" step="0.1" min="-90" max="90" name="angle"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" placeholder="-90 s/d 90"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Grade</label>
                    <input type="text" name="grade"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" placeholder="Input grade"
                        required>
                </div>

                <!-- Action -->
                <div class="flex pt-4">
                    <button type="submit" class="w-full py-3 font-bold text-white bg-green-500 rounded hover:bg-green-700">
                        Save
                    </button>
                </div>

            </form>
        </div>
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
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 6000)"
        x-transition
        class="fixed z-50 flex items-start max-w-md gap-3 px-4 py-3 text-red-800 bg-red-100 border border-red-300 rounded-lg shadow-lg top-20 right-5"
    >
        <x-lucide-alert-circle class="w-6 h-6 mt-0.5 text-red-600" />

        <div class="text-sm">
            <p class="mb-1 font-semibold">Terjadi Kesalahan</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>

        <button
            @click="show = false"
            class="ml-2 text-red-600 hover:text-red-800"
        >
            ✕
        </button>
    </div>
@endif
