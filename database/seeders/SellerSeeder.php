<?php

namespace Database\Seeders;

use App\Models\Seller;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SellerSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {

        Seller::create([
            "init_courier" => "BBB",
            "username" => "seller",
            "password" => Hash::make("test"),
            "name" => "Seller",
            "address" => "Address",
            "phone" => "0812345678",
            "seller_area_code" => "AAA",
            "is_active" => 1,
            'token' => 'seller'
        ]);
    }
}
