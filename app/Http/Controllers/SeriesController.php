<?php

namespace App\Http\Controllers;

use App\Models\Series;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\MovieLike;

class SeriesController extends Controller
{
    // Dizi ekleme formunu gösterir
    public function create()
    {
        return view('add-series');
    }

    // Formdan gelen verileri veritabanına kaydeder
    public function store(Request $request)
    {
        // 1. Durum Kontrolü (Devam Ediyor iken bitiş yılı girilmesini engelle)
        if (trim($request->input('status')) === 'Devam Ediyor' && !empty($request->input('end_year'))) {
            return back()->withInput()->with('error', 'Dizi durumu "Devam Ediyor" iken Bitiş Yılı girilemez!');
        }

        // 2. Standart Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'original_name' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'season_count' => 'required|integer|min:1',
            'episode_count' => 'nullable|integer|min:1',
            'year' => 'required|integer',
            'end_year' => 'nullable|integer|gte:year',
            'rating' => 'required|numeric|between:0,10',
            'age_limit' => 'nullable|string',
            'status' => 'required|string',
            'creator' => 'nullable|string|max:255',
            'cast' => 'nullable|string',
            'genre' => 'required|string',
            'trailer_url' => 'nullable|url',
            'description' => 'nullable|string',
        ]);

        $data = $request->all();

        // 3. Afiş Resmini Yükleme
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('series'), $imageName);
            $data['image'] = '/series/' . $imageName;
        }

        $data['is_awarded'] = $request->boolean('is_awarded');
        $data['trailer_url'] = $this->convertYoutube($request->trailer_url);

        // 4. Veritabanına Kayıt ve Oyuncu Havuzu Senkronizasyonu
        $series = Series::create($data);
        \App\Http\Controllers\ActorController::syncFromCast($data['cast'] ?? null, $series);

        // 5. Yönlendirme
        return redirect('/')->with('success', 'Dizi başarıyla eklendi!');
    }

    // Dizi Detay Sayfası
    public function show($id)
    {
        $series = Series::findOrFail($id);

        $genres = array_values(array_filter(array_map('trim', explode(',', $series->genre ?? ''))));

        $query = Series::withCount('likes')
            ->where('id', '!=', $series->id);

        if (!empty($genres)) {
            $query->where(function ($genreQuery) use ($genres) {
                foreach ($genres as $genre) {
                    $genreQuery->orWhere('genre', 'LIKE', '%' . $genre . '%');
                }
            });
        }

        $similarSeries = $query
            ->get()
            ->sortByDesc(function ($item) use ($genres) {
                $itemGenres = array_map('trim', explode(',', $item->genre ?? ''));
                return count(array_intersect($genres, $itemGenres));
            })
            ->take(5)
            ->values();

        return view('series-detail', compact('series', 'similarSeries'));
    }

    // Dizi Düzenleme Formunu Gösterir
    public function edit($id)
    {
        $series = Series::findOrFail($id);
        return view('edit-series', compact('series'));
    }

    // Dizi Güncelleme İşlemini Gerçekleştirir
    public function update(Request $request, $id)
    {
        // 1. Durum Kontrolü (Devam Ediyor iken bitiş yılı girilmesini engelle)
        if (trim($request->input('status')) === 'Devam Ediyor' && !empty($request->input('end_year'))) {
            return back()->withInput()->with('error', 'Dizi durumu "Devam Ediyor" iken Bitiş Yılı girilemez!');
        }

        $series = Series::findOrFail($id);

        // 2. Standart Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'original_name' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'season_count' => 'required|integer|min:1',
            'episode_count' => 'nullable|integer|min:1',
            'year' => 'required|integer',
            'end_year' => 'nullable|integer|gte:year',
            'rating' => 'required|numeric|between:0,10',
            'age_limit' => 'nullable|string',
            'status' => 'required|string',
            'creator' => 'nullable|string|max:255',
            'cast' => 'nullable|string',
            'genre' => 'required|string',
            'trailer_url' => 'nullable|url',
            'description' => 'nullable|string',
        ]);

        // 3. Afiş Resmini Yükleme ve Varsa Eski Resmi Silme
        if ($request->hasFile('image')) {
            if ($series->image && File::exists(public_path($series->image))) {
                File::delete(public_path($series->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('series'), $imageName);
            $validated['image'] = '/series/' . $imageName;
        }

        $validated['is_awarded'] = $request->boolean('is_awarded');
        $validated['trailer_url'] = $this->convertYoutube($request->trailer_url);

        // 4. Veritabanını Güncelle ve Oyuncu Havuzu Senkronizasyonu
        $series->update($validated);
        \App\Http\Controllers\ActorController::syncFromCast($validated['cast'] ?? null, $series);

        // 5. Yönlendirme
        return redirect()->route('series.show', $series->id)->with('success', 'Dizi bilgileri başarıyla güncellendi!');
    }

    public function destroy($id)
    {
        $series = Series::findOrFail($id);

        // Eğer diziye ait bir kapak resmi varsa sunucudan sil
        if ($series->image && File::exists(public_path($series->image))) {
            File::delete(public_path($series->image));
        }

        // Veritabanından kaydı sil
        $series->delete();

        // Anasayfaya yönlendirip sağ üstte kırmızı alert bildirimini göster
        return redirect('/')->with('success', 'Dizi başarıyla silindi!');
    }

    // Dizi Beğeni Ekleme / Kaldırma İşlemi (AJAX)
    public function toggleLike($seriesId)
    {
        $like = MovieLike::where('user_id', auth()->id())
            ->where('series_id', $seriesId)
            ->first();

        if ($like) {
            $like->delete();
            $status = 'unliked';
        } else {
            MovieLike::create([
                'user_id' => auth()->id(),
                'series_id' => $seriesId
            ]);
            $status = 'liked';
        }

        return response()->json([
            'status' => $status,
            'likes_count' => MovieLike::where('series_id', $seriesId)->count()
        ]);
    }

    private function convertYoutube($url)
    {
        if (!$url) return null;
        return str_replace(['watch?v=', 'youtu.be/'], ['embed/', 'youtube.com/embed/'], $url);
    }
}