<?php

namespace Tests\Feature;

use App\Models\Courier;
use Database\Seeders\AreaSeeder;
use Database\Seeders\CourierSeeder;
use Database\Seeders\SearchCourierSeeder;
use Database\Seeders\UserSeeder;
use Tests\TestCase;

class CourierTest extends TestCase {
    /**
     * A basic feature test example.
     */
    public function testCreateFailed() {

        $this->seed([UserSeeder::class]);
        $this->post('/api/couriers', [
            'initial' => 'BBB',
            "username" => "courier",
            "password" => "test",
            "name" => "Courier",
            "address" => "Address",
            "phone" => "08122222222",
            "courier_area_code" => "AAB"
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'courier_area_code' => [
                        'The area code not registered.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateRequired() {

        $this->seed([UserSeeder::class]);
        $this->post('/api/couriers', [
            'initial' => '',
            "username" => "courier",
            "password" => "test",
            "name" => "Courier",
            "address" => "Address",
            "phone" => "08122222222",
            "courier_area_code" => "AAA"
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'initial' => [
                        'The initial field is required.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateDuplicate() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->post('/api/couriers', [
            'initial' => 'BBB',
            "username" => "courier",
            "password" => "test",
            "name" => "Courier",
            "address" => "Address",
            "phone" => "08122222222",
            "courier_area_code" => "AAA"
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'initial' => [
                        'The initial already exists.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateUnauthorized() {

        $this->seed([UserSeeder::class]);
        $this->post('/api/couriers', [
            'initial' => 'BBB',
            "username" => "courier",
            "password" => "test",
            "name" => "Courier",
            "address" => "Address",
            "phone" => "08122222222",
            "courier_area_code" => "AAA"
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
        $this->post('/api/couriers', [
            'initial' => 'BBB',
            "username" => "courier",
            "password" => "test",
            "name" => "Courier",
            "address" => "Address",
            "phone" => "08122222222",
            "courier_area_code" => "AAA"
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
                    "initial" => "BBB",
                    "username" => "courier",
                    "name" => "Courier",
                    "address" => "Address",
                    "phone" => "08122222222",
                    "courier_area_code" => "AAA",
                    "is_active" => 1
                ]
            ]);
    }

    public function testGetNotFound() {

        $this->seed([UserSeeder::class]);
        $this->get('/api/couriers/AAA', [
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

    public function testGetSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->get('/api/couriers/BBB', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'initial' => 'BBB',
                    'username' => 'courier',
                    'name' => 'Courier',
                    'address' => 'Address',
                    'phone' => '08122222222',
                    'courier_area_code' => 'AAA',
                    'is_active' => 1
                ]
            ]);
    }

    public function testUpdateNotFound() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->put('/api/couriers/AAA', [], [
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

    public function testUpdateSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->put('/api/couriers/BBB', [
            'name' => 'New Courier',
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
                    'initial' => 'BBB',
                    'username' => 'courier',
                    'name' => 'New Courier',
                    'address' => 'Address',
                    'phone' => '08122222222',
                    'courier_area_code' => 'AAA',
                    'is_active' => 1
                ]
            ]);
    }

    public function testSearchNotFound() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchCourierSeeder::class]);

        $response = $this->get('/api/couriers?initial=AA', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(0, count($response['data']));
        self::assertEquals(0, $response['total']);
    }

    public function testSearchByInitial() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchCourierSeeder::class]);

        $response = $this->get('/api/couriers?initial=B1', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(11, $response['total']);
    }

    public function testSearchByName() {
        
        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchCourierSeeder::class]);

        $response = $this->get('/api/couriers?name=Cour', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(20, $response['total']);
    }

    public function testSearcWithPage() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([SearchCourierSeeder::class]);

        $response = $this->get('/api/couriers?size=5&page=2', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200)
            ->json();

        self::assertEquals(5, count($response['data']));
        self::assertEquals(2, $response['current_page']);
        self::assertEquals(20, $response['total']);
    }

    public function testDeleteFailed() {

        $this->seed([UserSeeder::class]);
        $this->delete('/api/couriers/AAA', [], [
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

    public function testDeleteSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->seed([CourierSeeder::class]);
        $this->delete('/api/couriers/BBB', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Courier successfully deleted.',
                'data' => NULL
            ]);

        $courier = Courier::where('initial', 'BBB')->first();
        self::assertNull($courier);
    }
}
