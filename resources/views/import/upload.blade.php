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

                <p class="mb-6 text-sm text-gray-600 dark:text-gray-400">
                    Upload a JSON file exported from this system, or paste the raw JSON text directly.
                </p>

                <form method="POST" action="{{ route('suppliers.import.analyze', $supplier) }}" enctype="multipart/form-data" 
                      x-data="{ tab: 'file', isDragging: false }"
                      @dragover.prevent="isDragging = true"
                      @dragleave.prevent="isDragging = false"
                      @drop.prevent="isDragging = false; tab = 'file'; $refs.fileInput.files = $event.dataTransfer.files">
                    @csrf
                    
                    {{-- Tabs --}}
                    <div class="flex border-b border-gray-200 dark:border-gray-700 mb-6">
                        <button type="button" @click="tab = 'file'" :class="tab === 'file' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'" class="px-4 py-2 border-b-2 font-medium text-sm transition transition-colors focus:outline-none">
                            File Upload
                        </button>
                        <button type="button" @click="tab = 'paste'" :class="tab === 'paste' ? 'border-indigo-500 text-indigo-600 dark:text-indigo-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'" class="px-4 py-2 border-b-2 font-medium text-sm transition transition-colors focus:outline-none">
                            Paste JSON
                        </button>
                    </div>

                    {{-- File Upload Area --}}
                    <div x-show="tab === 'file'" x-cloak>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed rounded-md transition-colors"
                             :class="isDragging ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20' : 'border-gray-300 dark:border-gray-600'">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 dark:text-gray-400 justify-center">
                                    <label for="file" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                        <span>Click to upload</span>
                                        <input id="file" name="file" type="file" accept=".json,.txt" class="sr-only" x-ref="fileInput">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-500">
                                    JSON files up to 2MB
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Paste JSON Area --}}
                    <div x-show="tab === 'paste'" x-cloak>
                        <div class="mt-1">
                            <textarea id="json_string" name="json_string" rows="8" placeholder='{ "supplier": { ... }, "layups": [ ... ] }'
                                      class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 mt-1 block w-full sm:text-sm border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 rounded-md font-mono text-sm p-4"></textarea>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row items-center justify-between sm:justify-start gap-4 mt-6">
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-amber-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-amber-700 transition">Analyze Data</button>
                        <a href="{{ route('suppliers.show', $supplier) }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
