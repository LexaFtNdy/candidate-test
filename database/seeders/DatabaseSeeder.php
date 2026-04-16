<?php

namespace Database\Seeders;

use App\Models\CltLayer;
use App\Models\CltLayup;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $suppliers = [
            'Stora Enso' => [
                'CLT 100-3s' => [
                    ['layer_order' => 1, 'thickness' => 20.0, 'width' => 80.0, 'angle' => 0],
                    ['layer_order' => 2, 'thickness' => 60.0, 'width' => 80.0, 'angle' => 90],
                    ['layer_order' => 3, 'thickness' => 20.0, 'width' => 80.0, 'angle' => 0],
                ],
                'CLT 160-5s' => [
                    ['layer_order' => 1, 'thickness' => 30.0, 'width' => 150.0, 'angle' => 0],
                    ['layer_order' => 2, 'thickness' => 25.0, 'width' => 150.0, 'angle' => 90],
                    ['layer_order' => 3, 'thickness' => 50.0, 'width' => 150.0, 'angle' => 0],
                    ['layer_order' => 4, 'thickness' => 25.0, 'width' => 150.0, 'angle' => 90],
                    ['layer_order' => 5, 'thickness' => 30.0, 'width' => 150.0, 'angle' => 0],
                ],
            ],
            'KLH Massivholz' => [
                'KLH 5s 150' => [
                    ['layer_order' => 1, 'thickness' => 34.0, 'width' => 100.0, 'angle' => 0],
                    ['layer_order' => 2, 'thickness' => 22.0, 'width' => 100.0, 'angle' => 90],
                    ['layer_order' => 3, 'thickness' => 38.0, 'width' => 100.0, 'angle' => 0],
                    ['layer_order' => 4, 'thickness' => 22.0, 'width' => 100.0, 'angle' => 90],
                    ['layer_order' => 5, 'thickness' => 34.0, 'width' => 100.0, 'angle' => 0],
                ],
            ],
            'Binderholz' => [
                'BBS 125-3s' => [
                    ['layer_order' => 1, 'thickness' => 40.0, 'width' => 120.0, 'angle' => 0],
                    ['layer_order' => 2, 'thickness' => 45.0, 'width' => 120.0, 'angle' => 90],
                    ['layer_order' => 3, 'thickness' => 40.0, 'width' => 120.0, 'angle' => 0],
                ],
            ],
        ];

        foreach ($suppliers as $supplierName => $layups) {
            $supplier = Supplier::create(['name' => $supplierName]);

            foreach ($layups as $layupName => $layers) {
                $layup = $supplier->layups()->create(['name' => $layupName]);

                foreach ($layers as $layerData) {
                    $layup->layers()->create($layerData);
                }
            }
        }
    }
}
