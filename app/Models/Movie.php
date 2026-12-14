<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'name', 
        'original_name',
        'image', 
        'year', 
        'rating', 
        'genre', 
        'duration', 
        'description', 
        'trailer_url', 
        'director', 
        'writer', 
        'age_limit',
        'cast',
        'is_awarded'
    ];

    protected $casts = [
        'is_awarded' => 'boolean',
    ];

    public function favoritedBy() {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function comments() { return $this->hasMany(Comment::class)->latest(); }

    public function actors()
    {
        return $this->belongsToMany(Actor::class);
    }

    public function likes()
    {
        return $this->hasMany(MovieLike::class);
    }

    public function isLikedByAuth()
    {
        return $this->likes()->where('user_id', auth()->id())->exists();
    }
}
