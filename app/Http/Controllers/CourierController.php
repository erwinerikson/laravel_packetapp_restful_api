<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourierCreateRequest;
use App\Http\Requests\CourierUpdateRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\CourierResource;
use App\Models\Area;
use App\Models\Courier;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CourierController extends Controller {

    use ApiResponse;

    public function create(CourierCreateRequest $request) {

        $data = $request->validated();

        if (Courier::where('initial', $data['initial'])->count() == 1) {
            throw new HttpResponseException($this->throwResponse('initial', 'The initial already exists.', 400));
        }

        if (Courier::where('username', $data['username'])->count() == 1) {
            throw new HttpResponseException($this->throwResponse('username', 'The username already exists.', 400));
        }

        if (!Area::where('area_code', $data['courier_area_code'])->count() == 1) {
            throw new HttpResponseException($this->throwResponse('courier_area_code', 'The area code not registered.', 400));
        }

        $courier = new Courier($data);
        $courier->password = Hash::make($data['password']);
        $courier->initial = $data['initial'];
        $courier->is_active = 1;
        $courier->save();

        $datares = new CourierResource($courier);
        return $this->successResponse($datares, "Success", 201);
    }

    public function get(string $initial) {

        $courier = Courier::where('initial', $initial)->first();
        if (empty($courier)) {
            throw new HttpResponseException($this->throwResponse('initial', 'The initial not found.', 404));
        }
        
        $datares = new CourierResource($courier);
        return $this->successResponse($datares, "Success");
    }

    public function update(string $initial, CourierUpdateRequest $request) {

        $data = $request->validated();
        $courier = Courier::where('initial', $initial)->first();
        if (empty($courier)) {
            throw new HttpResponseException($this->throwResponse('initial', 'The initial not found.', 404));
        }

        $courier->fill($data);
        $courier->save();

        $datares = new CourierResource($courier);
        return $this->successResponse($datares, "Success");
    }

    public function search(Request $request) {

        $page = $request->input('page', 1);
        $size = $request->input('size', 10);

        $couriers = Courier::query()
            ->when($request->input('initial'), function ($query, $initial) {
                $query->where('initial', 'like', '%' . $initial . '%');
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
            ->when($request->input('courier_area_code'), function ($query, $courier_area_code) {
                $query->where('courier_area_code', 'like', '%' . $courier_area_code . '%');
            })
            ->when($request->input('is_active'), function ($query, $is_active) {
                $query->where('is_active', $is_active);
            })
            ->paginate($size, ['*'], 'page', $page);

        return $this->searchResponse($couriers, "Success");
    }

    public function delete(string $initial) {
        
        $couriers = Courier::where('initial', $initial)->first();
        if (empty($couriers)) {
            throw new HttpResponseException($this->throwResponse('initial', 'The initial not found.', 404));
        }
        $couriers->delete();

        return $this->successResponse(null, "Courier successfully deleted.");
    }
}
