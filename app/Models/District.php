<?php
namespace App\Models;

use App\Models\Commune;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $table = 'districts';

    protected $fillable = ['name', 'city_province_id'];

    public function province()
    {
        return $this->belongsTo(CityProvince::class, 'city_province_id');
    }

    public function communes()
    {
        return $this->hasMany(Commune::class);
    }
}