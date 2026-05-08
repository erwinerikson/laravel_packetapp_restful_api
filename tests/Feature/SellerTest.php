<?php

namespace Tests\Feature;

use App\Models\Seller;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CourierSeeder;
use Database\Seeders\SearchSellerSeeder;
use Database\Seeders\SellerSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SellerTest extends TestCase {
    /**
     * A basic feature test example.
     */
    public function testCreateDuplicate() {

        $this->seed([UserSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->post('/api/sellers', [
            "init_courier" => "BBB",
            "username" => "seller",
            "password" => Hash::make("test"),
            "name" => "Seller",
            "address" => "Address",
            "phone" => "0812345678",
            "seller_area_code" => "AAA",
            "is_active" => 1
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'username' => [
                        'The username already exists.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateInitialNotRegistered() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->post('/api/sellers', [
            "init_courier" => "BBC",
            "username" => "newseller",
            "password" => Hash::make("test"),
            "name" => "Seller",
            "address" => "Address",
            "phone" => "0812345678",
            "seller_area_code" => "AAA",
            "is_active" => 1
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'init_courier' => [
                        'The initial not registered.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateAreaNotRegistered() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->post('/api/sellers', [
            "init_courier" => "BBB",
            "username" => "newseller",
            "password" => Hash::make("test"),
            "name" => "Seller",
            "address" => "Address",
            "phone" => "0812345678",
            "seller_area_code" => "AAB",
            "is_active" => 1
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'seller_area_code' => [
                        'The area code not registered.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateUnauthorized() {

        $this->seed([UserSeeder::class]);
        $this->post('/api/sellers', [
            "init_courier" => "BBB",
            "username" => "newseller",
            "password" => Hash::make("test"),
            "name" => "Seller",
            "address" => "Address",
            "phone" => "0812345678",
            "seller_area_code" => "AAA",
            "is_active" => 1
        ], [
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

    public function testCreateSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $this->post('/api/sellers', [
            "init_courier" => "BBB",
            "username" => "newseller",
            "password" => Hash::make("test"),
            "name" => "Seller",
            "address" => "Address",
            "phone" => "0812345678",
            "seller_area_code" => "AAA"
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(201)
            ->assertJson([
                'header' => [
                    'statusCode' => 201,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'init_courier' => 'BBB',
                    'username' => 'newseller',
                    'name' => 'Seller',
                    'address' => 'Address',
                    'phone' => '0812345678',
                    'bank_name' => NULL,
                    'bank_account' => NULL,
                    'account_holder_name' => NULL,
                    'seller_area_code' => 'AAA',
                    'is_active' => 1
                ]
            ]);
    }

    public function testGetNotFound() {

        $this->seed([UserSeeder::class]);
        $this->get('/api/sellers/25', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'id' => [
                        'Seller not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testGetSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->get('/api/sellers/' . $seller->id, [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'init_courier' => 'BBB',
                    'username' => 'seller',
                    'name' => 'Seller',
                    'address' => 'Address',
                    'phone' => '0812345678',
                    'bank_name' => NULL,
                    'bank_account' => NULL,
                    'account_holder_name' => NULL,
                    'seller_area_code' => 'AAA',
                    'is_active' => 1
                ]
            ]);
    }

    public function testUpdateNotFound() {

        $this->seed([UserSeeder::class]);
        $this->put('/api/sellers/12', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'id' => [
                        'Seller not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testUpdateSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->put('/api/sellers/' . $seller->id, [
            'name' => 'New Seller',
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
                    'init_courier' => 'BBB',
                    'username' => 'seller',
                    'name' => 'New Seller',
                    'address' => 'Address',
                    'phone' => '0812345678',
                    'bank_name' => NULL,
                    'bank_account' => NULL,
                    'account_holder_name' => NULL,
                    'seller_area_code' => 'AAA',
                    'is_active' => 1
                ]
            ]);
    }

    public function testSearchNotFound() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchSellerSeeder::class]);

        $response = $this->get('/api/sellers?init_courier=AA', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(0, count($response['data']));
        self::assertEquals(0, $response['total']);
    }

    public function testSearchByInitCourier() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchSellerSeeder::class]);

        $response = $this->get('/api/sellers?init_courier=BB', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(20, $response['total']);
    }

    public function testSearchByName() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchSellerSeeder::class]);

        $response = $this->get('/api/sellers?name=Sell', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(20, $response['total']);
    }

    public function testSearcWithPage() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchSellerSeeder::class]);

        $response = $this->get('/api/sellers?size=5&page=2', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200)
            ->json();

        self::assertEquals(5, count($response['data']));
        self::assertEquals(2, $response['current_page']);
        self::assertEquals(20, $response['total']);
    }

    public function testDeleteFailed() {
        $this->withoutExceptionHandling();

        $this->seed([UserSeeder::class]);
        $this->delete('/api/sellers/12', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'id' => [
                        'Seller not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testDeleteSuccess() {

        $this->withoutExceptionHandling();

        $this->seed([UserSeeder::class]);
        $this->seed([SellerSeeder::class]);
        $seller = Seller::where('username', 'seller')->first();
        $this->delete('/api/sellers/' . $seller->id, [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Seller successfully deleted.',
                'data' => NULL
            ]);

        $seller = Seller::where('id', $seller->id)->first();
        self::assertNull($seller);
    }
}
