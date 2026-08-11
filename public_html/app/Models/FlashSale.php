<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'discounted_price',
        'is_published',
    ];

    // L-3alaqa: Had l-Flash sale tab3a l-wa7d L-Order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}