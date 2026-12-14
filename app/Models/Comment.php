<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // Formdan gelen verilerin veritabanına yazılmasına izin verilen sütunlar
    // Spoiler durumunu kaydedebilmek için 'is_spoiler' alanını buraya ekledik
    protected $fillable = ['user_id', 'movie_id', 'series_id', 'content', 'parent_id', 'is_spoiler'];

    // Yorumun sahibi olan kullanıcı
    public function user() { 
        return $this->belongsTo(User::class); 
    }

    // Yorumun yapıldığı film
    public function movie() 
    { 
        return $this->belongsTo(Movie::class); 
    }

    public function series()
    {
        return $this->belongsTo(Series::class);
    }

    // Beğeniler (Many-to-Many)
    public function likes() {
        return $this->belongsToMany(User::class, 'comment_likes');
    }

    // Beğenmemeler (Many-to-Many)
    public function dislikes() {
        return $this->belongsToMany(User::class, 'comment_dislikes');
    }

    // Bu yorumun altındaki cevaplar
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    // Bu bir cevapsa, bağlı olduğu ana yorum
    public function parent()
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }
}