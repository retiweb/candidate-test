<div x-show="showEditLayer" x-cloak x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">

    <div @click.away="showEditLayer = false"
        class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg">

        <h2 class="mb-4 text-lg font-semibold">Update Layer</h2>

        <form :action="`/layers/${selectedLayer.id}`" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <input type="hidden" name="layup_id" :value="selectedLayer.layup_id">

            <!-- Layer Order -->
            <div>
                <label class="block text-sm font-medium">Layer Order</label>
                <input type="number" name="layer_order" min="1"
                    x-model="selectedLayer.layer_order"
                    class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    required>
            </div>

            <!-- Thickness -->
            <div>
                <label class="block text-sm font-medium">Thickness (mm)</label>
                <input type="number" step="0.01" name="thickness"
                    x-model="selectedLayer.thickness"
                    class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    required>
            </div>

            <!-- Width -->
            <div>
                <label class="block text-sm font-medium">Width (mm)</label>
                <input type="number" step="0.01" name="width"
                    x-model="selectedLayer.width"
                    class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    required>
            </div>

            <!-- Angle -->
            <div>
                <label class="block text-sm font-medium">Angle (°)</label>
                <input type="number" step="0.1" min="-90" max="90" name="angle"
                    x-model="selectedLayer.angle"
                    class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    required>
            </div>

            <!-- Grade -->
            <div>
                <label class="block text-sm font-medium">Grade</label>
                <input type="text" name="grade"
                    x-model="selectedLayer.grade"
                    class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                    required>
            </div>

            <!-- Action -->
            <div class="flex gap-2 pt-4">
                <button type="button"
                    @click="showEditLayer = false"
                    class="w-1/2 py-3 font-semibold text-gray-700 border rounded hover:bg-gray-100">
                    Cancel
                </button>

                <button type="submit"
                    class="w-1/2 py-3 font-bold text-white bg-green-500 rounded hover:bg-green-700">
                    Update
                </button>
            </div>

        </form>
    </div>
</div>
