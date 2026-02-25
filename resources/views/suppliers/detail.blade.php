<x-app-layout>
    <div class="py-12"
    x-data="{
        showImportModal: false,
        showEditSupplierModal: false,
        showCreateLayup: false,
        showDeleteLayupModal: false,
        selectedLayupId: null,
        showConflictConfirmModal: {{ session('conflict') ? 'true' : 'false' }}
    }">
        <div class="mx-auto space-y-5 max-w-8xl sm:px-6 lg:px-10">
            <div class="flex gap-3">
                <a href="{{ route('suppliers.index') }}" class="text-lg text-gray-600">Suppliers</a>
                <p class="text-lg text-gray-600">/</p>
                <p class="text-lg font-bold text-gray-900">{{ $supplier->name }}</p>
            </div>

            <div class="flex items-center justify-between p-5 bg-white rounded-md">
                <div class="flex flex-col">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $supplier->name }}</h1>
                    <h5 class="text-lg font-semibold text-gray-600">ID: {{ $supplier->id }}</h5>
                </div>
                <div @click="showEditSupplierModal = true"
                    class="flex items-center gap-2 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-200 hover:-translate-y-1 hover:shadow-lg">
                    <x-lucide-pencil class="w-5 h-5 text-gray-500" />
                    <p class="text-gray-500">Edit Supplier</p>
                </div>
            </div>
            <div class="grid grid-cols-4 bg-white rounded-md">
                <div class="flex flex-col gap-2 p-5 border-r border-gray-200">
                    <p class="text-sm font-semibold text-gray-500">PRIMARY CONTACT</p>
                    <div class="flex items-center gap-1">
                        <x-lucide-mail class="w-4 h-4 text-green-800" />
                        <p class="text-gray-800">{{ $supplier->email }}</p>
                    </div>
                </div>
                <div class="flex flex-col gap-2 p-5 border-r border-gray-200">
                    <p class="text-sm font-semibold text-gray-500">LOCATION</p>
                    <div class="flex items-center gap-1">
                        <x-lucide-map-pin class="w-4 h-4 text-green-800" />
                        <p class="text-gray-800">{{ $supplier->location }}</p>
                    </div>
                </div>
                <div class="flex flex-col gap-2 p-5 border-r border-gray-200">
                    <p class="text-sm font-semibold text-gray-500">MATERIAL CERTIFICATIONS</p>
                    <div class="flex items-center gap-1">
                        <x-lucide-badge-check class="w-4 h-4 text-green-800" />
                        <p class="text-gray-800">{{ $supplier->certificate }}</p>
                    </div>
                </div>
                <div class="flex flex-col gap-2 p-5 border-r border-gray-200">
                    <p class="text-sm font-semibold text-gray-500">LAST UPDATE</p>
                    <div class="flex items-center gap-1">
                        <x-lucide-calendar-check class="w-4 h-4 text-green-800" />
                        <p class="text-gray-800">{{ $supplier->updated_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col">
                <div class="flex items-center justify-between border-b border-gray-300">
                    <p class="text-lg font-bold text-gray-800">Associated Layups</p>
                    <div class="flex gap-4 pb-2">
                        <div @click="showImportModal = true"
                            class="flex items-center gap-2 p-3 bg-white rounded-md cursor-pointer hover:bg-gray-200">
                            <x-lucide-file-up class="w-4 h-4 text-gray-500" />
                            <p class="font-semibold text-gray-500">Import</p>
                        </div>
                        <a href="{{ url('/supplier/'.$supplier->id.'/export') }}" class="flex items-center gap-2 px-3 py-3 bg-white rounded-md cursor-pointer hover:bg-gray-200">
                            <x-lucide-file-down class="w-4 h-4 text-gray-500" />
                            <p class="font-semibold text-gray-500">Export</p>
                        </a>
                        <div class="flex items-center gap-2 px-3 py-3 bg-green-500 rounded-md cursor-pointer hover:bg-green-600"
                            @click="showCreateLayup = true">
                            <x-lucide-plus class="w-4 h-4 text-white" />
                            <p class="font-semibold text-white">Add Layup</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto border border-gray-200 rounded-lg">
                <table class="w-full border-collapse">
                    <thead class="text-gray-600 bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-sm font-semibold text-left">LAYUP ID</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">NAME</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">THICKNESS</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">PLY COUNT</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">SPECIES/GRADE</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">REVISION</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">STATUS</th>
                            <th class="px-4 py-3 text-sm font-semibold text-left">ACTION</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">

                        @foreach ($supplier->layups as $layup)
                            <tr class="transition hover:bg-gray-50">
                                <td class="px-4 py-3">L-{{ $layup->id }}-A</td>
                                <td class="px-4 py-3 cursor-pointer"
                                    onclick="window.location='/layups/{{ $layup->id }}'">{{ $layup->name }}</td>
                                <td class="px-4 py-3">{{ $layup->layers->sum('thickness') }}mm</td>
                                <td class="px-4 py-3">
                                    <span class="p-1 bg-gray-200 rounded-md">{{ sizeof($layup->layers) }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $layup->species }}/{{ $layup->grade }}</td>
                                <td class="px-4 py-3">{{ $layup->updated_at->format('M d, Y') }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="px-4 py-1 text-sm rounded-full
                                        {{ $layup->status == 'active' ? 'bg-green-200 text-green-800' : '' }}
                                        {{ $layup->status == 'draft' ? 'bg-yellow-200 text-yellow-800' : '' }}
                                        {{ $layup->status == 'archived' ? 'bg-gray-200 text-gray-800' : '' }}
                                    ">
                                        {{ ucfirst($layup->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex justify-end gap-2">
                                        <button
                                            @click="
                                                    showDeleteLayupModal = true;
                                                    name = '{{ $layup->name }}';
                                                    selectedLayupId = {{ $layup->id }};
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

        <x-modal.import-layup-component supplierId="{{ $supplier->id }}" conflict_count="{{ $conflict_count }}" />
        <x-modal.update-supplier-component :supplier="$supplier" />
        <x-modal.create-layup-component supplierId="{{ $supplier->id }}" />;
        <x-modal.delete-layup-component />
        <x-modal.alert-conflict-component supplier_id="{{ $supplier->id }}"/>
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
