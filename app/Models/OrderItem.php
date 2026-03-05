<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id','order_id','product_id','product_name','unit_price','qty','line_total'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
