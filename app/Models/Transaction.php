<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'invoice', 'total_amount', 'total_modal',
        'profit', 'transaction_date', 'note'
    ];

    protected $casts = [
        'transaction_date' => 'date',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}