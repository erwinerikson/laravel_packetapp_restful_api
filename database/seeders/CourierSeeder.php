<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CourierSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        
        Courier::create([
            "initial" => "BBB",
            "username" => "courier",
            "password" => Hash::make('test'),
            "name" => "Courier",
            "address" => "Address",
            "phone" => "08122222222",
            "courier_area_code" => "AAA",
            "is_active" => 1,
            'token' => 'courier'
        ]);
    }
}
