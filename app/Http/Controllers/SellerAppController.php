<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\LoginResource;
use App\Models\Packet;
use App\Models\Seller;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SellerAppController extends Controller {

    use ApiResponse;

    public function login(LoginRequest $request) {
        $data = $request->validated();

        $seller = Seller::where('username', $data['username'])->first();
        if (!$seller || !Hash::check($data['password'], $seller->password)) {
            throw new HttpResponseException($this->throwResponseMessage('The username or password wrong', 400));
        }

        $seller->token = Str::uuid()->toString();
        $seller->save();

        $datares = new LoginResource($seller);
        return $this->successResponse($datares, "You have successfully logged in.");
    }

    public function getPickUp() {

        $seller = Auth::user();
        $packet = Packet::where('seller_id', $seller->id)->where('status_packet', 0)->get();
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function getDelivery() {

        $seller = Auth::user();
        $packet = Packet::where('seller_id', $seller->id)->where('status_packet', 1)->get();
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function getDelivered() {

        $seller = Auth::user();
        $packet1 = Packet::where('seller_id', $seller->id)->where('status_packet', 2)->get();
        $packet2 = Packet::where('seller_id', $seller->id)->where('status_packet', 3)->get();
        $packet = $packet1->merge($packet2)->unique('id');
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function getCancel() {

        $seller = Auth::user();
        $packet = Packet::where('seller_id', $seller->id)->where('status_packet', 4)->get();
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function logout(Request $request): JsonResponse {
        
        $seller = Seller::where('username', Auth::user()->username)->first();
        $seller->token = null;
        $seller->save();

        return $this->successResponse(null, "You have successfully logged out.");
    }
}
