<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id','user_id','customer_name','customer_phone','customer_address','notes','status','subtotal','grand_total'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
