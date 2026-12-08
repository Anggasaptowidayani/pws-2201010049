<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'JABAR')->firstOrFail();

        $cities = [
            ['code' => '32.71', 'name' => 'Kota Bogor'],
            ['code' => '32.73', 'name' => 'Kota Bandung'],
            ['code' => '32.76', 'name' => 'Kota Depok'],
            ['code' => '32.77', 'name' => 'Kota Cimahi'],
        ];

        foreach ($cities as $city) {
            City::create($city + ['province_id' => $province->id]);
        }
    }
}