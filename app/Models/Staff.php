<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'position', 'library_section_id', 'created_by'];

    public function issuedTransactionLogsTo()
    {
        return $this->hasMany(TransactionLog::class, 'issued_to');
    }

    public function issuedTransactionLogsBy()
    {
        return $this->hasMany(TransactionLog::class, 'issued_by');
    }
}