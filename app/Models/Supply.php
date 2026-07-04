<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supply extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category',
        'name',
        'brand_id',
        'unit_id',
        'description',
        'has_expiration_date',
        'created_by',
    ];

    protected $table = 'supply';

    public function category()
    {
        return $this->belongsTo(Category::class, 'category');
    }

    public function unit()
    {
        return $this->belongsTo(UnitMeasurement::class, 'unit_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function batches()
    {
        return $this->hasMany(SupplyBatch::class, 'supply_id');
    }
}