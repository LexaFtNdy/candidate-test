<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Import Preview — {{ $supplier->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            {{-- Summary Card --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg mb-6 overflow-hidden">
                <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200">
                        Dry Run Summary
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Please review the data before confirming the import.</p>
                </div>
                <div class="p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-md border border-green-200 dark:border-green-800">
                        <span class="block text-xl font-bold text-green-700 dark:text-green-400">
                            {{ count($analysis['new_layups']) }}
                        </span>
                        <span class="text-xs font-semibold text-green-600 dark:text-green-500 uppercase">New Layups</span>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-md border border-green-200 dark:border-green-800">
                        <span class="block text-xl font-bold text-green-700 dark:text-green-400">
                            {{ count($analysis['new_layers']) }}
                        </span>
                        <span class="text-xs font-semibold text-green-600 dark:text-green-500 uppercase">New Layers</span>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700/50 p-4 rounded-md border border-gray-200 dark:border-gray-600">
                        <span class="block text-xl font-bold text-gray-700 dark:text-gray-300">
                            {{ $analysis['identical_layups'] ?? 0 }} / {{ $analysis['identical_layers'] ?? 0 }}
                        </span>
                        <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Identical & Skipped (Layups/Layers)</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('suppliers.import.resolve', $supplier) }}">
                @csrf

                @if($analysis['has_conflicts'])
                    <div class="mb-6 rounded-md bg-amber-50 dark:bg-amber-900/30 p-4 border border-amber-200 dark:border-amber-700">
                        <p class="text-sm font-medium text-amber-800 dark:text-amber-300">
                            ⚠️ {{ count($analysis['conflicts']) }} conflict(s) detected. Please resolve them to proceed.
                        </p>
                    </div>

                    @foreach ($analysis['conflicts'] as $index => $conflict)
                        <div class="mb-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50">
                                <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">
                                    Conflict {{ $index + 1 }} of {{ count($analysis['conflicts']) }}
                                </span>
                                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mt-1">
                                    Layup: <span class="text-indigo-600 dark:text-indigo-400">{{ $conflict['layup_name'] }}</span>
                                    — Layer Order: <span class="text-indigo-600 dark:text-indigo-400">#{{ $conflict['layer_order'] }}</span>
                                </h3>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-gray-200 dark:divide-gray-700">
                                {{-- Existing (Current) --}}
                                <div class="p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <input type="radio"
                                               name="resolutions[{{ $conflict['layup_id'] }}_{{ $conflict['layer_order'] }}]"
                                               value="existing"
                                               id="existing_{{ $index }}"
                                               checked
                                               class="text-blue-600 focus:ring-blue-500">
                                        <label for="existing_{{ $index }}" class="text-sm font-semibold text-blue-700 dark:text-blue-400">
                                            ← Keep Existing
                                        </label>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        @foreach (['thickness', 'width', 'angle'] as $field)
                                            <div class="flex justify-between px-2 py-1.5 rounded
                                                {{ $conflict['existing'][$field] != $conflict['incoming'][$field] ? 'bg-blue-50 dark:bg-blue-900/30 border border-blue-200 dark:border-blue-800' : 'bg-gray-50 dark:bg-gray-700/30' }}">
                                                <span class="text-gray-600 dark:text-gray-400 capitalize">{{ $field }}</span>
                                                <span class="font-mono font-semibold text-gray-800 dark:text-gray-200">{{ $conflict['existing'][$field] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Incoming --}}
                                <div class="p-4">
                                    <div class="flex items-center gap-2 mb-3">
                                        <input type="radio"
                                               name="resolutions[{{ $conflict['layup_id'] }}_{{ $conflict['layer_order'] }}]"
                                               value="incoming"
                                               id="incoming_{{ $index }}"
                                               class="text-green-600 focus:ring-green-500">
                                        <label for="incoming_{{ $index }}" class="text-sm font-semibold text-green-700 dark:text-green-400">
                                            Accept Incoming →
                                        </label>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        @foreach (['thickness', 'width', 'angle'] as $field)
                                            <div class="flex justify-between px-2 py-1.5 rounded
                                                {{ $conflict['existing'][$field] != $conflict['incoming'][$field] ? 'bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800' : 'bg-gray-50 dark:bg-gray-700/30' }}">
                                                <span class="text-gray-600 dark:text-gray-400 capitalize">{{ $field }}</span>
                                                <span class="font-mono font-semibold text-gray-800 dark:text-gray-200">{{ $conflict['incoming'][$field] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="mb-6 rounded-md bg-blue-50 dark:bg-blue-900/30 p-4 border border-blue-200 dark:border-blue-700">
                        <p class="text-sm font-medium text-blue-800 dark:text-blue-300">
                            ✅ No structural conflicts detected against existing layups/layers. Safe to proceed.
                        </p>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row items-center justify-between sm:justify-start gap-4 mt-6">
                    <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                        Confirm & Execute Import
                    </button>
                    <a href="{{ route('suppliers.show', $supplier) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel Import</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
