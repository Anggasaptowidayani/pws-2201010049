<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    // GET /api/cities : daftar kota, 10 per halaman, urut berdasarkan code
    public function index()
    {
        return CityResource::collection(City::orderBy('code')->paginate(10));
    }

    // GET /api/provinces/{province}/cities : kota di satu provinsi
    public function byProvince(Province $province)
    {
        return CityResource::collection(
            $province->cities()->orderBy('code')->paginate(10)
        );
    }

    // GET /api/cities/{city} : detail kota + data province
    public function show(City $city)
    {
        $city->load('province');
        return new CityResource($city);
    }

    // POST /api/cities : tambah kota (201)
    public function store(CityRequest $request)
    {
        $city = City::create($request->validated());
        return (new CityResource($city))->response()->setStatusCode(201);
    }

    // PUT/PATCH /api/cities/{city} : ubah kota
    public function update(CityRequest $request, City $city)
    {
        $city->update($request->validated());
        return new CityResource($city);
    }

    // DELETE /api/cities/{city} : hapus kota (204)
    public function destroy(City $city)
    {
    
        abort_if($city->districts()->exists(), 409, 'City still has districts.');

        $city->delete();
        return response()->noContent();
    }
    public function restore(int $id)
    {
    // onlyTrashed(): hanya mencari data yang sudah dihapus; tidak ketemu = 404
    $city = City::onlyTrashed()->findOrFail($id);
    if ($city->province()->doesntExist()) {
        return response()->json(['message' => 'Province is deleted.'], 409);
    }

    $city->restore();

    return new CityResource($city->load('province'));
    }
}