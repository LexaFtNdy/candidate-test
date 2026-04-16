<?php

namespace App\Services;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class SupplierImportService
{
    public function analyze(Supplier $supplier, array $importData): array
    {
        $conflicts = [];
        $newLayups = [];
        $newLayers = [];
        $identicalLayups = 0;
        $identicalLayers = 0;

        foreach ($importData['layups'] ?? [] as $layupData) {
            $existingLayup = $supplier->layups()->where('name', $layupData['name'])->first();

            if (!$existingLayup) {
                $newLayups[] = $layupData;
                continue;
            }
            $identicalLayups++;

            foreach ($layupData['layers'] ?? [] as $layerData) {
                $existingLayer = $existingLayup->layers()
                    ->where('layer_order', $layerData['layer_order'])
                    ->first();

                if (!$existingLayer) {
                    $newLayers[] = [
                        'layup_name' => $layupData['name'],
                        'layup_id' => $existingLayup->id,
                        'layer' => $layerData,
                    ];
                    continue;
                }

                $hasDiff = $this->hasFieldDifference($existingLayer, $layerData);

                if ($hasDiff) {
                    $conflicts[] = [
                        'layup_id' => $existingLayup->id,
                        'layup_name' => $existingLayup->name,
                        'layer_order' => $layerData['layer_order'],
                        'existing' => [
                            'thickness' => (float) $existingLayer->thickness,
                            'width' => (float) $existingLayer->width,
                            'angle' => (float) $existingLayer->angle,
                        ],
                        'incoming' => [
                            'thickness' => (float) $layerData['thickness'],
                            'width' => (float) $layerData['width'],
                            'angle' => (float) $layerData['angle'],
                        ],
                    ];
                } else {
                    $identicalLayers++;
                }
            }
        }

        return [
            'conflicts' => $conflicts,
            'new_layups' => $newLayups,
            'new_layers' => $newLayers,
            'identical_layups' => $identicalLayups,
            'identical_layers' => $identicalLayers,
            'has_conflicts' => count($conflicts) > 0,
        ];
    }

    public function applyImport(Supplier $supplier, array $importData, array $resolutions = []): array
    {
        $stats = ['layups_created' => 0, 'layers_created' => 0, 'layers_updated' => 0, 'layers_skipped' => 0];

        DB::transaction(function () use ($supplier, $importData, $resolutions, &$stats) {
            foreach ($importData['layups'] ?? [] as $layupData) {
                $layup = $supplier->layups()->where('name', $layupData['name'])->first();

                if (!$layup) {
                    $layup = $supplier->layups()->create(['name' => $layupData['name']]);
                    $stats['layups_created']++;
                }

                foreach ($layupData['layers'] ?? [] as $layerData) {
                    $existingLayer = $layup->layers()
                        ->where('layer_order', $layerData['layer_order'])
                        ->first();

                    if (!$existingLayer) {
                        $layup->layers()->create([
                            'layer_order' => $layerData['layer_order'],
                            'thickness' => $layerData['thickness'],
                            'width' => $layerData['width'],
                            'angle' => $layerData['angle'],
                        ]);
                        $stats['layers_created']++;
                        continue;
                    }

                    $conflictKey = $layup->id . '_' . $layerData['layer_order'];
                    $resolution = $resolutions[$conflictKey] ?? 'skip';

                    if ($resolution === 'incoming') {
                        $existingLayer->update([
                            'thickness' => $layerData['thickness'],
                            'width' => $layerData['width'],
                            'angle' => $layerData['angle'],
                        ]);
                        $stats['layers_updated']++;
                    } else {
                        $stats['layers_skipped']++;
                    }
                }
            }
        });

        return $stats;
    }

    private function hasFieldDifference(CltLayer $existing, array $incoming): bool
    {
        return (float) $existing->thickness !== (float) $incoming['thickness']
            || (float) $existing->width !== (float) $incoming['width']
            || (float) $existing->angle !== (float) $incoming['angle'];
    }
}
