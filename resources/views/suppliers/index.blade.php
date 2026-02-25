<x-app-layout>
    <div
        x-data="{
            open: false,
            showDeleteSupplierModal: false,
            selectedSupplierId: null,
            suppliers: @js($suppliers),
            original: @js($suppliers),
            name: '',
            timer: null,
            loading: false,

            searchName() {
                clearTimeout(this.timer);

                this.timer = setTimeout(async () => {
                    if (this.name.length > 2) {
                        this.loading = true;

                        const res = await fetch(
                            `{{ route('supplier.search') }}?name=${encodeURIComponent(this.name)}`
                        );

                        const data = await res.json();

                        this.suppliers = data;
                        this.loading = false;

                    } else {
                        this.suppliers = this.original;
                    }
                }, 400);
            }
        }"
        class="py-12"
    >

        <div class="mx-auto space-y-10 max-w-8xl sm:px-6 lg:px-10">

            <!-- Header -->
            <div class="flex items-center justify-between">
                <div class="space-y-1">
                    <h4 class="text-4xl font-semibold">Suppliers</h4>
                    <p class="font-semibold text-gray-600">
                        Manage timber suppliers and material sourcing
                    </p>
                </div>

                <button @click="open = true"
                    class="flex items-center gap-3 px-5 py-3 font-bold text-white bg-green-600 rounded-md">
                    <x-lucide-plus class="w-5 h-5" />
                    Add Supplier
                </button>
            </div>

            <!-- Toolbar -->
            <div class="flex items-center justify-between">
                <div class="relative w-72">
                    <x-lucide-search
                        class="absolute w-5 h-5 text-gray-400 -translate-y-1/2 left-3 top-1/2" />

                    <input
                        x-model="name"
                        @input="searchName"
                        class="w-full h-10 py-1 pl-10 pr-10 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:outline-none"
                        placeholder="Search supplier by name"
                    />

                    <div x-show="loading" class="absolute right-3 top-2.5">
                        <svg class="w-5 h-5 text-green-500 animate-spin"
                             fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                    stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                  d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </div>
                </div>

                {{-- <div class="flex gap-4">
                    <div class="flex items-center gap-2 px-3 py-3 bg-white rounded-md cursor-pointer hover:bg-gray-100">
                        <x-lucide-download class="w-4 h-4 text-gray-500" />
                        <p class="font-semibold text-gray-500">Export</p>
                    </div>
                </div> --}}
            </div>

            <!-- Table -->
            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                <table class="w-full border-collapse">
                    <thead class="text-gray-600 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-sm font-semibold text-left">NAME</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">TOTAL LAYUPS</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">CREATED AT</th>
                            <th class="px-4 py-3 text-sm font-semibold text-right">ACTIONS</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white divide-y divide-gray-100">
                        <template x-for="supplier in suppliers" :key="supplier.id">
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-4 py-3 cursor-pointer"
                                    @click="window.location = `/suppliers/${supplier.id}`">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex items-center justify-center w-10 h-10 text-green-600 bg-green-100 rounded-full">
                                            <x-lucide-user class="w-5 h-5" />
                                        </div>

                                        <div class="flex flex-col leading-tight">
                                            <p class="font-semibold text-gray-900"
                                               x-text="supplier.name"></p>
                                            <span class="text-xs text-gray-500">
                                                ID: <span x-text="supplier.id"></span>
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-600"
                                    x-text="supplier.layups_count"></td>

                                <td class="px-4 py-3 text-gray-600"
                                    x-text="new Date(supplier.created_at).toLocaleDateString('en-US',{month:'short',day:'2-digit',year:'numeric'})">
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            @click.stop="
                                                showDeleteSupplierModal = true;
                                                selectedSupplierId = supplier.id;
                                                name = supplier.name;
                                            "
                                            class="p-2 text-red-600 transition rounded-md hover:bg-red-50">
                                            <x-lucide-trash class="w-5 h-5" />
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>

                        <tr x-show="suppliers.length === 0">
                            <td colspan="4" class="py-10 text-center text-gray-500">
                                No suppliers found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>

        <x-modal.create-supplier-component />
        <x-modal.delete-supplier-component />
    </div>
</x-app-layout>
