<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'product_id',
        'artwork_id', // 👈 ZIDHA ILA MAKANTSH
        'item_type',  // 👈 ZIDHA ILA MAKANTSH
        'customer_name',
        'phone',
        'city',
        'address',
        'quantity',
        'status',
        'width',
        'height',
        'custom_image',  
        'custom_price',  
        'frame_type'     // 👈 Zidna l'Cadre hna
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    // Zid had l-function
    // Zid had l-function f l-model Order
    public function artwork()
    {
        return $this->belongsTo(Artwork::class, 'artwork_id');
    }
    // L-3alaqa: L-Order tqder t-koun 3ndha Flash Sale we7da
    public function flashSale()
    {
        return $this->hasOne(FlashSale::class);
    }
}
