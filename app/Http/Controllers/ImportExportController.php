<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\SupplierExportService;
use App\Services\SupplierImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ImportExportController extends Controller
{
    public function __construct(
        private readonly SupplierExportService $exportService,
        private readonly SupplierImportService $importService
    ) {}

    public function export(Supplier $supplier)
    {
        // For demonstration, anyone could potentially export if we let them,
        // but we'll stick to typical auth logic. Let's assume view implies export.
        Gate::authorize('view', $supplier);
        $data = $this->exportService->export($supplier);
        $filename = str_replace(' ', '_', strtolower($supplier->name)) . '_export.json';

        return response()->json($data)
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function showImportForm(Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        return view('import.upload', compact('supplier'));
    }

    public function analyzeImport(Request $request, Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        $request->validate([
            'file' => ['nullable', 'file', 'mimes:json,txt', 'max:2048'],
            'json_string' => ['nullable', 'string'],
        ]);

        if (!$request->hasFile('file') && empty($request->input('json_string'))) {
            return back()->withErrors(['file' => 'Please provide a JSON file or paste the JSON text.']);
        }

        $content = $request->hasFile('file')
            ? file_get_contents($request->file('file')->getRealPath())
            : $request->input('json_string');

        $importData = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['file' => 'Invalid JSON file.']);
        }

        if (!isset($importData['layups']) || !is_array($importData['layups'])) {
            return back()->withErrors(['file' => 'JSON must contain a "layups" array.']);
        }

        $analysis = $this->importService->analyze($supplier, $importData);

        // Always redirect to the preview/conflict resolution page for "Dry Run" confirmation
        session([
            "import_data_{$supplier->id}" => $importData,
            "import_analysis_{$supplier->id}" => $analysis,
        ]);

        return view('import.preview', [
            'supplier' => $supplier,
            'analysis' => $analysis,
        ]);
    }

    public function resolveConflicts(Request $request, Supplier $supplier)
    {
        Gate::authorize('update', $supplier);
        $importData = session("import_data_{$supplier->id}");
        $analysis = session("import_analysis_{$supplier->id}");

        if (!$importData || !$analysis) {
            return redirect()->route('suppliers.show', $supplier)
                ->withErrors(['import' => 'Import session expired. Please re-upload the file.']);
        }

        $resolutions = $request->input('resolutions', []);

        $stats = $this->importService->applyImport($supplier, $importData, $resolutions);

        session()->forget(["import_data_{$supplier->id}", "import_analysis_{$supplier->id}"]);

        return redirect()->route('suppliers.show', $supplier)
            ->with('success', "Import resolved: {$stats['layers_created']} created, {$stats['layers_updated']} updated, {$stats['layers_skipped']} skipped.");
    }
}
