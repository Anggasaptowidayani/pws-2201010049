<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistrictRequest;
use App\Http\Resources\DistrictResource;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    // GET /api/districts
    public function index()
    {
        return DistrictResource::collection(
            District::orderBy('code')->paginate(10)
        );
    }

    // GET /api/cities/{city}/districts
    public function byCity(City $city)
    {
        return DistrictResource::collection(
            $city->districts()->orderBy('code')->paginate(10)
        );
    }

    // GET /api/districts/{district}
    public function show(District $district)
    {
        $district->load('city');
        return new DistrictResource($district);
    }

    // POST /api/districts
    public function store(DistrictRequest $request)
    {
        $district = District::create($request->validated());

        return (new DistrictResource($district))
            ->response()
            ->setStatusCode(201);
    }

    // PUT/PATCH /api/districts/{district}
    public function update(DistrictRequest $request, District $district)
    {
        $district->update($request->validated());
        return new DistrictResource($district);
    }

    // DELETE /api/districts/{district}
    public function destroy(District $district)
    {
        $district->delete();
        return response()->noContent(); // 204
    }
    public function restore(int $id)
    {
    $district = District::onlyTrashed()->findOrFail($id);

    // city() otomatis mengabaikan kota yang terhapus
    if ($district->city()->doesntExist()) {
        return response()->json(['message' => 'City is deleted.'], 409);
    }

    $district->restore();

    return new DistrictResource($district->load('city'));
    }
}