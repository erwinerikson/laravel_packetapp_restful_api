<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourierAppUpdateRequest;
use App\Http\Requests\CourierAppUploadRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\LoginResource;
use App\Http\Resources\PacketResource;
use App\Http\Resources\UploadPacketResource;
use App\Models\Area;
use App\Models\Courier;
use App\Models\Packet;
use App\Models\Seller;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CourierAppController extends Controller {

    use ApiResponse;

    public function login(LoginRequest $request) {
        $data = $request->validated();

        $courier = Courier::where('username', $data['username'])->first();
        if (empty($courier) || !Hash::check($data['password'], $courier->password)) {
            throw new HttpResponseException($this->throwResponseMessage('The username or password wrong', 400));
        }

        $courier->token = Str::uuid()->toString();
        $courier->save();

        $datares = new LoginResource($courier);
        return $this->successResponse($datares, "You have successfully logged in.");
    }

    public function upload(CourierAppUploadRequest $request) {

        $data = $request->validated();

        if (!Courier::where('initial', $data['pick_up_courier'])->count() == 1) {
            throw new HttpResponseException($this->throwResponse('pick_up_courier', 'Courier not registered.', 400));
        }

        if (!empty($data['seller_id'])) {
            if (!Seller::where('id', $data['seller_id'])->count() == 1) {
                throw new HttpResponseException($this->throwResponse('seller_id', 'Seller not registered.', 400));
            }
        }

        if (!empty($data['packet_area_code'])) {
            if (!Area::where('area_code', $data['packet_area_code'])->count() == 1) {
                throw new HttpResponseException($this->throwResponse('packet_area_code', 'Area not registered.', 400));
            }
        }

        $imageName = date('YmdHis') . Str::uuid()->toString() . '.webp';
        $path = "images/".$imageName;
        $actualpath = "http://localhost:8000/$path";

        try {
            $image = $data['image'];
            file_put_contents(public_path('images/' . $imageName), base64_decode($image));
        } catch (\Throwable $th) {
            throw new HttpResponseException($this->throwResponseMessage('Failed to save image.', 500));
        }

        $lastId = Packet::orderBy('id', 'desc')->first();
        if (!$lastId) {
            $nextId = "PK0000000001";
        } else {
            $number = substr($lastId->id, 2); 
            $nextId = "PK" . sprintf("%010s", (int)$number + 1);
        }

        $packet = new Packet();
        $packet->id = $nextId;
        $packet->pick_up_courier = $data['pick_up_courier'];
        $packet->seller_id = !empty($data['seller_id']) ? $data['seller_id'] : 0;
        $packet->photo_packet_label = $actualpath;
        $packet->pick_up_date = Carbon::now()->format('Y-m-d H:i:s');
        $packet->price_packet = $data['price_packet'];
        $packet->shipping_cost = $data['shipping_cost'];
        $packet->is_paid_cash = !empty($data['is_paid_cash']) ? $data['is_paid_cash'] : 0;
        $packet->is_return_packet = !empty($data['is_return_packet']) ? $data['is_return_packet'] : 0;
        $packet->status_packet = 0;
        $packet->save();

        $datares = new UploadPacketResource($packet);
        return $this->successResponse($datares, "Success");
    }

    public function getPickUp() {

        $courier = Auth::user();

        $packet = Packet::where('pick_up_courier', $courier->initial)->where('status_packet', 0)->get();
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function getDelivery() {

        $courier = Auth::user();

        $packet = Packet::where('delivery_courier', $courier->initial)->where('status_packet', 1)->get();
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function getDelivered() {

        $courier = Auth::user();

        $packet1 = Packet::where('delivery_courier', $courier->initial)->where('status_packet', 2)->get();
        $packet2 = Packet::where('delivery_courier', $courier->initial)->where('status_packet', 3)->get();
        $packet = $packet1->merge($packet2)->unique('id');
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function getCancel() {

        $courier = Auth::user();

        $packet = Packet::where('pick_up_courier', $courier->initial)->where('status_packet', 4)->get();
        
        if ($packet->count() < 1) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }
        
        return $this->successResponse($packet, "Success");
    }

    public function updateDelivery(CourierAppUpdateRequest $request) {

        $data = $request->validated();
        $courier = Auth::user();

        if (!Courier::where('initial', $courier->initial)->count() == 1) {
            throw new HttpResponseException($this->throwResponse('initial', 'Courier not registered.', 400));
        }

        $packet = Packet::where('id', $data['id'])->where('pick_up_courier', $courier->initial)->where('status_packet', 0)->first();
        
        if (empty($packet)) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }

        $packet->delivery_courier = $courier->initial;
        $packet->delivery_date = Carbon::now()->format('Y-m-d H:i:s');
        $packet->status_packet = 1;
        
        $datares = new PacketResource($packet);
        return $this->successResponse($datares, "Success");
    }

    public function updateDelivered(CourierAppUpdateRequest $request) {

        $data = $request->validated();
        $courier = Auth::user();

        if (!Courier::where('initial', $courier->initial)->count() == 1) {
            throw new HttpResponseException($this->throwResponse('initial', 'Courier not registered.', 400));
        }

        $packet = Packet::where('id', $data['id'])->where('delivery_courier', $courier->initial)->where('status_packet', 1)->first();
        
        if (empty($packet)) {
            throw new HttpResponseException($this->throwResponseMessage('Packet not found.', 404));
        }

        $packet->delivered_date = Carbon::now()->format('Y-m-d H:i:s');
        $packet->status_packet = 2;
        
        $datares = new PacketResource($packet);
        return $this->successResponse($datares, "Success");
    }

    public function logout(Request $request): JsonResponse {
        
        $courier = Courier::where('username', Auth::user()->username)->first();
        $courier->token = null;
        $courier->save();

        return $this->successResponse(null, "You have successfully logged out.");
    }
}
