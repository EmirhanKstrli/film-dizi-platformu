<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Series;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Favori Filmler
        $movies = $user->favorites()
            ->withPivot('created_at')
            ->orderBy('favorites.created_at', 'desc')
            ->paginate(12, ['*'], 'movies_page');

        // Favori Diziler
        $series = $user->favoriteSeries()
            ->withPivot('created_at')
            ->orderBy('favorites.created_at', 'desc')
            ->paginate(12, ['*'], 'series_page');

        $title = "İzleme Listem";

        return view('welcome', compact('movies', 'series', 'title'));
    }

    public function toggle(Movie $movie)
    {
        $user = Auth::user();
        
        // Eğer zaten ekliyse çıkar, değilse ekle (toggle)
        $user->favorites()->toggle($movie->id);

        return back()->with('success', 'Listeniz güncellendi!');
    }
    
    public function toggleSeries($seriesId)
    {
        $user = Auth::user();
        $series = Series::findOrFail($seriesId);

        // Dizi toggle (ekli ise çıkarır, değilse ekler)
        $user->favoriteSeries()->toggle($series->id);

        return back()->with('success', 'Listeniz güncellendi!');
    }

    public function clearAll(Request $request)
    {
        $userId = auth()->id();
        $type = $request->input('type');

        if ($type === 'movies') {
            DB::table('favorites')
                ->where('user_id', $userId)
                ->whereNotNull('movie_id')
                ->delete();

            return back()->with('success', 'İzleme listenizdeki tüm filmler temizlendi!');
        }

        if ($type === 'series') {
            DB::table('favorites')
                ->where('user_id', $userId)
                ->whereNotNull('series_id')
                ->delete();

            return back()->with('success', 'İzleme listenizdeki tüm diziler temizlendi!');
        }

        DB::table('favorites')
            ->where('user_id', $userId)
            ->delete();

        return back()->with('success', 'İzleme listeniz tamamen temizlendi!');
    }
}
