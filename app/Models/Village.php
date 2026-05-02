<?php
namespace App\Models;

use App\Models\Commune;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    protected $table = 'villages';

    protected $fillable = ['name', 'commune_id'];

    public function commune()
    {
        return $this->belongsTo(Commune::class);
    }
}