<div x-show="showDeleteSupplierModal" x-transition x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">

    <div class="w-full max-w-md p-6 bg-white rounded-lg shadow">

        <h2 class="mb-2 text-lg font-semibold">Confirm Delete</h2>

        <p class="text-gray-600">
            Are you sure want to delete
            <span class="font-semibold text-red-600" x-text="name"></span> ?
        </p>

        <form :action="`/suppliers/${selectedSupplierId}`" method="POST" class="flex justify-end gap-2 mt-6">
            @csrf
            @method('DELETE')

            <button type="button" @click="showDeleteSupplierModal=false" class="px-4 py-2 border rounded hover:bg-gray-100">
                Cancel
            </button>

            <button type="submit" class="px-4 py-2 text-white bg-red-600 rounded hover:bg-red-700">
                Yes, Delete
            </button>
        </form>

    </div>
</div>

@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition
        class="fixed z-50 flex items-center gap-3 px-4 py-3 text-white bg-green-600 rounded-lg shadow-lg top-5 right-5">
        <x-lucide-check-circle class="w-5 h-5" />
        <span class="font-medium">{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
        class="fixed z-50 flex items-center gap-2 px-4 py-3 text-white bg-red-600 rounded shadow top-5 right-5">
        <x-lucide-x-circle class="w-5 h-5" />
        <span>{{ session('error') }}</span>
    </div>
@endif
