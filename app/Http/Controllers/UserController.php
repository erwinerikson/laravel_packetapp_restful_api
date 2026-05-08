<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller {

    use ApiResponse;
    
    public function register(UserRegisterRequest $request) {
        $data = $request->validated();

        if (User::where('username', $data['username'])->count() == 1) {
            throw new HttpResponseException($this->throwResponseMessage('The username already registered', 400));
        }

        $user = new User($data);
        $user->password = Hash::make($data['password']);
        $user->save();

        $datares = new UserResource($user);
        return $this->successResponse($datares, "Success", 201);
    }

    public function login(LoginRequest $request) {
        $data = $request->validated();

        $user = User::where('username', $data['username'])->first();
        if (empty($user) || !Hash::check($data['password'], $user->password)) {
            throw new HttpResponseException($this->throwResponseMessage('The username or password wrong', 400));
        }

        $user->token = Str::uuid()->toString();
        $user->save();

        $datares = new UserResource($user);
        return $this->successResponse($datares, "You have successfully logged in.");
    }

    public function get(Request $request) {

        $user = Auth::user();
        
        $datares = new UserResource($user);
        return $this->successResponse($datares, "Success");
    }

    public function update(UserUpdateRequest $request) {

        $data = $request->validated();
        $user = User::where('username', Auth::user()->username)->first();

        if (isset($data['name'])) {
            $user->name = $data['name'];
        }
        if (isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        if (isset($data['role'])) {
            $user->role = $data['role'];
        }

        $user->save();

        $datares = new UserResource($user);
        return $this->successResponse($datares, "Success");
    }

    public function logout(Request $request): JsonResponse {
        
        $user = User::where('username', Auth::user()->username)->first();
        $user->token = null;
        $user->save();

        return $this->successResponse(null, "You have successfully logged out.");
    }
}
