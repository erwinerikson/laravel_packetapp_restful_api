<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Tests\TestCase;

class UserTest extends TestCase {
    
    public function testRegisterFailed() {
        $this->withoutExceptionHandling();

        $this->post('/api/users', [
            'username' => '',
            'password' => '',
            'name' => 'Name',
            'role' => 'user'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'username' => [
                        "The username field is required."
                    ],
                    'password' => [
                        "The password field is required."
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testRegisterUsernameAlreadyExists() {

        $this->seed([UserSeeder::class]);
        $this->post('/api/users', [
            'username' => 'test',
            'password' => 'rahasia',
            'name' => 'Name',
            'role' => 'user'
        ])->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => 'The username already registered',
                'data' => NULL
            ]);
    }

    public function testRegisterSuccess() {

        $this->post('/api/users', [
            'username' => 'coba',
            'password' => 'rahasia',
            'name' => 'Name',
            'role' => 'user'
        ])->assertStatus(201)
            ->assertJson([
                'header' => [
                    'statusCode' => 201,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'username' => 'coba',
                    'name' => 'Name',
                    'role' => 'user'
                ]
            ]);
    }

    public function testLoginUsernameWrong() {

        $this->post('/api/users/login', [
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

        $this->seed([UserSeeder::class]);
        $this->post('/api/users/login', [
            'username' => 'test',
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

        $this->seed([UserSeeder::class]);
        $user = User::where('username', 'test')->first();
        $user->token = null;
        $user->save();
        self::assertNull($user->token);
        $this->post('/api/users/login', [
            'username' => 'test',
            'password' => 'test'
        ])->assertStatus(200);

        $user = User::where('username', 'test')->first();
        self::assertNotNull($user->token);
    }

    public function testGetUnauthorized() {

        $this->get('/api/users/current')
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

        $this->seed([UserSeeder::class]);
        $this->get('/api/users/current', [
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

    public function testGetSuccess() {

        $this->seed([UserSeeder::class]);
        $this->get('/api/users/current', [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'username' => 'test',
                    'name' => 'Test',
                    'role' => 'user',
                    'token' => 'test'
                ]
            ]);
    }

    public function testUpdateFailed() {

        $this->seed([UserSeeder::class]);    
        $this->patch('/api/users/current',
            [
                'role' => 'adminadminadminadminadminadminadminadmin'
            ],
            [ 'TOKEN_API_KEY' => 'test' ]
        )->assertStatus(400)
            ->assertJson([
                'header' => [
                    'statusCode' => 400,
                    'responseType' => 'application/json',
                ],
                'message' => [
                    'role' => [
                        'The role field must not be greater than 20 characters.'
                    ]
                ],
                'data' => NULL
            ]);
    }

    public function testUpdateNameSuccess() {

        $this->seed([UserSeeder::class]);
        $this->patch('/api/users/current',
            [
                'name' => 'New Test'
            ],
            [ 'TOKEN_API_KEY' => 'test' ]
        )->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'username' => 'test',
                    'name' => 'New Test',
                    'role' => 'user'
                ]
            ]);
    }

    public function testUpdatePasswordSuccess() {

        $this->seed([UserSeeder::class]);
        $oldUser = User::where('username', 'test')->first();
        $this->patch('/api/users/current',
            [
                'password' => 'tested'
            ],
            [ 'TOKEN_API_KEY' => 'test' ]
        )->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'username' => 'test',
                    'name' => 'Test',
                    'role' => 'user'
                ]
            ]);

        $newUser = User::where('username', 'test')->first();
        self::assertNotEquals($oldUser->password, $newUser->password);
    }

    public function testUpdateRuleSuccess() {

        $this->seed([UserSeeder::class]);
        $this->patch('/api/users/current',
            [
                'role' => 'admin'
            ],
            [ 'TOKEN_API_KEY' => 'test' ]
        )->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'Success',
                'data' => [
                    'username' => 'test',
                    'name' => 'Test',
                    'role' => 'admin'
                ]
            ]);
    }

    public function testLogoutFailed() {

        $this->seed([UserSeeder::class]);
        $this->delete(uri: '/api/users/logout', headers: [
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

        $this->seed([UserSeeder::class]);
        $this->delete(uri: '/api/users/logout', headers: [
            'TOKEN_API_KEY' => 'test'
        ])->assertStatus(200)
            ->assertJson([
                'header' => [
                    'statusCode' => 200,
                    'responseType' => 'application/json',
                ],
                'message' => 'You have successfully logged out.',
                'data' => NULL
            ]);

        $user = User::where('username', 'test')->first();
        self::assertNull($user->token);
    }
}
