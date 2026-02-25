@props([
    'supplierId' => null,
])

<div x-data="{
    name: '',
    checking: false,
    exists: false,
    timer: null,
    checkName() {
        clearTimeout(this.timer);

        this.timer = setTimeout(async () => {
            if (this.name.length < 3) {
                this.exists = false;
                return;
            }

            this.checking = true;

            const res = await fetch(`{{ route('layup.check-name') }}?name=${encodeURIComponent(this.name)}`);
            const data = await res.json();

            this.exists = data.exists;
            this.checking = false;
        }, 500);
    }
}">
    <!-- Modal -->
    <div x-show="showCreateLayup" x-transition x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div @click.away="showCreateLayup = false" class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg">
            <div class="flex justify-between py-2 border-b border-gray-400">
                <h4 class="text-lg font-semibold text-gray-800">Add Layup</h4>
                <x-lucide-circle-x @click="showCreateLayup = false" class="w-5 h-5 cursor-pointer" />
            </div>

            <form action="{{ route('layups.store') }}" method="POST" class="space-y-4">
                @csrf

                <input type="hidden" name="supplier_id" value="{{ $supplierId }}">
                <div>
                    <label class="block text-sm font-medium">Name</label>
                    <input type="text" name="name" x-model="name" @input="checkName"
                        class="w-full rounded-md border py-2.5 px-3 outline-none transition focus:ring-2"
                        :class="exists ? 'border-red-500 focus:ring-red-500' : 'border-gray-300 focus:ring-green-500'"
                        required>

                    <div class="h-4 mt-1 text-xs">
                        <template x-if="checking">
                            <p class="text-gray-400">Checking...</p>
                        </template>

                        <template x-if="exists">
                            <p class="font-medium text-red-600">
                                ⚠ Layup name already exists for this supplier
                            </p>
                        </template>

                        <template x-if="!exists && name.length >= 3 && !checking">
                            <p class="font-medium text-green-600">
                                ✓ Name available
                            </p>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium">Species</label>
                    <input type="text" name="species"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Grade</label>
                    <input type="text" name="grade"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Status</label>
                    <select name="status"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        required>
                        <option value="">Pilih Status</option>
                        <option value="active">Active</option>
                        <option value="draft">Draft</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>

                <div class="flex">
                    <button type="submit" class="w-full py-3 font-bold text-white bg-green-500 rounded hover:bg-green-700" :class="exists ? 'bg-gray-400 cursor-not-allowed' : 'bg-green-500 hover:bg-green-700'" :disabled="exists || checking">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
