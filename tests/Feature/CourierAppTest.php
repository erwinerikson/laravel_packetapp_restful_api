<?php

namespace Tests\Feature;

use App\Models\Courier;
use App\Models\Packet;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CourierSeeder;
use Database\Seeders\PacketSeeder;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\ImageManager;
use Tests\TestCase;

class CourierAppTest extends TestCase {
    /**
     * A basic feature test example.
     */
    public function testLoginUsernameWrong() {

        $this->post('/api/couriers/login', [
            'username' => 'test',
            'password' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => 'The username or password wrong',
                'data' => NULL
            ]);
    }

    public function testLoginPasswordWrong() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->post('/api/couriers/login', [
            'username' => 'courier',
            'password' => 'salah'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => 'The username or password wrong',
                'data' => NULL
            ]);
    }

    public function testLoginSuccess() {
        $this->withoutExceptionHandling();

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $courier = Courier::where('username', 'courier')->first();
        $courier->token = null;
        $courier->save();
        self::assertNull($courier->token);
        $this->post('/api/couriers/login', [
            'username' => 'courier',
            'password' => 'test'
        ])->assertStatus(200);

        $courier = Courier::where('username', 'courier')->first();
        self::assertNotNull($courier->token);
    }

    public function testGetUnauthorized() {

        $this->get('/api/courier/packet/PK0000000001')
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

        $this->get('/api/courier/packet/PK0000000001', [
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

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/courier/packet/PK0000000011', [
            'TOKEN_API_KEY' => 'courier'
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

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/courier/packet/PK0000000001', [
            'TOKEN_API_KEY' => 'courier'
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

    public function testGetPickUpUnauthorized() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/courier/pickup', [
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

    public function testGetPickUpSuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(2,0);
        $this->get('/api/courier/pickup', [
            'TOKEN_API_KEY' => 'courier'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    [
                        'id' => 'PK000000010',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => NULL,
                        'delivered_date' => NULL,
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 0
                    ],
                    [
                        'id' => 'PK000000011',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => NULL,
                        'delivered_date' => NULL,
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 0
                    ]
                ]
            ]);
    }

    public function testGetDeliveryUnauthorized() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/courier/delivery', [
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

    public function testGetDeliverySuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(2,1,'PK00000001','2026-05-05 12:23:24');
        $this->get('/api/courier/delivery', [
            'TOKEN_API_KEY' => 'courier'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    [
                        'id' => 'PK000000010',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => '2026-05-05 12:23:24',
                        'delivered_date' => NULL,
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 1
                    ],
                    [
                        'id' => 'PK000000011',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => '2026-05-05 12:23:24',
                        'delivered_date' => NULL,
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 1
                    ]
                ]
            ]);
    }

    public function testGetDeliveredUnauthorized() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/courier/delivered', [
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

    public function testGetDeliveredSuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,2,'PK00000001','2026-05-05 12:23:24','2026-05-05 12:23:24');
        $this->setPacketMany(1,3,'PK00000002','2026-05-05 12:23:24','2026-05-05 12:23:24');
        $this->get('/api/courier/delivered', [
            'TOKEN_API_KEY' => 'courier'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    [
                        'id' => 'PK000000010',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => '2026-05-05 12:23:24',
                        'delivered_date' => '2026-05-05 12:23:24',
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 2
                    ],
                    [
                        'id' => 'PK000000020',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => '2026-05-05 12:23:24',
                        'delivered_date' => '2026-05-05 12:23:24',
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 3
                    ]
                ]
            ]);
    }

    public function testGetCancelUnauthorized() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(2,4,'PK00000001','2026-05-05 12:23:24','2026-05-05 12:23:24');
        $this->get('/api/courier/cancel', [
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

    public function testGetCancelSuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(2,4,'PK00000001','2026-05-05 12:23:24','2026-05-05 12:23:24');
        $this->get('/api/courier/cancel', [
            'TOKEN_API_KEY' => 'courier'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    [
                        'id' => 'PK000000010',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => '2026-05-05 12:23:24',
                        'delivered_date' => '2026-05-05 12:23:24',
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 4
                    ],
                    [
                        'id' => 'PK000000011',
                        'pick_up_courier' => 'BBB',
                        'delivery_courier' => 'BBB',
                        'seller_id' => 1,
                        'packet_area_code' => 'AAA',
                        'photo_packet_label' => 'http://test.com/images/test.jpg',
                        'pick_up_date' => '2026-05-05 12:23:24',
                        'delivery_date' => '2026-05-05 12:23:24',
                        'delivered_date' => '2026-05-05 12:23:24',
                        'transaction_date' => NULL,
                        'user_transaction' => NULL,
                        'price_packet' => 100,
                        'shipping_cost' => 10,
                        'is_paid_cash' => 0,
                        'is_return_packet' => 0,
                        'status_packet' => 4
                    ]
                ]
            ]);
    }

    public function testUpdateDeliveryFailed() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,0);
        $response = $this->patch('/api/courier/delivery',
            [
                'id' => 'PK00000001'
            ],
            [ 'TOKEN_API_KEY' => 'courier' ]
        )->assertStatus(404);
        self::assertNotNull($response['message']);
        self::assertNull($response['data']);
    }

    public function testUpdateDeliverySuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,0);
        $response = $this->patch('/api/courier/delivery',
            [
                'id' => 'PK000000010'
            ],
            [ 'TOKEN_API_KEY' => 'courier' ]
        )->assertStatus(200);
        self::assertEquals('Success', $response['message']);
        self::assertEquals(1, $response['data']['status_packet']);
        self::assertNotNull($response['data']['delivery_date']);
    }

    public function testUpdateDeliveredFailed() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1,"PK00000001","2026-05-05 12:23:24");
        $response = $this->patch('/api/courier/delivered',
            [
                'id' => 'PK000000011'
            ],
            [ 'TOKEN_API_KEY' => 'courier' ]
        )->assertStatus(404);
        self::assertNotNull($response['message']);
        self::assertNull($response['data']);
    }

    public function testUpdateDeliveredSuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1,"PK00000001","2026-05-05 12:23:24");
        $response = $this->patch('/api/courier/delivered',
            [
                'id' => 'PK000000010'
            ],
            [ 'TOKEN_API_KEY' => 'courier' ]
        )->assertStatus(200);
        self::assertEquals('Success', $response['message']);
        self::assertEquals(2, $response['data']['status_packet']);
        self::assertNotNull($response['data']['delivered_date']);
    }

    public function testGetTransactionFailed() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(1,1,"PK00000001","2026-05-05 12:23:24");
        $this->get('/api/courier/transaction/BBC', [
            'TOKEN_API_KEY' => 'courier'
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

    public function testGetTransactionSuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->setPacketMany(6,2,"PK00000001","2026-05-05 12:23:24");
        $this->setPacketMany(2,0,"PK00000002","2026-05-05 12:23:24",null,1);
        $this->get('/api/courier/transaction/BBB', [
            'TOKEN_API_KEY' => 'courier'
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

    public function testLogoutFailed() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->delete(uri: '/api/courier/logout', headers: [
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

    public function testLogoutSuccess() {

        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->delete(uri: '/api/courier/logout', headers: [
            'TOKEN_API_KEY' => 'courier'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'You have successfully logged out.',
                'data' => NULL
            ]);

        $courier = Courier::where('username', 'courier')->first();
        self::assertNull($courier->token);
    }

    private function setPacketMany(int $many, int $status, $id = "PK00000001", mixed $date1 = NULL, mixed $date2 = NULL, $paidCash = 0) {
        for ($i=0; $i < $many; $i++) { 
            Packet::create([
                "id" => $id . $i,
                "pick_up_courier" => "BBB",
                "delivery_courier" => "BBB",
                "seller_id" => 1,
                "packet_area_code" => "AAA",
                "photo_packet_label" => "http://test.com/images/test.jpg",
                "pick_up_date" => '2026-05-05 12:23:24',
                "delivery_date" => $date1,
                "delivered_date" => $date2,
                "transaction_date" => NULL,
                "price_packet" => 100,
                "shipping_cost" => 10,
                "is_paid_cash" => $paidCash,
                "is_return_packet" => 0,
                "status_packet" => $status
            ]);
        }
    }

    private function getWebpBase64Image($width = 100, $height = 100): string {

        $manager = new ImageManager(new GdDriver());
        $image = $manager->create($width, $height);
        $image->fill('000000');
        $pureBase64 = $image->toWebp(75)->toString();

        return $pureBase64;
    }
}
