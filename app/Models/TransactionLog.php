<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionLog extends Model
{
    use SoftDeletes;

    protected $table = 'transaction_logs';

    protected $fillable = [
        'transaction_no',
        'supply_batch_id',
        'transaction_type',
        'quantity',
        'issued_to',
        'issued_by',
        'remarks',
        'created_by',
    ];

    public function supplyBatch()
    {
        return $this->belongsTo(SupplyBatch::class, 'supply_batch_id');
    }

    public function issuedToStaff()
    {
        return $this->belongsTo(Staff::class, 'issued_to');
    }

    public function issuedByStaff()
    {
        return $this->belongsTo(Staff::class, 'issued_by');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}