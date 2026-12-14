<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $movieId)
    {
        $request->validate([
            'content' => 'required|min:3',
            'parent_id' => 'nullable|exists:comments,id', // Güvenlik için bunu ekle
            'is_spoiler' => 'nullable|boolean' // Spoiler parametresi opsiyonel ve boolean olmalı
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'movie_id' => $movieId,
            'content'  => $request->input('content'),
            'parent_id' => $request->input('parent_id'), // Formdan gelen parent_id'yi buraya aktar
            'is_spoiler' => $request->has('is_spoiler') ? true : false // Checkbox işaretlendiyse true (1), işaretlenmediyse false (0) kaydeder
        ]);

        return back()->with('success', 'Yorumunuz eklendi!');
    }

    public function storeSeries(Request $request, $seriesId)
    {
        $request->validate([
            'content'    => 'required|min:3',
            'parent_id'  => 'nullable|exists:comments,id',
            'is_spoiler' => 'nullable|boolean'
        ]);

        Comment::create([
            'user_id'    => auth()->id(),
            'series_id'  => $seriesId,
            'content'    => $request->input('content'),
            'parent_id'  => $request->input('parent_id'),
            'is_spoiler' => $request->has('is_spoiler') ? true : false
        ]);

        return back()->with('success', 'Yorumunuz eklendi!');
    }

    public function like($commentId)
    {
        $user = auth()->user();
        
        // EĞER dislike varsa onu SİL (İkisi aynı anda olmasın diye)
        $user->dislikes()->detach($commentId);
        
        // Like'ı varsa siler, yoksa ekler
        $user->likes()->toggle($commentId);

        return response()->json([
            'status' => 'success',
            'isLiked' => $user->likes()->where('comment_id', $commentId)->exists(),
            'likeCount' => Comment::find($commentId)->likes()->count(),
            'dislikeCount' => Comment::find($commentId)->dislikes()->count(),
        ]);
    }

    public function dislike($commentId)
    {
        $user = auth()->user();
        
        // EĞER like varsa onu SİL
        $user->likes()->detach($commentId);
        
        // Dislike'ı toggle yap
        $user->dislikes()->toggle($commentId);

        return response()->json([
            'status' => 'success',
            'isDisliked' => $user->dislikes()->where('comment_id', $commentId)->exists(),
            'likeCount' => Comment::find($commentId)->likes()->count(),
            'dislikeCount' => Comment::find($commentId)->dislikes()->count(),
        ]);
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        // Güvenlik: Giriş yapan kişi yorumun sahibi mi?
        if ($comment->user_id !== auth()->id() && !auth()->user()->is_admin) {
            return back()->with('error', 'Bu yorumu silme yetkiniz yok!');
        }

        $comment->delete();

        return back()->with('success', 'Yorum başarıyla silindi.');
    }
}
