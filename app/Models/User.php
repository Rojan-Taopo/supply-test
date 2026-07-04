<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'user';

    public $timestamps = false;

    protected $fillable = ['email'];

    public function createdSupplies()
    {
        return $this->hasMany(Supply::class, 'created_by');
    }

    public function createdTransactionLogs()
    {
        return $this->hasMany(TransactionLog::class, 'created_by');
    }
}