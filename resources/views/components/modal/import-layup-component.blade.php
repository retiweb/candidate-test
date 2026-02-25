@props([
    'supplierId' => null,
    'conflict_count' => null,
])

<div x-show="showImportModal" x-transition x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm" x-data="{ showConflictModal: false, fileName: null }">
    <div @click.outside="showImportModal = false" class="w-full max-w-lg overflow-hidden bg-white shadow-xl rounded-xl">

        <!-- HEADER -->
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <h2 class="text-lg font-semibold text-gray-900">
                Import Layup Data
            </h2>
            <button @click="showImportModal = false" class="p-2 rounded-md hover:bg-gray-100">
                ✕
            </button>
        </div>

        <form action="{{ route('supplier.import-layups', $supplierId) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <!-- BODY -->
            <div class="p-6 space-y-6">
                <!-- UPLOAD BOX -->
                <label
                    class="flex flex-col items-center justify-center p-8 text-center transition border-2 border-gray-300 border-dashed rounded-lg cursor-pointer hover:border-green-400">
                    <input type="file" name="file" class="hidden"
                        @change="fileName = $event.target.files[0]?.name" />

                    <template x-if="!fileName">
                        <div class="flex flex-col items-center">
                            <div
                                class="flex items-center justify-center w-12 h-12 mb-3 border border-gray-300 rounded-full">
                                <x-lucide-upload-cloud class="w-6 h-6 text-gray-500" />
                            </div>

                            <p class="font-medium text-gray-700">
                                Click to upload <span class="text-gray-400">or drag and drop</span>
                            </p>
                            <p class="mt-1 text-xs text-gray-400">
                                XLSX up to 10MB
                            </p>
                        </div>
                    </template>

                    <template x-if="fileName">
                        <div class="flex flex-col items-center gap-2">
                            <x-lucide-file-text class="w-10 h-10 text-green-500" />

                            <p class="text-sm font-semibold text-gray-700" x-text="fileName"></p>

                            <p class="text-xs text-gray-400">File ready to upload</p>

                            <button type="button"
                                @click="fileName = null; $el.closest('label').querySelector('input').value = ''"
                                class="text-xs text-red-500 hover:underline">
                                Change file
                            </button>
                        </div>
                    </template>
                </label>


                <!-- STRATEGY -->
                <div class="space-y-1">
                    <label class="text-sm font-medium text-gray-700">
                        Conflict Resolution Strategy
                    </label>
                    <select name="option"
                        class="w-full rounded-md border border-gray-300 px-3 py-2.5 focus:ring-2 focus:ring-green-500 focus:outline-none">
                        <option value="skip-conflict">Skip conflicts (Default)</option>
                        <option value="overwrite-data">Overwrite existing</option>
                        <option value="manual-review">Manual review</option>
                    </select>
                </div>

                <!-- DRY RUN -->
                <label class="flex items-start gap-3 p-4 transition border rounded-lg cursor-pointer hover:bg-gray-50">
                    <input name="simulate_import" type="checkbox"
                        class="mt-1 text-green-600 border-gray-300 rounded focus:ring-green-500" />

                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-700">
                            Run as Dry Run
                        </p>
                        <p class="text-xs text-gray-500">
                            Simulate the import process without saving changes to the database.
                        </p>
                    </div>

                    <x-lucide-flask-conical class="w-5 h-5 text-gray-400" />
                </label>

                @if ($conflict_count > 0)
                    <!-- WARNING -->
                    <div @click="showConflictModal = true"
                        class="flex gap-3 p-4 border border-red-200 rounded-lg bg-red-50 hover:bg-gray-200">
                        <x-lucide-alert-triangle class="w-5 h-5 text-red-500" />

                        <div class="text-sm">
                            <p class="font-semibold text-red-600">
                                Potential Conflicts Detected
                            </p>
                            <p class="text-red-500">
                                {{ $conflict_count}} Layups differ significantly from current suppliers in the
                                database.
                                <a href="{{ url('/supplier/'.$supplierId.'/layer-conflicts/view') }}" class="ml-1 font-medium underline">
                                    View details
                                </a>
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- FOOTER -->
            <div class="flex justify-end gap-3 px-6 py-4 border-t bg-gray-50">
                <button @click="showImportModal = false"
                    class="px-4 py-2 text-gray-600 transition border border-gray-300 rounded-md hover:bg-gray-100">
                    Cancel
                </button>

                <button
                    class="flex items-center gap-2 px-4 py-2 text-white transition bg-green-600 rounded-md hover:bg-green-700"
                    type="submit">
                    <x-lucide-upload class="w-4 h-4" />
                    Confirm Import
                </button>
            </div>
        </form>
    </div>
</div>
