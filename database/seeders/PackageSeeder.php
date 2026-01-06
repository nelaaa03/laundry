<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Cuci Kering',
                'price' => 5000,
                'description' => 'Cuci bersih dan kering tanpa setrika (per kg)',
            ],
            [
                'name' => 'Cuci Setrika',
                'price' => 7000,
                'description' => 'Cuci bersih, kering, dan setrika rapi (per kg)',
            ],
            [
                'name' => 'Setrika Saja',
                'price' => 4000,
                'description' => 'Hanya jasa setrika rapi (per kg)',
            ],
            [
                'name' => 'Cuci Karpet',
                'price' => 15000,
                'description' => 'Cuci bersih karpet besar (per meter)',
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}