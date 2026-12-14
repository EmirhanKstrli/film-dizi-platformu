<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'is_admin', // <-- EKLENDİ (Mass assignment için gerekli)
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean', // <-- EKLENDİ (Veritabanından 1/0 gelse bile true/false yapar)
        ];
    }

    // Admin kontrolü için pratik metod
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function favorites() {
        return $this->belongsToMany(Movie::class, 'favorites')->withTimestamps();
    }

    // YENİ EKLENEN: Favori diziler ilişkisi
    public function favoriteSeries() {
        return $this->belongsToMany(Series::class, 'favorites', 'user_id', 'series_id')->withTimestamps();
    }

    public function comments() { return $this->hasMany(Comment::class); }

    public function likes() {
        return $this->belongsToMany(Comment::class, 'comment_likes');
    }

    public function dislikes() {
        return $this->belongsToMany(Comment::class, 'comment_dislikes');
    }
}
