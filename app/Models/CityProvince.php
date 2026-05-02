<?php
namespace App\Models;


use App\Models\District;
use Illuminate\Database\Eloquent\Model;


class CityProvince extends Model
{
    protected $table = 'city_provinces';

    protected $fillable = ['name', 'code'];

    public function districts()
    {
        return $this->hasMany(District::class);
    }
}