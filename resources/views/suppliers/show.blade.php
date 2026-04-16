<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $supplier->name }}
            </h2>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('suppliers.export', $supplier) }}"
                   class="inline-flex items-center px-3 py-1.5 bg-emerald-600 rounded-md text-xs font-semibold text-white uppercase hover:bg-emerald-700 transition">
                    Export JSON
                </a>
                <a href="{{ route('suppliers.import', $supplier) }}"
                   class="inline-flex items-center px-3 py-1.5 bg-amber-600 rounded-md text-xs font-semibold text-white uppercase hover:bg-amber-700 transition">
                    Import JSON
                </a>
                <a href="{{ route('suppliers.layups.create', $supplier) }}"
                   class="inline-flex items-center px-3 py-1.5 bg-indigo-600 rounded-md text-xs font-semibold text-white uppercase hover:bg-indigo-700 transition">
                    + Layup
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/30 p-4">
                    <p class="text-sm font-medium text-green-800 dark:text-green-300">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-4 rounded-md bg-blue-50 dark:bg-blue-900/30 p-4">
                    <p class="text-sm font-medium text-blue-800 dark:text-blue-300">ℹ️ {{ session('info') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/30 p-4">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm font-medium text-red-800 dark:text-red-300">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @forelse ($supplier->layups as $layup)
                <div class="mb-4 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">{{ $layup->name }}</h3>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ route('suppliers.layups.layers.create', [$supplier, $layup]) }}"
                               class="text-xs px-2 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 rounded hover:bg-indigo-200 transition">
                                + Layer
                            </a>
                            <a href="{{ route('suppliers.layups.edit', [$supplier, $layup]) }}"
                               class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded hover:bg-gray-200 transition">
                                Edit
                            </a>
                            <div x-data="{ confirming: false }" class="inline">
                                <form method="POST" action="{{ route('suppliers.layups.destroy', [$supplier, $layup]) }}" x-show="confirming" x-cloak class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs px-2 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">Sure?</button>
                                </form>
                                <button x-show="!confirming" @click="confirming = true; setTimeout(() => confirming = false, 3000)" type="button"
                                        class="text-xs px-2 py-1 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 rounded hover:bg-red-200 transition">Delete</button>
                            </div>
                        </div>
                    </div>

                    @if ($layup->layers->isNotEmpty())
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700/50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Order</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Thickness</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Width</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Angle</th>
                                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($layup->layers as $layer)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition">
                                            <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ $layer->layer_order }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ $layer->thickness }} mm</td>
                                            <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ $layer->width }} mm</td>
                                            <td class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300">{{ $layer->angle }}°</td>
                                            <td class="px-4 py-2 text-right text-sm">
                                                <div class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2">
                                                    <a href="{{ route('suppliers.layups.layers.edit', [$supplier, $layup, $layer]) }}" class="text-indigo-600 hover:underline dark:text-indigo-400">Edit</a>
                                                    <div x-data="{ confirming: false }" class="inline">
                                                        <form method="POST" action="{{ route('suppliers.layups.layers.destroy', [$supplier, $layup, $layer]) }}" x-show="confirming" x-cloak class="inline">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="text-red-100 bg-red-600 px-1.5 py-0.5 rounded text-xs hover:bg-red-700 transition">Sure?</button>
                                                        </form>
                                                        <button x-show="!confirming" @click="confirming = true; setTimeout(() => confirming = false, 3000)" type="button"
                                                                class="text-red-600 hover:underline dark:text-red-400">Delete</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="p-4 text-sm text-gray-400 dark:text-gray-500">No layers yet.</p>
                    @endif
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-12 text-center">
                    <p class="text-gray-400 dark:text-gray-500">No layups for this supplier. Add one to get started.</p>
                </div>
            @endforelse

            <div class="mt-4">
                <a href="{{ route('suppliers.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">← Back to Suppliers</a>
            </div>
        </div>
    </div>
</x-app-layout>
