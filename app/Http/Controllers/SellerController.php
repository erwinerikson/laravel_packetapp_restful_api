<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerCreateRequest;
use App\Http\Requests\SellerUpdateRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\SellerResource;
use App\Models\Area;
use App\Models\Courier;
use App\Models\Seller;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller {

    use ApiResponse;
    
    public function create(SellerCreateRequest $request) {

        $data = $request->validated();

        if (Seller::where('username', $data['username'])->count() == 1) {
            throw new HttpResponseException($this->throwResponse('username', 'The username already exists.', 400));
        }

        if (!empty($data['init_courier'])) {
            if (!Courier::where('initial', $data['init_courier'])->count() == 1) {
                throw new HttpResponseException($this->throwResponse('init_courier', 'The initial not registered.', 400));
            }
        }

        if (!empty($data['seller_area_code'])) {
            if (!Area::where('area_code', $data['seller_area_code'])->count() == 1) {
                throw new HttpResponseException($this->throwResponse('seller_area_code', 'The area code not registered.', 400));
            }
        }

        $seller = new Seller($data);
        $seller->password = Hash::make($data['password']);
        $seller->is_active = 1;
        $seller->save();

        $datares = new SellerResource($seller);
        return $this->successResponse($datares, "Success", 201);
    }

    public function get(string $id) {

        $seller = Seller::where('id', $id)->first();
        if (empty($seller)) {
            throw new HttpResponseException($this->throwResponse('id', 'Seller not found.', 404));
        }
        
        $datares = new SellerResource($seller);
        return $this->successResponse($datares, "Success");
    }

    public function update(int $id, SellerUpdateRequest $request) {

        $data = $request->validated();
        $seller = Seller::where('id', $id)->first();
        if (empty($seller)) {
            throw new HttpResponseException($this->throwResponse('id', 'Seller not found.', 404));
        }

        $seller->fill($data);
        $seller->save();

        $datares = new SellerResource($seller);
        return $this->successResponse($datares, "Success");
    }

    public function search(Request $request) {

        $page = $request->input('page', 1);
        $size = $request->input('size', 10);

        $sellers = Seller::query()
            ->when($request->input('init_courier'), function ($query, $init_courier) {
                $query->where('init_courier', 'like', '%' . $init_courier . '%');
            })
            ->when($request->input('name'), function ($query, $name) {
                $query->where('name', 'like', '%' . $name . '%');
            })
            ->when($request->input('address'), function ($query, $address) {
                $query->where('address', 'like', '%' . $address . '%');
            })
            ->when($request->input('phone'), function ($query, $phone) {
                $query->where('phone', 'like', '%' . $phone . '%');
            })
            ->when($request->input('bank_name'), function ($query, $bank_name) {
                $query->where('bank_name', 'like', '%' . $bank_name . '%');
            })
            ->when($request->input('bank_account'), function ($query, $bank_account) {
                $query->where('bank_account', 'like', '%' . $bank_account . '%');
            })
            ->when($request->input('account_holder_name'), function ($query, $account_holder_name) {
                $query->where('account_holder_name', 'like', '%' . $account_holder_name . '%');
            })
            ->when($request->input('seller_area_code'), function ($query, $seller_area_code) {
                $query->where('seller_area_code', 'like', '%' . $seller_area_code . '%');
            })
            ->when($request->input('is_active'), function ($query, $is_active) {
                $query->where('is_active', $is_active);
            })
            ->paginate($size, ['*'], 'page', $page);

        return $this->searchResponse($sellers, "Success");
    }

    public function delete(string $id) {
        
        $seller = Seller::where('id', $id)->first();
        if (empty($seller)) {
            throw new HttpResponseException($this->throwResponse('id', 'Seller not found.', 404));
        }
        $seller->delete();

        return $this->successResponse(null, "Seller successfully deleted.");
    }
}
