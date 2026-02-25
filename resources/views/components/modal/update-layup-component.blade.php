@props([
    'layup' => null
])

<div class="inline-block">
    <!-- Modal -->
    <div x-show="showUpdateLayup" x-transition  x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
        <div @click.away="showUpdateLayup = false" class="w-full max-w-md p-6 bg-white rounded-lg shadow-lg">
            <h2 class="mb-4 text-xl font-semibold">Edit Supplier Layup</h2>

            <form action="{{ route('layups.update', $layup->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium">Name</label>
                    <input type="text" name="name" value="{{ old('name', $layup->name) }}"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-yellow-300" required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Species</label>
                    <input type="text" name="species" value="{{ old('species', $layup->species) }}"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-yellow-300" required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Grade</label>
                    <input type="text" name="grade" value="{{ old('grade', $layup->grade) }}"
                        class="w-full px-3 py-2 border rounded focus:ring focus:ring-yellow-300" required>
                </div>

                <div>
                    <label class="block text-sm font-medium">Status</label>
                    <select name="status" class="w-full px-3 py-2 border rounded focus:ring focus:ring-green-300"
                        required>
                        <option value="active"
                            {{ old('status', $layup->status) == 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="draft"
                            {{ old('status', $layup->status) == 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="archived"
                            {{ old('status', $layup->status) == 'archived' ? 'selected' : '' }}>
                            Archived
                        </option>
                    </select>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <button type="button" @click="open = false"
                        class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">
                        Batal
                    </button>

                    <button type="submit" class="px-4 py-2 text-white bg-yellow-500 rounded hover:bg-yellow-600">
                        Update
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
    <div class="p-4 text-red-700 border border-red-200 rounded-lg bg-red-50">
        <ul class="text-sm list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
