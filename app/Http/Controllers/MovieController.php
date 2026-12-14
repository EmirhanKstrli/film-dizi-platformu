<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\Movie;
use App\Models\Series;
use App\Models\MovieLike;

class MovieController extends Controller
{
    public function create() {
        return view('add-movie');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Resim doğrulaması
            'year' => 'required|numeric',
            'rating' => 'required|numeric',
            'cast' => 'nullable|string',
            'genre' => 'required',
            'age_limit' => 'nullable|string',
            'duration' => 'nullable|numeric',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Resme benzersiz bir isim verelim (Örn: 164294.jpg)
            $imageName = time() . '.' . $request->image->extension();
            
            // Resmi 'public/movies' klasörüne taşıyalım
            $request->image->move(public_path('movies'), $imageName);
            
            // Veritabanına kaydedilecek yolu hazırlayalım
            $data['image'] = '/movies/' . $imageName;
        }

        $data['is_awarded'] = $request->boolean('is_awarded');
        $data['trailer_url'] = $this->convertYoutube($request->trailer_url);

        $movie = Movie::create($data);
        \App\Http\Controllers\ActorController::syncFromCast($data['cast'] ?? null, $movie);

        return redirect('/')->with('success', 'Film başarıyla yüklendi!');
    }

    public function random()
    {
        $movieCount = Movie::count();
        $seriesCount = Series::count();
        $total = $movieCount + $seriesCount;

        if ($total === 0) {
            return redirect('/')->with('error', 'Henüz hiç film veya dizi eklenmemiş!');
        }

        // Tüm film ve diziler arasından eşit olasılıkla rastgele seçim yapar
        if (rand(1, $total) <= $movieCount) {
            $movie = Movie::inRandomOrder()->first();
            return redirect()->route('movie.show', $movie->id);
        }

        $series = Series::inRandomOrder()->first();
        return redirect()->route('series.show', $series->id);
    }

    public function show($id) {
        $movie = Movie::findOrFail($id); // Filmi bul, yoksa 404 ver

        $genres = array_values(array_filter(array_map('trim', explode(',', $movie->genre ?? ''))));

        $query = Movie::withCount('likes')
            ->where('id', '!=', $movie->id);

        if (!empty($genres)) {
            $query->where(function ($genreQuery) use ($genres) {
                foreach ($genres as $genre) {
                    $genreQuery->orWhere('genre', 'LIKE', '%' . $genre . '%');
                }
            });
        }

        $similarMovies = $query
            ->get()
            ->sortByDesc(function ($item) use ($genres) {
                $itemGenres = array_map('trim', explode(',', $item->genre ?? ''));
                return count(array_intersect($genres, $itemGenres));
            })
            ->take(5)
            ->values();

        return view('movie-detail', compact('movie', 'similarMovies'));
    }

    // Düzenleme formunu açar
    public function edit($id) {
        $movie = Movie::findOrFail($id);
        return view('edit-movie', compact('movie'));
    }

    // Formdan gelen verileri kaydeder
    public function update(Request $request, $id) {
        $movie = Movie::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'year' => 'required|numeric',
            'rating' => 'required|numeric',
            'cast' => 'nullable|string',
            'age_limit' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
        ]);

        // Resim dışındaki verileri hazırla
        $data = $request->except('image'); 

        if ($request->hasFile('image')) {
            // Yeni resim gelirse eskiyi dosyayı sil
            if (File::exists(public_path($movie->image))) {
                File::delete(public_path($movie->image));
            }
            // Yeni resmi yükle
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('movies'), $imageName);
            $data['image'] = '/movies/' . $imageName;
        }

        $data['is_awarded'] = $request->boolean('is_awarded');
        $data['trailer_url'] = $this->convertYoutube($request->trailer_url);

        $movie->update($data);
        \App\Http\Controllers\ActorController::syncFromCast($data['cast'] ?? null, $movie);

        return redirect()->route('movie.show', $movie->id)->with('success', 'Film başarıyla güncellendi!');
    }

    public function destroy($id) {
        $movie = Movie::findOrFail($id);

        // 1. Afiş dosyasını klasörden sil (public/movies/ klasöründeyse)
        if (File::exists(public_path($movie->image))) {
            File::delete(public_path($movie->image));
        }

        // 2. Veritabanından kaydı sil
        $movie->delete();

        return redirect('/')->with('success', 'Film başarıyla silindi.');
    }

    private function convertYoutube($url) {
        if (!$url) return null;
        return str_replace(['watch?v=', 'youtu.be/'], ['embed/', 'youtube.com/embed/'], $url);
    }

    public function toggleLike($movieId)
    {
        $like = MovieLike::where('user_id', auth()->id())
        ->where('movie_id', $movieId)
        ->first();

        if ($like) {
            $like->delete();
            $status = 'unliked';
        } else {
            MovieLike::create([
                'user_id' => auth()->id(),
                'movie_id' => $movieId
            ]);
            $status = 'liked';
        }

        return response()->json([
            'status' => $status,
            'likes_count' => MovieLike::where('movie_id', $movieId)->count()
        ]);
    }

    public function liveSearch(Request $request)
    {
        $searchTerm = $request->get('query');

        if (!$searchTerm) {
            return response()->json([]);
        }

        $searchNormalized = str_replace(
            ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç'],
            ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c'],
            $searchTerm
        );

        // 1. Filmler İçinde Ara
        $movies = Movie::where(function ($query) use ($searchTerm, $searchNormalized) {
            $query->where('name', 'LIKE', "%{$searchTerm}%")
                ->orWhere('name', 'LIKE', "%{$searchNormalized}%")
                ->orWhereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%'])
                // ORİJİNAL İSİM SORGULARI 👇
                ->orWhere('original_name', 'LIKE', "%{$searchTerm}%")
                ->orWhere('original_name', 'LIKE', "%{$searchNormalized}%")
                ->orWhereRaw('LOWER(original_name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%']);
        })
        ->select('id', 'name', 'original_name', 'image', 'year', 'rating')
        ->take(5)
        ->get();

        // 2. Diziler İçinde Ara
        $series = Series::where(function ($query) use ($searchTerm, $searchNormalized) {
            $query->where('name', 'LIKE', "%{$searchTerm}%")
                ->orWhere('name', 'LIKE', "%{$searchNormalized}%")
                ->orWhereRaw('LOWER(name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%'])
                ->orWhere('original_name', 'LIKE', "%{$searchTerm}%")
                ->orWhere('original_name', 'LIKE', "%{$searchNormalized}%")
                ->orWhereRaw('LOWER(original_name) LIKE ?', ['%' . mb_strtolower($searchTerm, 'UTF-8') . '%']);
        })
        ->select('id', 'name', 'original_name', 'image', 'year', 'end_year', 'rating', \DB::raw("'series' as type"))
        ->take(5)
        ->get();

        // 3. İki sonucu birleştir ve JS'e gönder
        $results = $movies->concat($series);

        return response()->json($results);
    }

    // Tüm Filmleri Listeleyen ve Sıralayan Metot
    public function allMovies(Request $request)
    {
        $query = Movie::query();
        $sort = $request->get('sort');

        switch ($sort) {
            case 'puan':
                $query->orderBy('rating', 'desc');
                break;
            case 'yil':
                $query->orderBy('year', 'desc');
                break;
            case 'begeni':
                // Movie modelinde likes() ilişkisi tanımlıysa withCount('likes') kullanır
                if (method_exists(Movie::class, 'likes')) {
                    $query->withCount('likes')->orderBy('likes_count', 'desc');
                } else {
                    $query->latest();
                }
                break;
            case 'alfabetik':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $movies = $query->paginate(20);
        $title = 'Tüm Filmler';

        return view('welcome', compact('movies', 'title'));
    }

    // Tüm Dizileri Listeleyen Metot
    // Tüm Dizileri Listeleyen ve Sıralayan Metot
    public function allSeries(Request $request)
    {
        $query = Series::query();
        $sort = $request->get('sort');

        switch ($sort) {
            case 'puan':
                $query->orderBy('rating', 'desc');
                break;
            case 'yil':
                $query->orderBy('year', 'desc');
                break;
            case 'begeni':
                if (method_exists(Series::class, 'likes')) {
                    $query->withCount('likes')->orderBy('likes_count', 'desc');
                } else {
                    $query->latest();
                }
                break;
            case 'alfabetik':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
                break;
        }

        $series = $query->paginate(20);
        $title = 'Tüm Diziler';

        return view('welcome', compact('series', 'title'));
    }
}
