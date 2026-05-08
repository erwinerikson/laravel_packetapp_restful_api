<?php

namespace Tests\Feature;

use App\Models\Packet;
use App\Models\Seller;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CourierSeeder;
use Database\Seeders\PacketSeeder;
use Database\Seeders\SellerSeeder;
use Tests\TestCase;

class SellerAppTest extends TestCase {
    /**
     * A basic feature test example.
     */
    public function testLoginUsernameWrong() {

        $this->post('/api/sellers/login', [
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

        $this->seed([SellerSeeder::class]);    
        $this->post('/api/sellers/login', [
            'username' => 'seller',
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

        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $seller->token = null;
        $seller->save();
        self::assertNull($seller->token);
        $this->post('/api/sellers/login', [
            'username' => 'seller',
            'password' => 'test'
        ])->assertStatus(200);

        $seller = Seller::where('username', 'seller')->first();
        self::assertNotNull($seller->token);
    }

    public function testGetUnauthorized() {

        $this->get('/api/seller/packet/PK0000000001')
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

        $this->get('/api/seller/packet/PK0000000001', [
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
        $this->seed([SellerSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/seller/packet/PK0000000011', [
            'TOKEN_API_KEY' => 'seller'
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
        $this->seed([SellerSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/seller/packet/PK0000000001', [
            'TOKEN_API_KEY' => 'seller'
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
        $this->seed([SellerSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/seller/pickup', [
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
        $this->seed([SellerSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->setPacket(0, $seller->id);
        $response = $this->get('/api/seller/pickup', [
            'TOKEN_API_KEY' => 'seller'
        ])->assertStatus(200);

        self::assertNotNull($response['data']);
        self::assertEquals('Success', $response['message']);
    }

    public function testGetDeliveryUnauthorized() {

        $this->seed([AreaSeeder::class]);    
        $this->seed([CourierSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/seller/delivery', [
            'TOKEN_API_KEY' => 'Unauthorized'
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
        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->setPacket(1, $seller->id);
        $response = $this->get('/api/seller/delivery', [
            'TOKEN_API_KEY' => 'seller'
        ])->assertStatus(200);

        self::assertNotNull($response['data']);
        self::assertEquals('Success', $response['message']);
    }

    public function testGetDeliveredUnauthorized() {

        $this->seed([AreaSeeder::class]);    
        $this->seed([CourierSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/seller/delivered', [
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
        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->setPacket(2, $seller->id);
        $this->setPacket(3, $seller->id, 'PK000000020');
        $response = $this->get('/api/seller/delivered', [
            'TOKEN_API_KEY' => 'seller'
        ])->assertStatus(200);

        self::assertNotNull($response['data']);
        self::assertEquals('Success', $response['message']);
    }

    public function testGetCancelUnauthorized() {

        $this->seed([AreaSeeder::class]);    
        $this->seed([CourierSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->seed([PacketSeeder::class]);
        $this->get('/api/seller/cancel', [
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
        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->setPacket(4, $seller->id);
        $this->setPacket(4, $seller->id, 'PK000000020');
        $response = $this->get('/api/seller/cancel', [
            'TOKEN_API_KEY' => 'seller'
        ])->assertStatus(200);

        self::assertNotNull($response['data']);
        self::assertEquals('Success', $response['message']);
    }

    public function testLogoutFailed() {

        $this->seed([SellerSeeder::class]);
        $this->delete(uri: '/api/seller/logout', headers: [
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

        $this->seed([SellerSeeder::class]);
        $this->delete(uri: '/api/seller/logout', headers: [
            'TOKEN_API_KEY' => 'seller'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'You have successfully logged out.',
                'data' => NULL
            ]);

        $seller = Seller::where('username', 'seller')->first();
        self::assertNull($seller->token);
    }

    private function setPacket(int $status, int $id, string $pkt = 'PK000000010') {
        Packet::create([
            "id" => $pkt,
            "pick_up_courier" => "BBB",
            "delivery_courier" => "BBB",
            "seller_id" => $id,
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
            "status_packet" => $status
        ]);
    }
}
