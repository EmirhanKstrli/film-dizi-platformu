<!DOCTYPE html>
<html lang="tr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) && request()->is('kategori/*') ? $title . ' İçerikleri - ' : (isset($title) && !request()->is('/') ? $title . ' - ' : '') }}Sinema Dünyası</title>
</head>
@php
    $bgSeries = \App\Models\Series::find(6); 
@endphp
<style>
    .detail-bg {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100vh;
        background: linear-gradient(to bottom, rgba(0,0,0,0.8), #121212), url('{{ $bgSeries ? asset($bgSeries->image) : '' }}') center/cover;
        filter: blur(20px); z-index: -1; transform: scale(1.1);
    }

    /* Slider Kapsayıcısı ve Dikey Büyüme Boşluğu */
    #awardedCarousel { position: relative; overflow: visible; padding: 10px 30px; }

    /* Kartları Butonların İçine Çeken Padding (Kayma Animasyonunu Bozmaz) */
    #awardedCarousel .carousel-item .row { padding: 0 50px; margin: 0 0 45px 0; }

    /* Modern Slider Kontrolleri */
    .custom-carousel-btn {
        width: 48px; height: 48px;
        top: 42%; bottom: auto;
        border: 2px solid #dc3545;
        border-radius: 50%;
        background: rgba(18, 18, 18, 0.96);
        backdrop-filter: blur(8px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.55), 0 0 0 4px rgba(220, 53, 69, 0.12);
        z-index: 100;
        transition: all 0.2s ease;
    }

    .carousel-control-prev.custom-carousel-btn { left: 0; }
    .carousel-control-next.custom-carousel-btn { right: 0; }

    .custom-carousel-btn:hover {
        background: #dc3545;
        border-color: #dc3545;
        box-shadow: 0 8px 22px rgba(220, 53, 69, 0.45);
        transform: scale(1.06);
    }

    .custom-carousel-btn:active { transform: scale(0.96); }
    .custom-carousel-btn .carousel-control-prev-icon,
    .custom-carousel-btn .carousel-control-next-icon {
        width: 20px; height: 20px;
        filter: none;
    }

    /* Slider Kart Hover & Katman Yönetimi */
    #awardedCarousel .card {
        transition: transform 0.3s ease;
        position: relative; z-index: 1;
    }

    #awardedCarousel .card:hover { transform: scale(1.05); z-index: 99; }

    .pagination-red .pagination { gap: 6px; margin-bottom: 0; }
    .pagination-red .page-link {
        background: rgba(0,0,0,.55); border-color: rgba(108,117,125,.35);
        color: #fff; border-radius: 4px; font-weight: 600; font-size: .875rem;
        transition: .2s ease;
    }
    .pagination-red .page-item:first-child .page-link {
        border-radius: 10px 4px 4px 10px;
    }
    .pagination-red .page-item:last-child .page-link {
        border-radius: 4px 10px 10px 4px;
    }
    .pagination-red .page-link:hover {
        background: rgba(220,53,69,.2); border-color: rgba(220,53,69,.75);
        color: #fff; transform: translateY(-1px);
    }
    .pagination-red .active .page-link {
        background: #dc3545; border-color: #dc3545;
        box-shadow: 0 .25rem .75rem rgba(220,53,69,.35);
    }
    .pagination-red .disabled .page-link {
        background: rgba(0,0,0,.25); border-color: rgba(108,117,125,.15);
        color: rgba(255,255,255,.35); pointer-events: none;
    }
</style>
<body class="bg-dark text-white"> 

    <div class="detail-bg"></div>
    
    @include('layout/navbar')

    {{-- Sadece Anasayfada göster (Query yoksa ve Route anasayfaysa) --}}
    @if(request()->is('/') && empty(request()->all()))
        <div class="container py-4 text-center">
            <h1 class="display-4 fw-bold text-danger mb-3">Sinema Dünyasına <span class="text-white">Hoş Geldiniz!</span></h1>
            <p class="lead text-secondary mx-auto" style="max-width: 1000px;">
                Yüzlerce film ve dizi, binlerce detay ve en güncel fragmanlar burada. Aradığın içeriği hemen bul veya şansına bir zar at!
            </p>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <div class="px-4 py-2 border border-secondary text-secondary small fw-bold rounded-2">
                    <i class="fa-solid fa-tv me-2"></i>{{ isset($series) ? $series->count() : 0 }} Dizi
                </div>
                <div class="px-4 py-2 border border-secondary text-secondary small fw-bold rounded-2">
                    <i class="fa-solid fa-film me-2"></i>{{ isset($movies) ? $movies->count() : 0 }} Film
                </div>
                <div class="px-4 py-2 border border-secondary text-secondary small fw-bold rounded-2">
                    <i class="fa-solid fa-star me-2"></i>IMDB Puanları
                </div>
            </div>
        </div>

        {{-- ÖDÜLLÜ FİLM VE DİZİLER SLIDER (15 İçerik / 5'erli 3 Slayt) --}}
        @if(isset($awardedFeatured) && $awardedFeatured->count() > 0)
            <div class="container my-4">
                <div class="d-flex align-items-center mb-3 border-0 border-start border-warning border-4 ps-2">
                    <h4 class="mb-0 fw-bold text-white">
                        <i class="fa-solid fa-trophy text-warning me-2"></i>Ödüllü Filmler & Diziler
                    </h4>
                </div>

                <div id="awardedCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach($awardedFeatured->chunk(5) as $chunkIndex => $chunk)
                            <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                                    @foreach($chunk as $item)
                                        @php $isMovie = $item->type === 'film'; @endphp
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
                                                            <i class="fa-solid fa-star me-1"></i>{{ number_format($item->rating, 1, '.', '') }}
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
                                                                $allGenres = explode(',', $item->genre);
                                                                $limitedGenres = array_slice($allGenres, 0, 3);
                                                            @endphp

                                                            @foreach($limitedGenres as $g)
                                                                <a href="/kategori/{{ trim($g) }}" class="text-decoration-none text-secondary hover-white">{{ trim($g) }}</a>{{ !$loop->last ? ', ' : '' }}
                                                            @endforeach

                                                            @if(count($allGenres) > 3) ... @endif
                                                        </p>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev custom-carousel-btn" type="button" data-bs-target="#awardedCarousel" data-bs-slide="prev" aria-label="Önceki slayt">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Önceki</span>
                    </button>
                    <button class="carousel-control-next custom-carousel-btn" type="button" data-bs-target="#awardedCarousel" data-bs-slide="next" aria-label="Sonraki slayt">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Sonraki</span>
                    </button>
                </div>
            </div>
        @endif

        {{-- FİLMLER VE DİZİLER ARASINDAKİ AYIRICI ÇİZGİ --}}
        @if(isset($movies) && $movies->count() > 0 && isset($series) && $series->count() > 0)
            <div class="mb-5 py-1 position-relative d-flex align-items-center justify-content-center">
                <div class="container border-top border-secondary opacity-25 position-absolute"></div>
                <span class="bg-dark px-3 text-danger z-1 border border-danger border-opacity-25 rounded-circle py-3 shadow">
                    <i class="fa-solid fa-clapperboard"></i>
                </span>
            </div>
        @endif

    @endif

    <div class="container">
        <!-- FLASH ALERTS -->
        <div class="position-fixed top-0 end-0 p-3 pe-none d-flex flex-column align-items-end" style="z-index: 9999; max-width: 95vw;">
            @if(session('success'))
                <div class="flash-alert alert alert-success bg-success text-white border-0 shadow-lg alert-dismissible fade show mb-2 py-2 ps-3 pe-5 small align-items-center pe-auto"
                    style="max-width: 460px;"
                    role="alert">
                    <i class="fa-solid fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white p-0" style="transform: scale(0.7); top: 0.75rem; right: 0.5rem;" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="flash-alert alert alert-danger bg-danger text-white border-0 shadow-lg alert-dismissible fade show mb-2 py-2 ps-3 pe-5 small align-items-center pe-auto"
                    style="max-width: 460px;"
                    role="alert">
                    <i class="fa-solid fa-circle-xmark me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close btn-close-white p-0" style="transform: scale(0.7); top: 0.75rem; right: 0.5rem;" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        {{-- FİLMLER BÖLÜMÜ --}}
        @if(isset($movies) && $movies->count() > 0)
            <div class="d-flex justify-content-between align-items-center my-5 border-0 border-start border-danger border-4 ps-2">
                {{-- Filmler Bölümü Başlığı --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 w-100">
                    <h4 class="mb-0 fw-bold text-white flex-grow-1">
                        @if(request()->is('filmler'))
                            Tüm Filmler
                        @elseif(request()->is('kategori/*'))
                            {{ $title }} Filmleri
                        @elseif(request()->is('/'))
                            Son Eklenen Filmler
                        @elseif(isset($title) && $title === 'İzleme Listem')
                            İzleme Listemdeki Filmler
                        @endif
                    </h4>

                    @if(isset($title) && $title === 'İzleme Listem' && $movies->count() > 0)
                        <button type="button"
                                class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-2 ms-auto"
                                data-bs-toggle="modal"
                                data-bs-target="#clearMoviesModal">
                            <i class="fa-solid fa-trash-can me-1"></i> Filmleri Temizle
                        </button>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    @if(request()->is('filmler'))
                        @php $currentSort = request('sort'); @endphp
                        <div class="btn-group btn-group-sm flex-nowrap" role="group">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'puan' ? null : 'puan']) }}"
                            class="btn {{ $currentSort == 'puan' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-star me-1 text-warning"></i> Puan
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'yil' ? null : 'yil']) }}"
                            class="btn {{ $currentSort == 'yil' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-calendar me-1 text-info"></i> Yıl
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'begeni' ? null : 'begeni']) }}"
                            class="btn {{ $currentSort == 'begeni' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-thumbs-up me-1 text-primary"></i> Beğeni
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'alfabetik' ? null : 'alfabetik']) }}"
                            class="btn {{ $currentSort == 'alfabetik' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-arrow-down-a-z me-1 text-success"></i> A-Z
                            </a>

                            @if($currentSort)
                                <a href="{{ request()->fullUrlWithQuery(['sort' => null]) }}"
                                class="btn btn-outline-danger text-white fw-bold text-nowrap"
                                title="Sıralamayı Sıfırla">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            @endif
                        </div>
                    @endif

                    @if(request()->is('/') && empty(request()->all()))
                        <a href="{{ route('movies.all') }}" class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-2 d-inline-flex align-items-center text-nowrap">
                            Tüm Filmleri Gör <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                @foreach ((request()->is('/') && empty(request()->all()) ? $movies->take(10) : $movies) as $movie)
                    <div class="col">
                        <a href="/film/{{ $movie->id }}" class="text-decoration-none text-white">
                            <div class="card h-100 bg-secondary bg-opacity-10 border-secondary border-opacity-25 rounded-3 text-white">
                                <div class="position-relative">
                                    <img src="{{ asset($movie->image) }}" 
                                        class="card-img-top rounded-top-3" 
                                        style="height: 350px; object-fit: cover;" 
                                        alt="{{ $movie->name }}">

                                    <span class="position-absolute bottom-0 start-0 m-2 badge bg-warning text-dark shadow fw-bold">
                                        <i class="fa-solid fa-star me-1"></i>{{ number_format($movie->rating, 1, '.', '') }}
                                    </span>

                                    <span class="position-absolute bottom-0 end-0 m-2 badge bg-black bg-opacity-75 text-white border border-secondary border-opacity-50 shadow fw-bold">
                                        <i class="fa-solid fa-thumbs-up text-primary me-1"></i>{{ $movie->likes ? $movie->likes->count() : 0 }}
                                    </span>
                                </div>

                                <div class="card-body p-2">
                                    <h6 class="card-title mb-1 text-truncate small fw-bold">{{ $movie->name }}</h6>
                                    <p class="card-text text-secondary mb-0 text-truncate" style="font-size: 0.75rem;">
                                        <span class="text-secondary">{{ $movie->year }} •</span>
                                        @php
                                            $allGenres = explode(',', $movie->genre);
                                            $limitedGenres = array_slice($allGenres, 0, 3);
                                        @endphp

                                        @foreach($limitedGenres as $g)<a href="/kategori/{{ trim($g) }}" class="text-decoration-none text-secondary hover-white">{{ trim($g) }}</a>{{ !$loop->last ? ', ' : '' }}@endforeach

                                        @if(count($allGenres) > 3) ... @endif
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            @if(method_exists($movies, 'links') && $movies->hasPages())
                <div class="container-fluid d-flex justify-content-center mt-5 mb-5">
                    <nav class="pagination-red" aria-label="Sayfalama">
                        {!! $movies->appends(request()->query())->links('pagination::bootstrap-4') !!}
                    </nav>
                </div>
            @endif

        @endif

        {{-- FİLMLER VE DİZİLER ARASINDAKİ AYIRICI ÇİZGİ --}}
        @if(isset($movies) && $movies->count() > 0 && isset($series) && $series->count() > 0)
            <div class="my-5 py-4 position-relative d-flex align-items-center justify-content-center">
                <div class="w-100 border-top border-secondary opacity-25 position-absolute"></div>
                <span class="bg-dark px-3 text-danger z-1 border border-danger border-opacity-25 rounded-circle py-3 shadow">
                    <i class="fa-solid fa-clapperboard"></i>
                </span>
            </div>
        @endif

        {{-- DİZİLER BÖLÜMÜ --}}
        @if(isset($series) && $series->count() > 0)
            <div class="d-flex justify-content-between align-items-center my-5 border-0 border-start border-danger border-4 ps-2">
                {{-- Diziler Bölümü Başlığı --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 w-100">
                    <h4 class="mb-0 fw-bold text-white flex-grow-1">
                        @if(request()->is('diziler'))
                            Tüm Diziler
                        @elseif(request()->is('kategori/*'))
                            {{ $title }} Dizileri
                        @elseif(request()->is('/'))
                            Son Eklenen Diziler
                        @else
                            İzleme Listemdeki Diziler
                        @endif
                    </h4>

                    @if(isset($title) && $title === 'İzleme Listem' && $series->count() > 0)
                        <button type="button"
                                class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-2 ms-auto"
                                data-bs-toggle="modal"
                                data-bs-target="#clearSeriesModal">
                            <i class="fa-solid fa-trash-can me-1"></i> Dizileri Temizle
                        </button>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    @if(request()->is('diziler'))
                        @php $currentSort = request('sort'); @endphp
                        <div class="btn-group btn-group-sm flex-nowrap" role="group">
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'puan' ? null : 'puan']) }}"
                            class="btn {{ $currentSort == 'puan' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-star me-1 text-warning"></i> Puan
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'yil' ? null : 'yil']) }}"
                            class="btn {{ $currentSort == 'yil' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-calendar me-1 text-info"></i> Yıl
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'begeni' ? null : 'begeni']) }}"
                            class="btn {{ $currentSort == 'begeni' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-thumbs-up me-1 text-primary"></i> Beğeni
                            </a>
                            <a href="{{ request()->fullUrlWithQuery(['sort' => $currentSort == 'alfabetik' ? null : 'alfabetik']) }}"
                            class="btn {{ $currentSort == 'alfabetik' ? 'btn-danger' : 'btn-outline-secondary text-white' }} fw-bold text-nowrap">
                                <i class="fa-solid fa-arrow-down-a-z me-1 text-success"></i> A-Z
                            </a>

                            @if($currentSort)
                                <a href="{{ request()->fullUrlWithQuery(['sort' => null]) }}"
                                class="btn btn-outline-danger text-white fw-bold text-nowrap"
                                title="Sıralamayı Sıfırla">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            @endif
                        </div>
                    @endif

                    @if(request()->is('/') && empty(request()->all()))
                        <a href="{{ route('series.all') }}" class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-2 d-inline-flex align-items-center text-nowrap">
                            Tüm Dizileri Gör <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                @foreach ((request()->is('/') && empty(request()->all()) ? $series->take(10) : $series) as $item)
                <div class="col">
                    <a href="/dizi/{{ $item->id }}" class="text-decoration-none text-white">
                        <div class="card h-100 bg-danger bg-opacity-10 border-secondary border-opacity-25 rounded-3 text-white">
                            <div class="position-relative">
                                <img src="{{ asset($item->image) }}" 
                                     class="card-img-top rounded-top-3" 
                                     style="height: 350px; object-fit: cover;" 
                                     alt="{{ $item->name }}">

                                <span class="position-absolute top-0 end-0 m-2 badge bg-black bg-opacity-75 text-white border border-secondary border-opacity-50 shadow fw-bold">
                                    <i class="fa-solid fa-layer-group text-danger me-1"></i>{{ $item->season_count ? $item->season_count : 0 }} Sezon
                                </span>
                                <span class="position-absolute bottom-0 start-0 m-2 badge bg-warning text-dark shadow fw-bold">
                                    <i class="fa-solid fa-star me-1"></i>{{ number_format($item->rating, 1, '.', '') }}
                                </span>

                                <span class="position-absolute bottom-0 end-0 m-2 badge bg-black bg-opacity-75 text-white border border-secondary border-opacity-50 shadow fw-bold">
                                    <i class="fa-solid fa-thumbs-up text-primary me-1"></i>{{ $item->likes ? $item->likes->count() : 0 }}
                                </span>
                            </div>

                            <div class="card-body p-2">
                                <h6 class="card-title mb-1 text-truncate small fw-bold">{{ $item->name }}</h6>
                                <p class="card-text text-secondary mb-0 text-truncate" style="font-size: 0.75rem;">
                                    <span class="text-secondary">{{ $item->year }} •</span>
                                    @php
                                        $allGenres = explode(',', $item->genre);
                                        $limitedGenres = array_slice($allGenres, 0, 3);
                                    @endphp

                                    @foreach($limitedGenres as $g)<a href="/kategori/{{ trim($g) }}" class="text-decoration-none text-secondary hover-white">{{ trim($g) }}</a>{{ !$loop->last ? ', ' : '' }}@endforeach

                                    @if(count($allGenres) > 3) ... @endif
                                </p>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

            @if(method_exists($series, 'links') && $series->hasPages())
                <div class="container-fluid d-flex justify-content-center mt-5 mb-5">
                    <nav class="pagination-red" aria-label="Sayfalama">
                        {!! $series->appends(request()->query())->links('pagination::bootstrap-4') !!}
                    </nav>
                </div>
            @endif
            
        @endif
    </div>

    @if((!isset($movies) || $movies->isEmpty()) && (!isset($series) || $series->isEmpty()))
        <div class="col-12 text-center my-5">
            <p class="text-secondary">Aradığınız kriterlere uygun içerik bulunamadı.</p>
            <a href="/" class="btn btn-sm btn-outline-danger">Anasayfaya Dön</a>
        </div>
    @endif

    {{-- İZLEME LİSTESİ TEMİZLEME MODALLARI SADECE İZLEME LİSTESİ SAYFASINDA GÖSTERİLECEK --}}
    @if(isset($title) && $title === 'İzleme Listem')
        {{-- Filmleri Temizle Modalı --}}
        <div class="modal fade" id="clearMoviesModal" tabindex="-1" aria-labelledby="clearMoviesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border border-danger border-opacity-50 rounded-4 shadow-lg">
                    <div class="modal-body text-center px-4 pt-4 pb-3 position-relative">
                        <button type="button"
                                class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                                data-bs-dismiss="modal"
                                aria-label="Kapat"></button>

                        <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-danger bg-opacity-10 border border-danger border-opacity-25 text-danger fs-4 mb-3"
                            style="width: 56px; height: 56px;">
                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                        </div>

                        <h5 class="fw-bold text-white mb-2" id="clearMoviesModalLabel">Listemdeki Filmleri Temizle</h5>
                        <p class="text-secondary small mb-0">
                            İzleme listenizdeki tüm filmler kaldırılacak. Bu işlem geri alınamaz.
                        </p>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex gap-2">
                        <button type="button"
                                class="btn btn-outline-secondary text-white fw-semibold rounded-3 py-2 flex-fill"
                                data-bs-dismiss="modal">
                            İptal
                        </button>

                        <form action="{{ route('favorites.clear') }}" method="POST" class="flex-fill m-0">
                            @csrf
                            <input type="hidden" name="type" value="movies">
                            <button type="submit" class="btn btn-danger fw-semibold rounded-3 py-2 w-100">
                                Onayla
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dizileri Temizle Modalı --}}
        <div class="modal fade" id="clearSeriesModal" tabindex="-1" aria-labelledby="clearSeriesModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark text-white border border-danger border-opacity-50 rounded-4 shadow-lg">
                    <div class="modal-body text-center px-4 pt-4 pb-3 position-relative">
                        <button type="button"
                                class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                                data-bs-dismiss="modal"
                                aria-label="Kapat"></button>

                        <div class="d-inline-flex align-items-center justify-content-center rounded-4 bg-danger bg-opacity-10 border border-danger border-opacity-25 text-danger fs-4 mb-3"
                            style="width: 56px; height: 56px;">
                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
                        </div>

                        <h5 class="fw-bold text-white mb-2" id="clearSeriesModalLabel">Listemdeki Dizileri Temizle</h5>
                        <p class="text-secondary small mb-0">
                            İzleme listenizdeki tüm diziler kaldırılacak. Bu işlem geri alınamaz.
                        </p>
                    </div>

                    <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex gap-2">
                        <button type="button"
                                class="btn btn-outline-secondary text-white fw-semibold rounded-3 py-2 flex-fill"
                                data-bs-dismiss="modal">
                            İptal
                        </button>

                        <form action="{{ route('favorites.clear') }}" method="POST" class="flex-fill m-0">
                            @csrf
                            <input type="hidden" name="type" value="series">
                            <button type="submit" class="btn btn-danger fw-semibold rounded-3 py-2 w-100">
                                Onayla
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @include('layout/footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.flash-alert');
            alerts.forEach(alert => {
                setTimeout(function() {
                    alert.style.transition = "opacity 0.8s ease";
                    alert.style.opacity = "0";
                    setTimeout(() => alert.remove(), 800);
                }, 3000);
            });
        });
    </script>

</body>
</html>