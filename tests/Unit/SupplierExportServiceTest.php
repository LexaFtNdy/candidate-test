<?php

namespace Tests\Unit;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Services\SupplierExportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierExportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_exports_supplier_with_layups_and_layers(): void
    {
        $supplier = Supplier::factory()->create(['name' => 'Test Supplier']);
        $layup = CltLayup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Test Layup']);
        CltLayer::factory()->create([
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 20,
            'width' => 100,
            'angle' => 90
        ]);

        $service = new SupplierExportService();
        $exportData = $service->export($supplier);

        $this->assertArrayHasKey('supplier', $exportData);
        $this->assertEquals('Test Supplier', $exportData['supplier']['name']);
        
        $this->assertArrayHasKey('layups', $exportData);
        $this->assertCount(1, $exportData['layups']);
        $this->assertEquals('Test Layup', $exportData['layups'][0]['name']);
        
        $this->assertArrayHasKey('layers', $exportData['layups'][0]);
        $this->assertCount(1, $exportData['layups'][0]['layers']);
        $this->assertEquals(20, $exportData['layups'][0]['layers'][0]['thickness']);
    }
}
