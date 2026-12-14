<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MovieLike extends Model
{
    use HasFactory;

    // Toplu atamaya izin verdiğimiz alanlar (series_id eklendi)
    protected $fillable = ['user_id', 'movie_id', 'series_id'];

    // Beğeninin hangi filme ait olduğu ilişkisi
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    // Beğeninin hangi diziye ait olduğu ilişkisi (YENİ)
    public function series()
    {
        return $this->belongsTo(Series::class);
    }

    // Beğeninin hangi kullanıcıya ait olduğu ilişkisi
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}