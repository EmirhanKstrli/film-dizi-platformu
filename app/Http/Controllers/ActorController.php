<?php

namespace App\Http\Controllers;

use App\Models\Actor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActorController extends Controller
{
    public function search(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $actors = Actor::where('name', 'LIKE', '%' . $q . '%')
            ->orderByRaw('CASE WHEN name LIKE ? THEN 0 ELSE 1 END', [$q . '%'])
            ->orderBy('name')
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($actors);
    }

    public function destroy($id)
    {
        $actor = Actor::findOrFail($id);
        $actor->delete();

        return response()->json(['status' => 'deleted']);
    }

    public function show($id)
    {
        $actor = Actor::with([
            'movies' => fn($q) => $q->withCount('likes'),
            'series' => fn($q) => $q->withCount('likes'),
        ])->findOrFail($id);

        $movies = $actor->movies->map(function ($m) {
            $m->media_type = 'film';
            return $m;
        });

        $series = $actor->series->map(function ($s) {
            $s->media_type = 'dizi';
            return $s;
        });

        $credits = $movies->concat($series)->sortByDesc('year')->values();

        return view('actor-detail', compact('actor', 'credits'));
    }

    public static function syncFromCast(?string $cast, ?Model $content = null): void
    {
        if (!$cast) {
            if ($content && method_exists($content, 'actors')) {
                $content->actors()->sync([]);
            }
            return;
        }

        $toLowerTr = fn(string $text): string => mb_strtolower(
            str_replace(['I', 'İ'], ['ı', 'i'], $text),
            'UTF-8'
        );

        $toUpperTr = fn(string $text): string => mb_strtoupper(
            str_replace(['i', 'ı'], ['İ', 'I'], $text),
            'UTF-8'
        );

        $names = collect(explode(',', $cast))
            ->map(function ($name) use ($toLowerTr, $toUpperTr) {
                $cleaned = preg_replace('/\s+/', ' ', trim($name));
                if ($cleaned === '') {
                    return null;
                }

                $words = explode(' ', $cleaned);

                return collect($words)->map(function ($word) use ($toLowerTr, $toUpperTr) {
                    if ($word === '') {
                        return '';
                    }

                    $first = mb_substr($word, 0, 1, 'UTF-8');
                    $rest = mb_substr($word, 1, null, 'UTF-8');

                    return $toUpperTr($first) . $toLowerTr($rest);
                })->implode(' ');
            })
            ->filter()
            ->unique(fn($name) => $toLowerTr($name));

        $actorIds = [];

        foreach ($names as $name) {
            $actor = Actor::firstOrCreate(['name' => $name]);
            $actorIds[] = $actor->id;
        }

        if ($content && method_exists($content, 'actors')) {
            $content->actors()->sync($actorIds);
        }
    }
}