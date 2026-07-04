<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplyBatch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'supply_id',
        'batch_id',
        'quantity_received',
        'quantity_remaining',
        'expiration_date',
    ];

    protected $table = 'supply_batch';

    public function supply()
    {
        return $this->belongsTo(Supply::class, 'supply_id');
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'supply_batch_id');
    }
}