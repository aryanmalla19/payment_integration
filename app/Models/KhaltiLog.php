<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KhaltiLog extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'transaction_id',
        'total_amount',
        'status',
        'pidx',
        'fee',
        'refunded',
        'response',
    ];

    protected $casts = [
        'purchase_order_id' => 'string',
        'transaction_id' => 'string',
        'total_amount' => 'int',
        'status' => 'string',
        'pidx' => 'string',
        'fee' => 'int',
        'refunded' => 'bool',
        'response' => 'json',
    ];
}
