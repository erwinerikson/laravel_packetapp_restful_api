<?php

namespace Database\Seeders;

use App\Models\Packet;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SearchPacketSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {

        for ($i=0; $i < 20; $i++) { 
            Packet::create([
                "id" => "PK00000001" . $i,
                "pick_up_courier" => "BBB",
                "delivery_courier" => "BBB",
                "seller_id" => 1,
                "packet_area_code" => "AAA",
                "photo_packet_label" => "http://test.com/uploads/images/test.jpg",
                "pick_up_date" => '2026-05-05 12:23:24',
                "delivery_date" => '2026-05-05 12:23:24',
                "delivered_date" => '2026-05-05 12:23:24',
                "transaction_date" => '2026-05-05 12:23:24',
                "price_packet" => 100,
                "shipping_cost" => 10,
                "is_paid_cash" => 0,
                "is_return_packet" => 0,
                "status_packet" => 0
            ]);
        }
    }
}
