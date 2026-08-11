<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artwork extends Model
{
    use HasFactory;

    protected $fillable = [
        'artist_id',
        'title',
        'description',
        'price',
        'commission_rate',
        'width',
        'height',
        'images', 
        'status', // Hada dyal l-Artist (available/sold)
        'admin_status', // 👈 Hada dyal l-Admin (pending/approved/rejected/suspended)
        'rejection_reason', // 👈 S-sabab 3lash l-Admin rfed t-tableau
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function artist()
    {
        return $this->belongsTo(User::class, 'artist_id');
    }
}