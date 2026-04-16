<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Import Data to {{ $supplier->name }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/30 p-4">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm font-medium text-red-800 dark:text-red-300">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                    Upload a JSON file previously exported from this system. The file must contain a <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">"layups"</code> array with nested <code class="bg-gray-100 dark:bg-gray-700 px-1 rounded">"layers"</code>.
                </p>

                <form method="POST" action="{{ route('suppliers.import.analyze', $supplier) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300">JSON File</label>
                        <input type="file" name="file" id="file" accept=".json,.txt" required
                               class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900 dark:file:text-indigo-300">
                    </div>
                    <div class="flex items-center gap-4">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 transition">Analyze & Import</button>
                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
