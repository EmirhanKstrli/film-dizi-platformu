<?php

use App\Models\Movie;
use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\SeriesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ActorController;

// Canlı arama için AJAX rotası
Route::get('/search-live', [MovieController::class, 'liveSearch'])->name('movies.liveSearch');

Route::get('/', function (Request $request) {

    // --------------------------------------------------------------------------
    // ÖDÜLLÜ FİLM & DİZİLER (SLIDER İÇİN VERİTABANINDAN ÇEKME)
    // --------------------------------------------------------------------------
    $awardedMovies = Movie::withCount('likes')
        ->where('is_awarded', true)
        ->get()
        ->map(function ($item) {
            $item->type = 'film';
            return $item;
        });

    $awardedSeries = Series::withCount('likes')
        ->where('is_awarded', true)
        ->get()
        ->map(function ($item) {
            $item->type = 'dizi';
            return $item;
        });

    // 15 adet karışık film/dizi
    $awardedFeatured = $awardedMovies->concat($awardedSeries)
        ->shuffle()
        ->take(15);
    // --------------------------------------------------------------------------

    $searchTerm = $request->query('query');

    if ($searchTerm) {
        // Türkçe karakterleri İngilizce karşılıklarıyla eşleştirmek için alternatif metin
        $searchNormalized = str_replace(
            ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç'],
            ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c'],
            $searchTerm
        );

        $movies = Movie::where(function ($query) use ($searchTerm, $searchNormalized) {
            $query->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('name', 'LIKE', "%{$searchNormalized}%")
                  ->orWhereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%'])
                  // ENTER'A BASILDIĞINDA ORİJİNAL İSİMDE DE ARAYAN KISIM 👇
                  ->orWhere('original_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('original_name', 'LIKE', "%{$searchNormalized}%")
                  ->orWhereRaw('LOWER(original_name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%']);
        })
        ->orderBy('id', 'desc') 
        ->paginate(25);

        $series = Series::where(function ($query) use ($searchTerm, $searchNormalized) {
            $query->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('name', 'LIKE', "%{$searchNormalized}%")
                  ->orWhereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%'])
                  ->orWhere('original_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('original_name', 'LIKE', "%{$searchNormalized}%")
                  ->orWhereRaw('LOWER(original_name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%']);
        })->orderBy('id', 'desc')->get();

        $title = "Arama Sonuçları: " . $searchTerm;
    } else {
        // Filmler (Son eklenen en başta)
        $movies = Movie::orderBy('id', 'desc')->paginate(25);
        // Diziler (Son eklenen en başta)
        $series = Series::orderBy('id', 'desc')->get();
        $title = "Son Eklenen Filmler";
    }

    return view('welcome', compact('movies', 'series', 'title', 'awardedFeatured'));
});

// SIRALA ROTASI (Film + Dizi)
Route::get('/sirala/{tip}', function (Request $request, $tip) {
    // 1. Tipe özel varsayılan yönler (Sıfırlandığında bunlar geçerli olur)
    $defaults = [
        'puan'      => 'desc', // Yüksekten düşüğe
        'begeni'    => 'desc', // En çok beğenilenden aza
        'yil'       => 'desc', // En yeniden eskiye
        'alfabetik' => 'asc',  // A-Z
    ];

    if (!array_key_exists($tip, $defaults)) {
        return redirect('/');
    }

    // 2. Kullanıcı Butona Basıp Yön Değiştirdiyse:
    if ($request->has('set_direction')) {
        $direction = $request->query('set_direction');
        session(['movie_order' => $direction]);
    } 
    // 3. Menüden Tıklandıysa (Yön sıfırla - Varsayılanı yükle):
    elseif ($request->has('reset')) {
        $direction = $defaults[$tip];
        session(['movie_order' => $direction]);
    } 
    // 4. Sayfalar arası geçişlerde mevcut session'ı koru:
    else {
        $direction = session('movie_order', $defaults[$tip]);
    }

    // 1. Film Sorgusu
    $movieQuery = Movie::query();
    // 2. Dizi Sorgusu
    $seriesQuery = Series::query();

    if ($tip == 'puan') {
        $movieQuery->orderBy('rating', $direction);
        $seriesQuery->orderBy('rating', $direction);
        $title = 'Puan Sıralaması';
    } elseif ($tip == 'yil') {
        $movieQuery->orderBy('year', $direction);
        $seriesQuery->orderBy('year', $direction);
        $title = 'Yıl Sıralaması';
    } elseif ($tip == 'begeni') {
        $movieQuery->withCount('likes')->orderBy('likes_count', $direction);
        $seriesQuery->withCount('likes')->orderBy('likes_count', $direction);
        $title = 'Beğeni Sıralaması';
    } elseif ($tip == 'alfabetik') {
        $movieQuery->orderBy('name', $direction);
        $seriesQuery->orderBy('name', $direction);
        $title = 'Alfabetik Sıralama';
    }

    $movies = $movieQuery->paginate(25, ['*'], 'movies_page');
    $series = $seriesQuery->paginate(25, ['*'], 'series_page');

    return view('welcome', compact('movies', 'series', 'title', 'tip', 'direction'));
});

// KATEGORİ ROTASI (Film + Dizi)
Route::get('/kategori/{genre}', function ($genre) {
    $movies = Movie::where('genre', 'LIKE', "%{$genre}%")->paginate(25, ['*'], 'movies_page');
    $series = Series::where('genre', 'LIKE', "%{$genre}%")->paginate(25, ['*'], 'series_page');
    return view('welcome', ['movies' => $movies, 'series' => $series, 'title' => $genre]);
});

// Film detay sayfasını gösteren rota
Route::get('/film/{id}', [MovieController::class, 'show'])->name('movie.show');
Route::get('/oyuncu/{id}', [ActorController::class, 'show'])->name('actor.show');

Route::middleware(['admin'])->group(function () {
    // Oyuncu havuzu arama rotası
    Route::get('/api/actors/search', [ActorController::class, 'search'])->name('actors.search');
    Route::delete('/api/actors/{id}', [ActorController::class, 'destroy'])->name('actors.destroy');
    // Film Rotaları
    Route::get('/ekle', [MovieController::class, 'create']);
    Route::post('/ekle', [MovieController::class, 'store']);
    Route::get('/film/duzenle/{id}', [MovieController::class, 'edit'])->name('movie.edit');
    Route::put('/film/guncelle/{id}', [MovieController::class, 'update'])->name('movie.update');
    Route::delete('/film/sil/{id}', [MovieController::class, 'destroy'])->name('movie.destroy');
    
    // DİZİ ROTALARI (YENİ)
    Route::get('/dizi-ekle', [SeriesController::class, 'create'])->name('series.create');
    Route::post('/dizi-ekle', [SeriesController::class, 'store'])->name('series.store');
    Route::get('/dizi/duzenle/{id}', [SeriesController::class, 'edit'])->name('series.edit');
    Route::put('/dizi/guncelle/{id}', [SeriesController::class, 'update'])->name('series.update');
    Route::delete('/dizi/sil/{id}', [SeriesController::class, 'destroy'])->name('series.destroy');
});

Route::get('/rastgele', [MovieController::class, 'random'])->name('movie.random');

Route::get('/login', function () {return view('login');});
Route::post('/login', [AuthController::class, 'login']); // Giriş formunun gideceği yer

Route::get('/register', function () { return view('register'); });
Route::post('/register', [AuthController::class, 'register']); // Kayıt formunun gideceği yer

Route::get('/logout', function() {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/')->with('success', 'Başarıyla çıkış yapıldı.');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::post('/favorite/{movie}', [FavoriteController::class, 'toggle'])->middleware('auth')->name('favorite.toggle');
Route::post('/favorite/series/{series}', [FavoriteController::class, 'toggleSeries'])->middleware('auth')->name('favorite.series.toggle');
Route::get('/listem', [FavoriteController::class, 'index'])->middleware('auth')->name('favorites.index');
Route::post('/listem/temizle', [FavoriteController::class, 'clearAll'])->middleware('auth')->name('favorites.clear');

Route::post('/movie/{id}/comment', [CommentController::class, 'store'])->middleware('auth')->name('comment.store');
Route::post('/dizi/{id}/comment', [CommentController::class, 'storeSeries'])->middleware('auth')->name('series.comment.store');

Route::post('/comment/{id}/like', [CommentController::class, 'like'])->name('comment.like')->middleware('auth');
Route::post('/comment/{id}/dislike', [CommentController::class, 'dislike'])->name('comment.dislike')->middleware('auth');

Route::delete('/comment/{id}', [CommentController::class, 'destroy'])->name('comment.destroy')->middleware('auth');

Route::post('/movie/{id}/like', [MovieController::class, 'toggleLike'])->name('movie.like')->middleware('auth');
Route::post('/dizi/{id}/like', [SeriesController::class, 'toggleLike'])->name('series.like')->middleware('auth');

// Dizi detay sayfasını gösteren rota
Route::get('/dizi/{id}', [SeriesController::class, 'show'])->name('series.show');

// Tüm Filmler Sayfası Robject
Route::get('/filmler', [MovieController::class, 'allMovies'])->name('movies.all');
// Tüm Diziler Sayfası Route
Route::get('/diziler', [MovieController::class, 'allSeries'])->name('series.all');