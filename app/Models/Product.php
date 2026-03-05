<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id','name','category_id','price','stock_qty','description','image_url','is_active'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
