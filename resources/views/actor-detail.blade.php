<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Permissions-Policy" content="picture-in-picture=(self)">
    <title>{{ $actor->name }} - Oyuncu Detayı</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-dark text-white">

    <div class="form-backdrop"></div>
    @include('layout/navbar')

    <div class="container py-5">
        {{-- Üst Oyuncu Bilgi Kartı --}}
        <div class="p-4 p-md-5 mb-5 bg-black bg-opacity-50 rounded-4 border border-secondary border-opacity-25 shadow-sm">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-4">
                    @php
                        $rawPhoto = $actor->photo ?? $actor->image ?? '';
                        if ($rawPhoto !== '') {
                            $actorPhotoSrc = \Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://', '/'])
                                ? asset(ltrim($rawPhoto, '/'))
                                : asset('actors/' . $rawPhoto);
                        } else {
                            $actorPhotoSrc = null;
                        }

                        $nameParts = preg_split('/\s+/u', trim($actor->name ?? ''), -1, PREG_SPLIT_NO_EMPTY);
                        if (count($nameParts) >= 2) {
                            $initials = mb_strtoupper(mb_substr($nameParts[0], 0, 1, 'UTF-8') . mb_substr(end($nameParts), 0, 1, 'UTF-8'), 'UTF-8');
                        } elseif (count($nameParts) === 1) {
                            $initials = mb_strtoupper(mb_substr($nameParts[0], 0, 2, 'UTF-8'), 'UTF-8');
                        } else {
                            $initials = '?';
                        }
                    @endphp

                    <div class="flex-shrink-0">
                        @if($actorPhotoSrc)
                            <img src="{{ $actorPhotoSrc }}"
                                 alt="{{ $actor->name }}"
                                 class="rounded-circle border border-danger border-opacity-50 shadow"
                                 style="width: 112px; height: 112px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-danger bg-opacity-10 border border-danger border-opacity-50 d-flex align-items-center justify-content-center text-danger fw-bold shadow"
                                 style="width: 112px; height: 112px; font-size: 2rem; letter-spacing: 1px;">
                                {{ $initials }}
                            </div>
                        @endif
                    </div>

                    <div>
                        <span class="badge bg-danger bg-opacity-25 border border-danger text-danger text-uppercase mb-2" style="letter-spacing: 1px;">
                            <i class="fa-solid fa-user-tie me-1"></i> Oyuncu Profili
                        </span>
                        <h1 class="fw-bold text-white mb-2">{{ $actor->name }}</h1>
                        <p class="text-secondary mb-0">
                            Kayıtlı yapımlardaki film ve dizi rolleri aşağıda listelenmektedir.
                        </p>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <div class="px-3 py-2 rounded-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-25 text-center">
                        <div class="small text-secondary">Toplam Yapım</div>
                        <div class="fs-5 fw-bold text-danger">{{ $credits->count() }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-25 text-center">
                        <div class="small text-secondary">Film</div>
                        <div class="fs-5 fw-bold text-white">{{ $credits->where('media_type', 'film')->count() }}</div>
                    </div>
                    <div class="px-3 py-2 rounded-3 bg-secondary bg-opacity-10 border border-secondary border-opacity-25 text-center">
                        <div class="small text-secondary">Dizi</div>
                        <div class="fs-5 fw-bold text-white">{{ $credits->where('media_type', 'dizi')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Yer Aldığı Film ve Diziler --}}
        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-danger border-opacity-25">
            <h4 class="text-danger fw-bold mb-0">
                <i class="fa-solid fa-film me-2"></i>Yer Aldığı Film ve Diziler
            </h4>
            <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary text-white">
                <i class="fa-solid fa-arrow-left me-1"></i> Ana Sayfa
            </a>
        </div>

        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4">
            @forelse($credits as $item)
                @php
                    $isMovie = $item->media_type === 'film';
                @endphp
                <div class="col position-relative" style="z-index: 1;">
                    <a href="/{{ $isMovie ? 'film' : 'dizi' }}/{{ $item->id }}" class="text-decoration-none text-white">
                        <div class="card bg-dark bg-opacity-10 border-secondary border-opacity-25 rounded-3 text-white" style="height: 380px">
                            <div class="position-relative">
                                <img src="{{ asset($item->image) }}"
                                     class="card-img-top rounded-top-3"
                                     style="height: 325px; object-fit: cover;"
                                     alt="{{ $item->name }}">

                                <span class="position-absolute top-0 start-0 m-2 badge {{ $isMovie ? 'bg-primary' : 'bg-danger text-white' }} shadow fw-bold">
                                    <i class="fa-solid {{ $isMovie ? 'fa-film' : 'fa-tv' }} me-1"></i>{{ $isMovie ? 'Film' : 'Dizi' }}
                                </span>

                                @if(!$isMovie && isset($item->season_count))
                                    <span class="position-absolute top-0 end-0 m-2 badge bg-black bg-opacity-75 text-white border border-secondary border-opacity-50 shadow fw-bold">
                                        <i class="fa-solid fa-layer-group text-danger me-1 fw-bold"></i>{{ $item->season_count }} Sezon
                                    </span>
                                @endif

                                <span class="position-absolute bottom-0 start-0 m-2 badge bg-warning text-dark shadow fw-bold">
                                    <i class="fa-solid fa-star me-1"></i>{{ number_format((float) $item->rating, 1, '.', '') }}
                                </span>

                                <span class="position-absolute bottom-0 end-0 m-2 badge bg-black bg-opacity-75 text-white border border-secondary border-opacity-50 shadow fw-bold">
                                    <i class="fa-solid fa-thumbs-up text-primary me-1"></i>{{ $item->likes_count ?? ($item->likes ? $item->likes->count() : 0) }}
                                </span>
                            </div>

                            <div class="card-body p-2">
                                <h6 class="card-title mb-1 text-truncate small fw-bold">{{ $item->name }}</h6>
                                <p class="card-text text-secondary mb-0 text-truncate" style="font-size: 0.75rem;">
                                    <span class="text-secondary">{{ $item->year }} •</span>
                                    @php
                                        $allGenres = array_filter(array_map('trim', explode(',', $item->genre ?? '')));
                                        $limitedGenres = array_slice($allGenres, 0, 3);
                                    @endphp

                                    @foreach($limitedGenres as $g)
                                        <span class="text-secondary">{{ $g }}</span>{{ !$loop->last ? ', ' : '' }}
                                    @endforeach

                                    @if(count($allGenres) > 3) ... @endif
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-4 bg-black bg-opacity-50 rounded-4 border border-secondary border-opacity-25 text-center text-secondary">
                        Bu oyuncuya ait kayıtlı film veya dizi bulunamadı.
                    </div>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>