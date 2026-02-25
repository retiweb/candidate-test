<div
    x-show="showConflictModal"
    x-transition
     x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
>
    <div
        @click.outside="open = false"
        class="bg-white w-[95%] max-w-7xl rounded-xl shadow-xl overflow-hidden"
    >

        <!-- HEADER -->
        <div class="flex items-center justify-between px-6 py-4 border-b">
            <div class="space-y-1">
                <div class="flex items-center gap-3">
                    <h2 class="text-lg font-bold">
                        Conflict Resolution: Import [2023-10-CLT-Specs.csv]
                    </h2>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-orange-100 text-orange-700">
                        Needs Review
                    </span>
                </div>
                <p class="text-sm text-gray-500">
                    Please review discrepancies between incoming data and existing records.
                </p>
            </div>

            <button @click="open = false" class="p-2 rounded hover:bg-gray-100">
                ✕
            </button>
        </div>

        <!-- BODY -->
        <div class="grid grid-cols-12 min-h-[70vh]">

            <!-- LEFT SIDEBAR -->
            <aside class="col-span-3 p-4 space-y-4 border-r">
                <div>
                    <h4 class="mb-2 text-xs font-bold text-gray-400 uppercase">
                        Conflicting Layups (3)
                    </h4>

                    <div class="space-y-2">
                        <div class="p-3 border border-green-400 rounded-lg bg-green-50">
                            <p class="font-semibold">CLT-5-150-L</p>
                            <p class="text-xs text-gray-500">
                                Thickness layers 2 & 4
                            </p>
                        </div>

                        <div class="p-3 border rounded-lg">
                            <p class="font-semibold">CLT-3-120-S</p>
                            <p class="text-xs text-gray-500">
                                Thickness mismatch
                            </p>
                        </div>

                        <div class="p-3 border rounded-lg">
                            <p class="font-semibold">CLT-7-200-H</p>
                            <p class="text-xs text-gray-500">
                                Angle deviation
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="mb-2 text-xs font-bold text-gray-400 uppercase">
                        Resolved
                    </h4>

                    <div class="p-3 text-gray-400 line-through border rounded-lg bg-gray-50">
                        CLT-3-100-Std
                    </div>
                </div>
            </aside>

            <!-- COMPARISON -->
            <main class="col-span-9 p-6 space-y-4">

                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold">
                        CLT-5-150-L Comparison
                        <span class="ml-2 px-2 py-0.5 text-xs bg-gray-100 rounded-full">
                            5 Layers
                        </span>
                    </h3>

                    <span class="text-xs text-gray-400">
                        Differences highlighted in <span class="text-red-500">Red</span>
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-6">

                    <!-- EXISTING -->
                    <div class="p-4 space-y-3 border rounded-xl">
                        <div>
                            <h4 class="font-semibold">Existing Version</h4>
                            <p class="text-xs text-gray-500">
                                Last updated: Oct 12, 2023
                            </p>
                        </div>

                        <table class="w-full text-sm">
                            <thead class="text-gray-400">
                                <tr>
                                    <th>Order</th>
                                    <th>Thickness</th>
                                    <th>Width</th>
                                    <th>Angle</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>40</td>
                                    <td>150</td>
                                    <td>0°</td>
                                </tr>
                                <tr class="font-semibold text-red-600 bg-red-50">
                                    <td>2</td>
                                    <td>30</td>
                                    <td>150</td>
                                    <td>90°</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>40</td>
                                    <td>150</td>
                                    <td>0°</td>
                                </tr>
                                <tr class="font-semibold text-red-600 bg-red-50">
                                    <td>4</td>
                                    <td>30</td>
                                    <td>150</td>
                                    <td>90°</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>40</td>
                                    <td>150</td>
                                    <td>0°</td>
                                </tr>
                            </tbody>
                        </table>

                        <button class="w-full py-2 mt-3 border border-gray-300 rounded-lg hover:bg-gray-100">
                            Keep Existing
                        </button>
                    </div>

                    <!-- IMPORTING -->
                    <div class="p-4 space-y-3 border border-green-400 rounded-xl">
                        <div>
                            <h4 class="font-semibold">Importing Version</h4>
                            <p class="text-xs text-gray-500">
                                Source: Line 34 in CSV
                            </p>
                        </div>

                        <table class="w-full text-sm">
                            <thead class="text-gray-400">
                                <tr>
                                    <th>Order</th>
                                    <th>Thickness</th>
                                    <th>Width</th>
                                    <th>Angle</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>40</td>
                                    <td>150</td>
                                    <td>0°</td>
                                </tr>
                                <tr class="font-semibold text-red-600 bg-red-50">
                                    <td>2</td>
                                    <td>35</td>
                                    <td>150</td>
                                    <td>90°</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>40</td>
                                    <td>150</td>
                                    <td>0°</td>
                                </tr>
                                <tr class="font-semibold text-red-600 bg-red-50">
                                    <td>4</td>
                                    <td>35</td>
                                    <td>150</td>
                                    <td>90°</td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>40</td>
                                    <td>150</td>
                                    <td>0°</td>
                                </tr>
                            </tbody>
                        </table>

                        <button class="w-full py-2 mt-3 text-white bg-green-600 rounded-lg hover:bg-green-700">
                            ✓ Accept New
                        </button>
                    </div>

                </div>
            </main>

        </div>

        <!-- FOOTER -->
        <div class="flex items-center justify-between px-6 py-4 border-t">
            <button class="text-sm text-gray-500 hover:text-gray-700">
                Cancel Import
            </button>

            <div class="flex items-center gap-4 text-sm">
                <button class="text-gray-500 hover:text-gray-700">
                    ← Previous Conflict
                </button>

                <span class="text-gray-400">
                    1 of 3 discrepancies
                </span>

                <button class="text-gray-500 hover:text-gray-700">
                    Next Conflict →
                </button>
            </div>
        </div>

    </div>
</div>
