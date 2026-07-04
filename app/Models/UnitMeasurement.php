<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitMeasurement extends Model
{
    protected $table = 'unit_measurement';

    public $timestamps = false;

    protected $fillable = ['unit_measurement'];

    public function supplies()
    {
        return $this->hasMany(Supply::class, 'unit_id');
    }
}