<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SearchSellerSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {

        for ($i=0; $i < 20; $i++) { 
            Seller::create([
                "init_courier" => "BBB",
                "username" => "seller . $i",
                "password" => Hash::make("test"),
                "name" => "Seller " . $i,
                "address" => "Address " . $i,
                "phone" => "081234567" . $i,
                "seller_area_code" => "AAA",
                "is_active" => 1
            ]);
        }
    }
}
