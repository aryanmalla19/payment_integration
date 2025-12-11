<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EsewaLog extends Model
{
    protected $fillable = [
        'product_code',
        'transaction_uuid',
        'total_amount',
        'status',
        'ref_id',
        'response',
    ];

    protected $casts = [
        'product_code' => 'string',
        'transaction_uuid' => 'string',
        'total_amount' => 'float',
        'status' => 'string',
        'ref_id' => 'string',
        'response' => 'json',
    ];
}
