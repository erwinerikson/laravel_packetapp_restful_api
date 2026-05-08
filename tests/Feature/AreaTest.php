<?php

namespace Tests\Feature;

use App\Models\Area;
use Database\Seeders\AreaSeeder;
use Database\Seeders\SearchAreaSeeder;
use Database\Seeders\UserSeeder;
use Tests\TestCase;

class AreaTest extends TestCase {

    public function testCreateFailed() {

        $this->seed([UserSeeder::class]);
        $this->post('/api/areas', [
            'area_code' => '',
            'region' => 'region'
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'area_code' => [
                        'The area code field is required.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateDuplicate() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->post('/api/areas', [
            'area_code' => 'AAA',
            'region' => 'region'
        ], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'area_code' => [
                        'The area code already exists.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testCreateUnauthorized() {

        $this->seed([UserSeeder::class]);
        $response = $this->post('/api/areas', [
            'area_code' => 'AAA',
            'region' => 'region'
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
        $this->post('/api/areas', [
            'area_code' => 'AAA',
            'region' => 'region'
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
                    'area_code' => 'AAA',
                    'region' => 'region'
                ]
            ]);
    }

    public function testGetNotFound() {

        $this->seed([UserSeeder::class]);
        $this->get('/api/areas/AAA', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'area_code' => [
                        'The area code not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testGetSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->get('/api/areas/AAA', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'area_code' => 'AAA',
                    'region' => 'region'
                ]
            ]);
    }

    public function testUpdateFailed() {

        $this->seed([UserSeeder::class]);
        $this->put('/api/areas/AAA', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'region' => [
                        'The region field is required.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testUpdateSuccess() {

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->put('/api/areas/AAA', [
            'region' => 'new region'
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
                    'area_code' => 'AAA',
                    'region' => 'new region'
                ]
            ]);
    }

    public function testSearcNotFound() {
        
        $this->seed([UserSeeder::class]);
        $this->seed(SearchAreaSeeder::class);

        $response = $this->get('/api/areas?area_code=BB', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(0, count($response['data']));
        self::assertEquals(0, $response['total']);
    }

    public function testSearcByAreaCode() {
        
        $this->seed([UserSeeder::class]);
        $this->seed(SearchAreaSeeder::class);

        $response = $this->get('/api/areas?area_code=A1', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(11, $response['total']);
    }

    public function testSearcByRegion() {

        $this->seed([UserSeeder::class]);
        $this->seed(SearchAreaSeeder::class);

        $response = $this->get('/api/areas?region=region1', [
            'TOKEN_API_KEY' => 'test'
        ])
            ->assertStatus(200);

        self::assertEquals(10, count($response['data']));
        self::assertEquals(11, $response['total']);
    }

    public function testSearcWithPage() {

        $this->seed([UserSeeder::class]);
        $this->seed(SearchAreaSeeder::class);

        $response = $this->get('/api/areas?size=5&page=2', [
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
        $this->delete('/api/areas/AAA', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(404)
            ->assertJson([
                'header' => [
                    'statusCode' => 404,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'area_code' => [
                        'The area code not found.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testDeleteSuccess() {

        $this->withoutExceptionHandling();

        $this->seed([UserSeeder::class]);
        $this->seed([AreaSeeder::class]);
        $this->delete('/api/areas/AAA', [], [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Area successfully deleted.',
                'data' => NULL
            ]);

        $area = Area::where('area_code', 'AAA')->first();
        self::assertNull($area);
    }
}
