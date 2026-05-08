<?php

namespace Tests\Feature;

use App\Models\Packet;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CourierSeeder;
use Database\Seeders\PacketSeeder;
use Database\Seeders\SearchPacketSeeder;
use Database\Seeders\UserSeeder;
use Tests\TestCase;

class PacketTest extends TestCase {
    /**
     * A basic feature test example.
     */
    public function testGetUnauthorized() {

        $this->get('/api/packets/PK0000000001')
            ->assertStatus(401)
            ->assertJson([
                'header' => [
                    'statusCode' => 401,
                    'responseType' => 'application/json',
                ],
                'message' => 'Unauthorized',
                'data' => NULL
            ]);
    }

    public function testGetInvalidToken() {

        $this->get('/api/packets/PK0000000001', [
            'TOKEN_API_KEY' => 'salah'
        ])->assertStatus(401)
            ->assertJson([
                'header' => [
                    'statusCode' => 401,
                    'responseType' => 'application/json',
                ],
                'message' => 'Unauthorized',
                'data' => NULL
            ]);
    }

    public function testGetPacketNotFound() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/packets/PK0000000011', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'id' => [
                        'Packet not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testGetPacketSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/packets/PK0000000001', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'id' => 'PK0000000001',
                    'pick_up_courier' => 'BBB',
                    'delivery_courier' => 'BBB',
                    'seller_id' => 1,
                    'photo_packet_label' => 'http://test.com/images/test.jpg',
                    'packet_area_code' => 'AAA',
                    'pick_up_date' => '2026-05-05 12:23:24',
                    'delivery_date' => '2026-05-05 12:23:24',
                    'delivered_date' => '2026-05-05 12:23:24',
                    'transaction_date' => '2026-05-05 12:23:24',
                    'user_transaction' => 100,
                    'price_packet' => 100,
                    'shipping_cost' => 10,
                    'is_paid_cash' => 0,
                    'is_return_packet' => 0,
                    'status_packet' => 0
                ]
            ]);
    }

    public function testUpdateDeliveryDateFailed() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->put('/api/packets/PK0000000001', [
            'delivery_date' => '05-05-2026 12:34:02',
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'delivery_date' => [
                        'The delivery date field must match the format Y-m-d H:i:s.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testUpdateDeliveryDateSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->put('/api/packets/PK0000000001', [
            'delivery_date' => '2026-05-05 12:34:02',
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'id' => 'PK0000000001',
                    'pick_up_courier' => 'BBB',
                    'delivery_courier' => 'BBB',
                    'seller_id' => 1,
                    'photo_packet_label' => 'http://test.com/images/test.jpg',
                    'packet_area_code' => 'AAA',
                    'pick_up_date' => '2026-05-05 12:23:24',
                    'delivery_date' => '2026-05-05 12:34:02',
                    'delivered_date' => '2026-05-05 12:23:24',
                    'transaction_date' => '2026-05-05 12:23:24',
                    'user_transaction' => 100,
                    'price_packet' => 100,
                    'shipping_cost' => 10,
                    'is_paid_cash' => 0,
                    'is_return_packet' => 0,
                    'status_packet' => 0
                ]
            ]);
    }

    public function testSearchByPickUpDateIncorrectFormat() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SearchPacketSeeder::class]);

        $this->get('/api/packets?pick_up_date=05-05-2026', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'pick_up_date' => [
                        'The pick up date field must match the format Y-m-d.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testSearchByPickUpDateSuccess() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SearchPacketSeeder::class]);

        $response = $this->get('/api/packets?pick_up_date=2026-05-05', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(20, $response['total']);
    }

    public function testSearchByStatusPacketNotFound() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SearchPacketSeeder::class]);

        $response = $this->get('/api/packets?status_packet=1', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200);

        self::assertEquals(0, count($response['data']));
        self::assertEquals(0, $response['total']);
    }

    public function testSearchByStatusPacketSuccess() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SearchPacketSeeder::class]);

        $response = $this->get('/api/packets?status_packet=0', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(20, $response['total']);
    }

    public function testGetTransactionFailed() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1);
        $this->get('/api/packets/transaction/BBC', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'initial' => [
                        'The initial not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testGetTransactiocsSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(6,2);
        $this->setPacketMany(2,0,'PK00000002',1);
        $this->get('/api/packets/transaction/BBB', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'total_delivery_price' => 600000,
                    'total_price_paid_in_cash' => 200000,
                    'remaining_delivery_money' => 400000,
                    'total_shipping_cost' => 60000,
                    'total_fee_shipping_cost' => 12000,
                    'total_transactions' => 388000
                ]
            ]);
    }

    public function testProcessCancelFailed() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1);
        $this->patch('/api/packets/cancel', [
            'id' => 'PK000000011000000'
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'id' => [
                        'The id field must not be greater than 12 characters.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testProcessCancelSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1);
        $this->patch('/api/packets/cancel', [
            'id' => 'PK000000010'
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Cancel process successful.',
                'data' => NULL
            ]);

        $paket = Packet::where('id', 'PK000000010')->first();
        self::assertEquals(4, $paket['status_packet']);
    }

    public function testProcessTransactionFailed() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1);
        $this->patch('/api/packets/transaction', [
            'username' => 'test',
            'initial' => 'BBC'
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'initial' => [
                        'Courier not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testProcessTransactionSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(6,2);
        $this->setPacketMany(2,0,'PK00000002',1);
        $this->patch('/api/packets/transaction', [
            'username' => 'test',
            'initial' => 'BBB'
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Transaction successful.',
                'data' => NULL
            ]);

        $paket = Packet::where('id', 'PK000000020')->first();
        self::assertEquals(2, $paket['is_paid_cash']);

        $paket1 = Packet::where('id', 'PK000000010')->first();
        self::assertEquals(3, $paket1['status_packet']);
        self::assertNotNull($paket1['transaction_date']);
        self::assertNotNull($paket1['user_transaction']);
    }

    public function testDeleteFailed() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->delete('/api/packets/PK0000000011', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'id' => [
                        'Packet not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testDeleteSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->delete('/api/packets/PK0000000001', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Packet successfully deleted.',
                'data' => NULL
            ]);
    }

    private function setPacketMany(int $many, int $status, $id = 'PK00000001', $paidCash = 0) {
        for ($i=0; $i < $many; $i++) { 
            Packet::create([
                "id" => $id . $i,
                "pick_up_courier" => "BBB",
                "delivery_courier" => "BBB",
                "seller_id" => 1,
                "packet_area_code" => "AAA",
                "photo_packet_label" => "http://test.com/images/test.jpg",
                "pick_up_date" => '2026-05-05 12:23:24',
                "delivery_date" => '2026-05-05 12:23:24',
                "delivered_date" => '2026-05-05 12:23:24',
                "transaction_date" => NULL,
                "price_packet" => 100,
                "shipping_cost" => 10,
                "is_paid_cash" => $paidCash,
                "is_return_packet" => 0,
                "status_packet" => $status
            ]);
        }
    }
}
