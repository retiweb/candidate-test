@props([
    'title' => 'Modal Title',
    'maxWidth' => 'max-w-lg',
    'minWidth' => 'min-w-96',
])

<div x-cloak x-show="open" x-transition.opacity.scale.90
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">

    <div class="flex flex-col bg-white {{ $maxWidth }} {{ $minWidth }} rounded-lg shadow-lg p-6">
        <div class="flex justify-between py-2 border-b border-gray-400">
            <h4 class="text-lg font-semibold text-gray-800">{{ $title }}</h4>
            <x-lucide-circle-x @click="open = false" class="w-5 h-5 cursor-pointer" />
        </div>

        <form class="space-y-3" action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <div class="grid w-full grid-cols-1 mt-3 gap-x-6 gap-y-6 sm:grid-cols-6">

                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Name
                    </label>

                    <input id="name" type="text" name="name"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier name" />
                </div>
                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Email
                    </label>

                    <input id="email" type="email" name="email"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier email" />
                </div>
                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Location
                    </label>

                    <input id="location" type="text" name="location"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier location" />
                </div>
                <div class="sm:col-span-6 flex flex-col gap-1.5 w-full">
                    <label for="name" class="text-sm font-medium text-gray-700">
                        Certificate
                    </label>

                    <input id="certificate" type="text" name="certificate"
                        class="w-full rounded-md border border-gray-300 py-2.5 px-3 focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none transition"
                        placeholder="Input supplier Certificate" />
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 font-bold text-white bg-green-500 rounded hover:bg-green-700">Save</button>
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
