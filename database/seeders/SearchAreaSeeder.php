<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SearchAreaSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        
        for ($i=0; $i < 20; $i++) { 
            Area::create([
                'area_code' => 'A' . $i,
                'region' => 'region' . $i,
            ]);
        }
    }
}
