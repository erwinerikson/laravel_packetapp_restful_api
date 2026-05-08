<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SearchCourierSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        
        for ($i=0; $i < 20; $i++) { 
            Courier::create([
                "initial" => "B" . $i,
                "username" => "courier" . $i,
                "password" => "test",
                "name" => "Courier " . $i,
                "address" => "Address "  . $i,
                "phone" => "081222222" . $i,
                "courier_area_code" => "AAA"
            ]);
        }
    }
}
