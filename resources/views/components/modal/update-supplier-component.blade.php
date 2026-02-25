@props([
    'title' => 'Modal Title',
    'maxWidth' => 'max-w-lg',
    'minWidth' => 'min-w-96',
    'supplier' => null,
])

<div x-cloak x-show="showEditSupplierModal" x-transition.opacity.scale.90
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">

    <div class="flex flex-col bg-white {{ $maxWidth }} {{ $minWidth }} rounded-lg shadow-lg p-6">
        <div class="flex justify-between py-2 border-b border-gray-400">
            <h4 class="text-lg font-semibold text-gray-800">{{ $title }}</h4>
            <x-lucide-circle-x @click="showEditSupplierModal = false" class="w-5 h-5 cursor-pointer" />
        </div>

        <form class="space-y-3" action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid w-full grid-cols-1 mt-3 gap-x-6 gap-y-6 sm:grid-cols-6">

                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Name
                    </label>

                    <input id="name" type="text" name="name" class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition" placeholder="Input supplier" value="{{ $supplier->name ?? '' }}" />
                </div>

                 <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Email
                    </label>

                    <input id="email" type="email" name="email"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier email" value="{{ $supplier->email }}" />
                </div>
                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Location
                    </label>

                    <input id="location" type="text" name="location"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier location" value="{{ $supplier->location }}" />
                </div>
                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Certificate
                    </label>

                    <input id="certificate" type="text" name="certificate"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier Certificate" value="{{ $supplier->certificate }}" />
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 font-bold text-white bg-green-500 rounded hover:bg-green-700">Save</button>
        </form>
    </div>
</div>


