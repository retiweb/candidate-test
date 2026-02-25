@props([
    'supplier_id' => null
])

<div
    x-show="showConflictConfirmModal"
    x-transition
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
>
    <div
        @click.outside="showConflictConfirmModal = false"
        class="w-full max-w-md p-6 bg-white shadow-xl rounded-xl"
    >

        <div class="flex items-center gap-3 mb-4">
            <div class="flex items-center justify-center w-10 h-10 bg-orange-100 rounded-full">
                <x-lucide-alert-triangle class="w-5 h-5 text-orange-600" />
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Data Conflict Detected
                </h3>
                <p class="text-sm text-gray-500">
                    Some imported layups contain conflicts.
                </p>
            </div>
        </div>

        <p class="mb-6 text-sm text-gray-600">
            Would you like to review and resolve the conflicts now?
            You can also do it later from the conflict dashboard.
        </p>

        <div class="flex justify-end gap-3">
            <button
                @click="showConflictConfirmModal = false"
                class="px-4 py-2 text-sm text-gray-600 border rounded-md hover:bg-gray-100"
            >
                Later
            </button>

            <a
                href="{{ url('/supplier/'.$supplier_id.'/layer-conflicts/view') }}"
                class="flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-green-600 rounded-md hover:bg-green-700"
            >
                <x-lucide-check-circle class="w-4 h-4" />
                Resolve Now
            </a>
        </div>
    </div>
</div>
