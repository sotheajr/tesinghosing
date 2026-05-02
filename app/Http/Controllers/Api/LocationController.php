<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CityProvince;
use App\Models\District;
use App\Models\Commune;
use App\Models\Village;

class LocationController extends Controller
{
    public function provinces()
    {
        return response()->json(CityProvince::all());
    }

    public function districts($province_id)
    {
        return response()->json(
            District::where('city_province_id', $province_id)->get()
        );
    }

    public function communes($district_id)
    {
        return response()->json(
            Commune::where('district_id', $district_id)->get()
        );
    }

    public function villages($commune_id)
    {
        return response()->json(
            Village::where('commune_id', $commune_id)->get()
        );
    }
}