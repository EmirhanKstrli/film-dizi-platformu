<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Series extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'original_name',
        'image',
        'season_count',
        'episode_count',
        'year',
        'end_year',
        'rating',
        'age_limit',
        'status',
        'creator',
        'cast',
        'genre',
        'trailer_url',
        'description',
        'is_awarded'
    ];

    protected $casts = [
        'is_awarded' => 'boolean',
    ];

    public function comments() {
        return $this->hasMany(Comment::class)->latest();
    }
    
    public function actors()
    {
        return $this->belongsToMany(Actor::class);
    }

    /**
     * Dizinin beğenilerini getiren ilişki
     */
    public function likes()
    {
        return $this->hasMany(MovieLike::class, 'series_id');
    }

    /**
     * Oturum açmış kullanıcının bu diziyi beğenip beğenmediğini kontrol eder.
     */
    public function isLikedByAuth(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return $this->likes()->where('user_id', Auth::id())->exists();
    }

}
