<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Services\SupplierExportService;
use App\Services\SupplierImportService;
use Illuminate\Http\Request;

class ImportExportController extends Controller
{
    public function __construct(
        private readonly SupplierExportService $exportService,
        private readonly SupplierImportService $importService
    ) {}

    public function export(Supplier $supplier)
    {
        $data = $this->exportService->export($supplier);
        $filename = str_replace(' ', '_', strtolower($supplier->name)) . '_export.json';

        return response()->json($data)
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }

    public function showImportForm(Supplier $supplier)
    {
        return view('import.upload', compact('supplier'));
    }

    public function analyzeImport(Request $request, Supplier $supplier)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:json,txt', 'max:2048'],
        ]);

        $content = file_get_contents($request->file('file')->getRealPath());
        $importData = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withErrors(['file' => 'Invalid JSON file.']);
        }

        if (!isset($importData['layups']) || !is_array($importData['layups'])) {
            return back()->withErrors(['file' => 'JSON must contain a "layups" array.']);
        }

        $analysis = $this->importService->analyze($supplier, $importData);

        if (!$analysis['has_conflicts']) {
            $stats = $this->importService->applyImport($supplier, $importData);

            if ($stats['layups_created'] === 0 && $stats['layers_created'] === 0) {
                return redirect()->route('suppliers.show', $supplier)
                    ->with('info', 'Upload ignored: The imported JSON data is exactly equal to the existing database records. No changes were necessary.');
            }

            return redirect()->route('suppliers.show', $supplier)
                ->with('success', "Import successful: Created {$stats['layups_created']} new layups and {$stats['layers_created']} new layers.");
        }

        session([
            "import_data_{$supplier->id}" => $importData,
            "import_analysis_{$supplier->id}" => $analysis,
        ]);

        return view('import.conflicts', [
            'supplier' => $supplier,
            'analysis' => $analysis,
        ]);
    }

    public function resolveConflicts(Request $request, Supplier $supplier)
    {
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
