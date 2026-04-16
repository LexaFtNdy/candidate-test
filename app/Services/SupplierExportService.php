<?php

namespace App\Services;

use App\Models\Supplier;

class SupplierExportService
{
    public function export(Supplier $supplier): array
    {
        $supplier->load(['layups.layers']);

        return [
            'supplier' => [
                'name' => $supplier->name,
            ],
            'layups' => $supplier->layups->map(function ($layup) {
                return [
                    'name' => $layup->name,
                    'layers' => $layup->layers->map(function ($layer) {
                        return [
                            'layer_order' => $layer->layer_order,
                            'thickness' => (float) $layer->thickness,
                            'width' => (float) $layer->width,
                            'angle' => (float) $layer->angle,
                        ];
                    })->values()->toArray(),
                ];
            })->values()->toArray(),
            'exported_at' => now()->toIso8601String(),
        ];
    }
}
