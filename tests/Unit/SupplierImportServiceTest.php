<?php

namespace Tests\Unit;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\SupplierImportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierImportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_detects_conflicts_and_new_items_correctly(): void
    {
        $supplier = Supplier::factory()->create(['name' => 'Stora Enso']);
        $layup = CltLayup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'CLT 100-3s']);
        CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 20,
            'width' => 80,
            'angle' => 0
        ]);

        $importData = [
            'layups' => [
                [
                    'name' => 'CLT 100-3s',
                    'layers' => [
                        [
                            'layer_order' => 1,
                            'thickness' => 25, // Conflict (was 20)
                            'width' => 80,
                            'angle' => 0
                        ],
                        [
                            'layer_order' => 2, // New Layer
                            'thickness' => 40,
                            'width' => 80,
                            'angle' => 90
                        ]
                    ]
                ],
                [
                    'name' => 'New Layup', // New Layup
                    'layers' => []
                ]
            ]
        ];

        $service = new SupplierImportService();
        $analysis = $service->analyze($supplier, $importData);

        $this->assertTrue($analysis['has_conflicts']);
        $this->assertCount(1, $analysis['conflicts']);
        $this->assertEquals(20, $analysis['conflicts'][0]['existing']['thickness']);
        $this->assertEquals(25, $analysis['conflicts'][0]['incoming']['thickness']);
        
        $this->assertCount(1, $analysis['new_layups']);
        $this->assertEquals('New Layup', $analysis['new_layups'][0]['name']);
        
        $this->assertCount(1, $analysis['new_layers']);
        $this->assertEquals(2, $analysis['new_layers'][0]['layer']['layer_order']);
    }
}
