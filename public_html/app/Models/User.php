<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    // 🛡️ L-Champs li 3adyin w ma fihom 7ta khatar (Safe Fields)
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',          // 👈 Zid hadi
        'role',           // 👈 Zid hadi bash y-qbel y-tsajjel 'artist'
        'artist_status',  // 👈 Zid hadi bash y-tla3 lik f 'pending'
    ];

    // Password ديما خصو يتخبا ف API
    protected $hidden = [
        'password',
    ];

    // L-User 3ndo profile wa7ed dyal l-Artist
    public function artistProfile()
    {
        return $this->hasOne(ArtistProfile::class);
    }

    // L-User (Artist) y-qdar y-koun 3ndo bzaf dyal l-Artworks
    public function artworks()
    {
        return $this->hasMany(Artwork::class, 'artist_id');
    }
}