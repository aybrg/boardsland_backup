<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtistProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'rib',
        'portfolio_images',
        'portfolio_link', 
        'instagram_handle',
        'is_featured', // 👈 ZIDNAHA HNA
        'balance',     // 👈 ZIDNAHA HNA (Sh7al l-flouss dyalo)
        'badges', 
        'commission_rate',     // 👈 ZIDNAHA HNA (Matalan: Verified, Bestseller)
    ];

    protected $casts = [
        'portfolio_images' => 'array',
        'badges' => 'array', // 👈 Bash y-wlli Array dbsse7 f React
        'is_featured' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}