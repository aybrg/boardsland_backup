<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // K-t-qbel ghir name daba
    protected $fillable = ['name']; 

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}