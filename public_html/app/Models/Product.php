<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'image',
        'category_id',
        'base_width',   
        'base_height',  
        'mockup_image'  // 👈 🚨 Zidna hadi hna bash t-tsjel f l'Base de données!
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}