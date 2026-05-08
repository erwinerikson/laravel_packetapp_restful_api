<?php

namespace App\Http\Controllers;

use Illuminate\Http\Exceptions\HttpResponseException;
use App\Http\Requests\AreaCreateRequest;
use App\Http\Requests\AreaUpdateRequest;
use App\Http\Resources\AreaResource;
use App\Http\Resources\ApiResponse;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AreaController extends Controller {

    use ApiResponse; 
    
    public function create(AreaCreateRequest $request) {

        $data = $request->validated();
        $user = Auth::user();

        if (Area::where('area_code', $data['area_code'])->count() == 1) {
            throw new HttpResponseException($this->throwResponse('area_code', 'The area code already exists.', 400));
        }

        $area = new Area($data);
        $area->save();

        $datares = new AreaResource($area);
        return $this->successResponse($datares, "Success", 201);
    }

    public function get(string $area_code) {

        $area = Area::where('area_code', $area_code)->first();
        if (empty($area)) {
            throw new HttpResponseException($this->throwResponse('area_code', 'The area code not found.', 404));
        }
        
        $datares = new AreaResource($area);
        return $this->successResponse($datares, "Success");
    }

    public function update(string $area_code, AreaUpdateRequest $request) {

        $data = $request->validated();
        $area = Area::where('area_code', $area_code)->first();
        if (empty($area)) {
            throw new HttpResponseException($this->throwResponse('area_code', 'The area code not found.', 404));
        }

        $area->fill($data);
        $area->save();

        $datares = new AreaResource($area);
        return $this->successResponse($datares, "Success");
    }

    public function search(Request $request) {

        $page = $request->input('page', 1);
        $size = $request->input('size', 10);

        $areas = Area::query()
            ->when($request->input('area_code'), function ($query, $area_code) {
                $query->where('area_code', 'like', '%' . $area_code . '%');
            })
            ->when($request->input('region'), function ($query, $region) {
                $query->where('region', 'like', '%' . $region . '%');
            })
            ->paginate($size, ['*'], 'page', $page);

        return $this->searchResponse($areas, "Success");
    }

    public function delete(string $area_code) {
        
        $area = Area::where('area_code', $area_code)->first();
        if (empty($area)) {
            throw new HttpResponseException($this->throwResponse('area_code', 'The area code not found.', 404));
        }
        $area->delete();

        return $this->successResponse(null, "Area successfully deleted.");
    }
}
