<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                Suppliers
            </h2>
            <a href="{{ route('suppliers.create') }}"
               class="inline-flex w-full sm:w-auto justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                + New Supplier
            </a>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/30 p-4">
                    <p class="text-sm font-medium text-green-800 dark:text-green-300">{{ session('success') }}</p>
                </div>
            @endif

            <form method="GET" class="mb-4">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search suppliers..."
                       class="w-full sm:w-80 rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            </form>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Layups</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($suppliers as $supplier)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                                            {{ $supplier->name }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ $supplier->layups_count }} layup(s)
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                        <div class="flex flex-col sm:flex-row items-end sm:items-center justify-end gap-2">
                                            <a href="{{ route('suppliers.export', $supplier) }}" class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400">Export</a>
                                            <a href="{{ route('suppliers.import', $supplier) }}" class="text-amber-600 hover:text-amber-800 dark:text-amber-400">Import</a>
                                            <a href="{{ route('suppliers.edit', $supplier) }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400">Edit</a>
                                            <div x-data="{ confirming: false }" class="inline">
                                                <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" x-show="confirming" x-cloak class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-100 bg-red-600 px-1.5 py-0.5 rounded text-xs hover:bg-red-700 transition">Sure?</button>
                                                </form>
                                                <button x-show="!confirming" @click="confirming = true; setTimeout(() => confirming = false, 3000)" type="button"
                                                        class="text-red-600 hover:text-red-800 dark:text-red-400">Delete</button>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                                        No suppliers found. Create one to get started.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4">
                {{ $suppliers->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
