<!DOCTYPE html>
<html lang="tr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Permissions-Policy" content="picture-in-picture=(self)">
    <title>{{ $movie->name }} - Sinema Dünyası</title>
    <style>
        .detail-bg {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100vh;
            background: linear-gradient(to bottom, rgba(0,0,0,0.8), #121212), url('{{ $movie->image }}');
            background-size: cover; background-position: center;
            filter: blur(20px); z-index: -1; transform: scale(1.1);
        }
        .poster-img {
            width: 100%; max-width: 350px;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
        }
        .genre-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 500px; /* Bu değeri ekranına göre ayarlayabilirsin */
            display: inline-block;
            vertical-align: middle;
        }
        .transition-all {
            transition: all 0.3s ease;
        }
        .btn-outline-light:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body class="bg-dark text-white">
    <div class="detail-bg"></div>

    <div class="position-fixed top-0 end-0 p-0" style="z-index: 9999; max-width: 350px; width: 100%;">
        @if(session('success'))
            <div id="flash-alert" class="alert alert-success bg-success text-white border-0 shadow-lg alert-dismissible fade show mt-3 me-3 py-2 px-3 small align-items-center" role="alert">
                <i class="fa-solid fa-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close btn-close-white p-0" style="transform: scale(0.7); top: 0.75rem; right: 0.5rem;" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div id="flash-alert" class="alert alert-danger bg-danger text-white border-0 shadow-lg alert-dismissible fade show mt-3 me-3 py-2 px-3 small align-items-center" role="alert">
                <i class="fa-solid fa-circle-xmark me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close btn-close-white p-0" style="transform: scale(0.7); top: 0.75rem; right: 0.5rem;" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    @include('layout/navbar')

    <nav class="navbar navbar-dark bg-transparent py-0 mt-5">
        <div class="container">
            <a href="/" class="btn btn-outline-light">
                <i class="fa-solid fa-arrow-left me-2"></i> Anasayfaya Dön
            </a>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row mt-4">
            @auth
                @if(Auth::user()->is_admin == 1)
                    <div class="admin-controls mb-4 p-3 bg-dark border border-secondary rounded d-flex align-items-center justify-content-between mx-2">
                        <span class="text-secondary small fw-bold"><i class="fa-solid fa-lock me-2"></i>ADMİN YÖNETİM PANELİ</span>
                        <div class="d-flex gap-2">
                            <a href="{{ route('movie.edit', $movie->id) }}" class="btn btn-sm btn-outline-info fw-bold">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Düzenle
                            </a>

                            <form action="{{ route('movie.destroy', $movie->id) }}" method="POST" onsubmit="return confirm('Bu filmi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-bold">
                                    <i class="fa-solid fa-trash-can me-1"></i> Filmi Sil
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endauth

            {{-- Sol: Afiş ve Buton --}}
            <div class="col-md-4 text-center mb-4 mb-md-0 mt-2">
                <div class="sticky-top" style="top: 25px; z-index: 10;">
                    <img src="{{ $movie->image }}" class="poster-img img-fluid" alt="{{ $movie->name }}" 
                        style="max-width: 350px; width: 100%; border-radius: 15px;">
                    <div class="mt-3 d-flex justify-content-start">
                        <button class="btn btn-danger btn-lg fw-bold shadow d-flex align-items-center justify-content-center" 
                                data-bs-toggle="modal" 
                                data-bs-target="#trailerModal"
                                style="width: 100%; max-width: 350px; min-height: 55px; border-radius: 15px;">
                            <i class="fa-solid fa-play me-2"></i> Fragmanı İzle
                        </button>
                    </div>
                </div>
            </div>

            {{-- Sağ: Bilgiler --}}
            <div class="col-md-8">
                <div class="ps-md-0">
                    <div class="row align-items-center mb-4 g-3">
                        {{-- Sol: Film Adı (Mobil ve masaüstünde esnek) --}}
                        <div class="col-lg-7 col-xl-8">
                            <h1 class="display-5 fw-bold mb-0 text-break">{{ $movie->name }}</h1>
                            {{-- Orijinal İsim Varsa Göster --}}
                            @if($movie->original_name)
                                <p class="text-secondary fs-6 mb-0 fst-italic">
                                    Orijinal İsim: {{ $movie->original_name }}
                                </p>
                            @endif
                        </div>
                        
                        {{-- Sağ: Buton Grubu (Geniş ekranda sağa dayalı, mobilde sola/tam genişlik) --}}
                        <div class="col-lg-5 col-xl-4 d-flex justify-content-lg-end align-items-center gap-2 flex-nowrap">
                            
                            {{-- 1. BEĞEN BUTONU --}}
                            @auth
                                <button type="button" onclick="likeMovie({{ $movie->id }}, this)" 
                                        class="btn btn-lg {{ $movie->isLikedByAuth() ? 'btn-primary' : 'btn-outline-primary' }} px-3 shadow-lg d-flex align-items-center gap-1 transition-all" 
                                        style="border-radius: 15px;">
                                    <i class="{{ $movie->isLikedByAuth() ? 'fa-solid' : 'fa-regular' }} fa-thumbs-up fs-5"></i>
                                    <span class="like-text d-none"></span>
                                    <span class="count">{{ $movie->likes->count() }}</span>
                                </button>
                            @else
                                <button type="button" class="btn btn-lg btn-outline-primary px-3 shadow-lg d-flex align-items-center gap-1 transition-all" 
                                        style="border-radius: 15px;" data-bs-toggle="modal" data-bs-target="#loginPromptModal">
                                    <i class="fa-regular fa-thumbs-up"></i>
                                    <span>{{ $movie->likes->count() }}</span>
                                </button>
                            @endauth

                            {{-- 2. LİSTEME EKLE BUTONU --}}
                            @auth
                                <form action="{{ route('favorite.toggle', $movie->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-lg {{ Auth::user()->favorites->contains($movie->id) ? 'btn-danger' : 'btn-outline-light' }} px-3 shadow-lg d-flex align-items-center gap-2 transition-all"
                                            style="border-radius: 15px;">
                                        <i class="fa-{{ Auth::user()->favorites->contains($movie->id) ? 'solid' : 'regular' }} fa-bookmark"></i>
                                        <span>{{ Auth::user()->favorites->contains($movie->id) ? 'Listeden Çıkar' : 'Listeme Ekle' }}</span>
                                    </button>
                                </form>
                            @else
                                <button type="button" class="btn btn-lg btn-outline-light px-4 shadow-lg d-flex align-items-center gap-2 transition-all" 
                                        style="border-radius: 15px;" data-bs-toggle="modal" data-bs-target="#loginPromptModal">
                                    <i class="fa-regular fa-bookmark"></i>
                                    <span>Listeme Ekle</span>
                                </button>
                            @endauth
                            
                        </div> {{-- Buton Grubu Sonu --}}

                        {{-- Dinamik Giriş Uyarı Modalı --}}
                        <div class="modal fade" id="loginPromptModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content bg-black border-secondary shadow-lg">
                                    <div class="modal-body p-5 text-center">
                                        <i class="fa-solid fa-circle-exclamation text-danger mb-4" style="font-size: 4rem;"></i>
                                        
                                        {{-- Başlık ve açıklama dinamik olarak dolacak --}}
                                        <h3 class="fw-bold text-white mb-3" id="loginPromptTitle">Giriş Yapmalısınız</h3>
                                        <p class="text-secondary mb-4" id="loginPromptMessage">
                                            Bu özelliği kullanabilmek ve favori içeriklerinize kolayca ulaşmak için üye olmanız gerekmektedir.
                                        </p>

                                        <div class="d-grid gap-2">
                                            <a href="/login" class="btn btn-danger btn-lg fw-bold rounded-pill">Giriş Yap</a>
                                            <a href="/register" class="btn btn-outline-light btn-lg fw-bold rounded-pill">Hemen Kayıt Ol</a>
                                            <button type="button" class="btn btn-link text-secondary text-decoration-none mt-2" data-bs-dismiss="modal">Kapat</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <div class="d-flex align-items-center mb-4">
                        <span class="badge bg-warning text-dark me-3 fs-5 p-2 px-3">
                            <i class="fa-solid fa-star me-1"></i> {{ number_format($movie->rating, 1, '.', '') }}/10
                        </span>
                        {{-- Yıl --}}
                        <span class="text-secondary fs-5">
                            <i class="fa-regular fa-calendar me-1 text-danger"></i>{{ $movie->year }}
                        </span>
                        <span class="mx-3 text-secondary">|</span>
                        {{-- Süre --}}
                        <span class="text-secondary fs-5">
                            <i class="fa-regular fa-clock me-1 text-danger"></i>
                            @if($movie->duration)
                                @php
                                    $hours = intdiv($movie->duration, 60); // Toplam saati bulur
                                    $minutes = $movie->duration % 60;    // Kalan dakikayı bulur
                                @endphp
                                
                                @if($hours > 0) {{ $hours }}s @endif
                                @if($minutes > 0) {{ $minutes }}dk @endif
                            @else
                                Süre Belirtilmedi
                            @endif
                        </span>
                        <span class="mx-3 text-secondary">|</span>
                        {{-- Kategoriler --}}
                        <span class="text-danger fs-5 genre-text" title="{{ $movie->genre }}">
                            {{ $movie->genre }}
                        </span>
                    </div>

                    <h5 class="text-danger border-bottom border-danger pb-2 mb-3" style="width: fit-content;">Film Özeti</h5>
                    <p class="text-light mt-3" style="line-height: 1.8;">
                        @if($movie->description)
                            <p class="lead text-light opacity-75" style="line-height: 1.8;">{!! nl2br(e($movie->description)) !!}</p>
                        @else
                            <p class="lead text-light opacity-75" style="line-height: 1.8;">Bu filmin özeti henüz eklenmemiş. Çok yakında editörlerimiz tarafından buraya harika bir tanıtım yazısı 
                                eklenecektir. Şimdilik bu şık tasarımın tadını çıkarın!
                            </p>
                        @endif
                    </p>

                    {{-- Teknik Kadro Paneli --}}
                    <div class="mt-5 p-4 bg-black bg-opacity-50 rounded-4 border border-secondary border-opacity-25 shadow-sm">
                        <h5 class="text-danger fw-bold mb-4 border-bottom border-danger border-opacity-25 pb-2">
                            <i class="fa-solid fa-clapperboard me-2"></i>Teknik Kadro & Oyuncular
                        </h5>

                        {{-- 1. Satır: Yönetmen & Senarist --}}
                        <div class="row g-4">
                            <div class="col-sm-6 col-md-6">
                                <span class="text-secondary d-block small fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">Yönetmen</span>
                                @if($movie->director)
                                    @foreach(explode(',', $movie->director) as $director)
                                        <span class="badge bg-secondary bg-opacity-25 border border-secondary text-white fw-normal me-1 mb-1">
                                            {{ trim($director) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-white">Bilinmiyor</span>
                                @endif
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <span class="text-secondary d-block small fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">Senarist</span>
                                @if($movie->writer)
                                    @foreach(explode(',', $movie->writer) as $writer)
                                        <span class="badge bg-secondary bg-opacity-25 border border-secondary text-white fw-normal me-1 mb-1">
                                            {{ trim($writer) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-white">Bilinmiyor</span>
                                @endif
                            </div>
                        </div>

                        {{-- 2. Satır: Yaş Sınırı --}}
                        <div class="row mt-3">
                            <div class="col-12">
                                <span class="text-secondary d-block small fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Yaş Sınırı</span>
                                @if(isset($movie->age_limit) && $movie->age_limit)
                                    <span class="badge bg-opacity-25 border border-danger text-danger fw-bold px-2 py-1 fs-6">
                                        <i class="fa-solid fa-user-shield me-1"></i> {{ $movie->age_limit }}
                                    </span>
                                @else
                                    <span class="text-white">Genel İzleyici</span>
                                @endif
                            </div>
                        </div>

                        {{-- 3. Satır: Oyuncular --}}
                        <div class="row mt-4">
                            <div class="col-12">
                                <span class="text-secondary d-block small fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">Öne Çıkan Oyuncular</span>
                                @if($movie->cast)
                                    @php
                                        $normalizeActorName = function (?string $name): string {
                                            return \Illuminate\Support\Str::of($name ?? '')
                                                ->lower()
                                                ->replace(
                                                    ['ı', 'ğ', 'ü', 'ş', 'ö', 'ç', 'İ', 'Ğ', 'Ü', 'Ş', 'Ö', 'Ç'],
                                                    ['i', 'g', 'u', 's', 'o', 'c', 'i', 'g', 'u', 's', 'o', 'c']
                                                )
                                                ->squish()
                                                ->toString();
                                        };

                                        $castNames = array_values(array_filter(array_map('trim', explode(',', $movie->cast))));
                                        $actorLookup = \App\Models\Actor::all()->keyBy(fn($a) => $normalizeActorName($a->name));
                                    @endphp
                                    @foreach($castNames as $actorName)
                                        @php $matchedActor = $actorLookup[$normalizeActorName($actorName)] ?? null; @endphp
                                        @if($matchedActor)
                                            <a href="{{ route('actor.show', $matchedActor->id) }}"
                                            class="badge bg-secondary bg-opacity-25 border border-secondary text-white fw-normal text-decoration-none me-1 mb-1">
                                                {{ $actorName }}
                                            </a>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-25 border border-secondary text-white fw-normal me-1 mb-1">
                                                {{ $actorName }}
                                            </span>
                                        @endif
                                    @endforeach
                                @else
                                    <span class="text-white">Bilinmiyor</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

        @if($similarMovies->count() > 0)
            <div class="my-5 border-top border-secondary pt-5">
                <h3 class="text-white mb-4"><i class="fa-solid fa-clapperboard me-2 text-danger"></i>Benzer Filmler</h3>
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
                    @foreach($similarMovies as $similarMovie)
                        <div class="col">
                            <a href="{{ route('movie.show', $similarMovie->id) }}" class="text-decoration-none text-white">
                                <div class="card h-100 bg-secondary bg-opacity-10 border-secondary border-opacity-25 rounded-3 text-white">
                                    <div class="position-relative">
                                        <img src="{{ asset($similarMovie->image) }}"
                                             class="card-img-top rounded-top-3"
                                             style="height: 350px; object-fit: cover;"
                                             alt="{{ $similarMovie->name }}">

                                        <span class="position-absolute bottom-0 start-0 m-2 badge bg-warning text-dark shadow fw-bold">
                                            <i class="fa-solid fa-star me-1"></i>{{ number_format($similarMovie->rating, 1, '.', '') }}
                                        </span>

                                        <span class="position-absolute bottom-0 end-0 m-2 badge bg-black bg-opacity-75 text-white border border-secondary border-opacity-50 shadow fw-bold">
                                            <i class="fa-solid fa-thumbs-up text-primary me-1"></i>{{ $similarMovie->likes_count }}
                                        </span>
                                    </div>

                                    <div class="card-body p-2">
                                        <h6 class="card-title mb-1 text-truncate small fw-bold">{{ $similarMovie->name }}</h6>
                                        <p class="card-text text-secondary mb-0 text-truncate" style="font-size: 0.75rem;">
                                            <span class="text-secondary">{{ $similarMovie->year }} •</span>
                                            @php
                                                $allGenres = explode(',', $similarMovie->genre);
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
            </div>
        @endif

        <div class="my-5 border-top border-secondary pt-5">
            <h3 class="text-white mb-4"><i class="fa-solid fa-comments me-2 text-danger"></i>Yorumlar ({{ $movie->comments->count() }})</h3>

            {{-- Yorum Yapma Formu --}}
            @auth
                <form action="{{ route('comment.store', $movie->id) }}" method="POST" class="mb-5" onsubmit="this.submitButton.disabled = true;">
                    @csrf
                    <div class="mb-3">
                        <textarea name="content" class="form-control bg-dark text-white border-secondary shadow-none" rows="3" placeholder="Film hakkında ne düşünüyorsun?"
                        style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);" required></textarea>
                    </div>
                    {{-- Yorum Formu Spoiler Kutucuğu --}}
                    <div class="form-check mb-3">
                        <input class="form-check-input bg-dark border-secondary shadow-none" type="checkbox" name="is_spoiler" value="1" id="mainSpoilerCheck">
                        <label class="form-check-label text-warning small cursor-pointer" for="mainSpoilerCheck">
                            <i class="fa-solid fa-triangle-exclamation me-1"></i> Bu yorum spoiler içeriyor.
                        </label>
                    </div>
                    <button type="submit" name="submitButton" class="btn btn-danger px-4 fw-bold" style="border-radius: 10px">
                        Gönder
                    </button>
                </form>
            @else
                <div class="alert alert-secondary bg-dark border-secondary text-white rounded-4 p-3 mb-5">
                    Yorum yapabilmek veya beğenebilmek için <a href="/login" class="text-danger fw-bold text-decoration-none">giriş yapmalısınız</a>.
                </div>
            @endauth

            {{-- Yorum Listesi --}}
            <div class="comment-list">
                @forelse($movie->comments->where('parent_id', null) as $comment)
                    <div class="mb-4 p-3 bg-dark bg-opacity-50 rounded-4 border border-secondary border-opacity-25">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                                    {{ strtoupper(substr($comment->user->username, 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between">
                                    <h6 class="text-white fw-bold mb-1">{{ $comment->user->username }}</h6>
                                    <small class="text-secondary">{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                {{-- ANA YORUM METNİ (Spoiler Kontrollü) --}}
                                @if($comment->is_spoiler)
                                    {{-- Spoiler Uyarısı ve Gizli Yorum Kutusu --}}
                                    <div class="alert alert-warning py-2 px-3 my-2 rounded-3 border-warning border-opacity-50 bg-dark bg-opacity-75" style="cursor: pointer;" onclick="toggleSpoilerContent(this)">
                                        <div class="d-flex align-items-center justify-content-between user-select-none">
                                            <span class="small fw-bold text-warning">
                                                <i class="fa-solid fa-eye-slash me-1"></i> Bu yorum spoiler içeriyor. Okumak için tıklayın.
                                            </span>
                                        </div>
                                        <p class="comment-text text-secondary mb-0 mt-2 d-none">
                                            {{ $comment->content }}
                                        </p>
                                    </div>
                                @else
                                    {{-- Normal Yorum Metni --}}
                                    <p class="text-secondary mb-0">{{ $comment->content }}</p>
                                @endif

                                <div class="mt-2 d-flex align-items-center gap-3">
                                    {{-- Beğeni Butonları --}}
                                    <div class="d-flex align-items-center gap-3 vote-container">
                                        <button type="button" onclick="voteComment({{ $comment->id }}, 'like', this)" class="btn btn-sm border-0 p-0 shadow-none d-flex align-items-center">
                                            <i class="fa-thumbs-up fs-6 {{ $comment->likes->contains(auth()->id()) ? 'fa-solid text-danger' : 'fa-regular text-secondary' }}"></i>
                                            <span class="ms-1 text-secondary small like-count">{{ $comment->likes->count() }}</span>
                                        </button>
                                        <button type="button" onclick="voteComment({{ $comment->id }}, 'dislike', this)" class="btn btn-sm border-0 p-0 shadow-none d-flex align-items-center">
                                            <i class="fa-thumbs-down fs-6 {{ $comment->dislikes->contains(auth()->id()) ? 'fa-solid text-white' : 'fa-regular text-secondary' }}"></i>
                                            <span class="ms-1 text-secondary small dislike-count">{{ $comment->dislikes->count() }}</span>
                                        </button>
                                    </div>

                                    {{-- CEVAPLA BUTONU --}}
                                    @auth
                                        <button class="btn btn-sm text-secondary border-0 p-0 ms-2" onclick="toggleReplyForm({{ $comment->id }})">
                                            <i class="fa-solid fa-reply me-1"></i> Yanıtla
                                        </button>

                                        {{-- ANA YORUM SİLME BUTONU --}}
                                        @if($comment->user_id === auth()->id() || auth()->user()->is_admin)
                                            <form action="{{ route('comment.destroy', $comment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yorumu silmek istediğine emin misin?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm text-secondary border-0 p-0 ms-2 shadow-none">
                                                    <i class="fa-solid fa-trash-can me-1"></i> Sil
                                                </button>
                                            </form>
                                        @endif
                                    @endauth
                                </div>

                                {{-- CEVAP YAZMA FORMU --}}
                                @auth
                                    <div id="reply-form-{{ $comment->id }}" class="mt-3 d-none">
                                        <form action="{{ route('comment.store', $movie->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <textarea name="content" class="form-control bg-dark text-white border-secondary mb-2" rows="2" placeholder="Yanıtınızı yazın..." style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);"></textarea>
                                            <!-- Yanıtlar için Spoiler Checkbox Kutusu -->
                                            <div class="form-check mb-2">
                                                <input class="form-check-input bg-dark border-secondary shadow-none" type="checkbox" name="is_spoiler" value="1" id="replySpoilerCheck-{{ $comment->id }}">
                                                <label class="form-check-label text-warning style-small" style="font-size: 0.8rem;" for="replySpoilerCheck-{{ $comment->id }}">
                                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Bu cevap spoiler içeriyor
                                                </label>
                                            </div>
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleReplyForm({{ $comment->id }})">İptal</button>
                                                <button type="submit" class="btn btn-sm btn-danger">Yanıtla</button>
                                            </div>
                                        </form>
                                    </div>
                                @endauth

                                {{-- ALT CEVAPLARI LİSTELEME --}}
                                @if($comment->replies->count() > 0)
                                    <div class="mt-2 ms-2">
                                        <button class="btn btn-sm text-danger p-0 shadow-none fw-bold mb-2" onclick="toggleReplies({{ $comment->id }}, this)" data-count="{{ $comment->replies->count() }}" style="font-size: 0.8rem; text-decoration: none;">
                                            <i class="fa-solid fa-caret-down me-1"></i> {{ $comment->replies->count() }} Yanıtı Gör
                                        </button>

                                        <div id="replies-list-{{ $comment->id }}" class="d-none border-start border-secondary border-opacity-50 ps-3">
                                            @foreach($comment->replies as $reply)
                                                <div class="d-flex mt-3 bg-secondary bg-opacity-10 p-2 rounded-3 border border-secondary border-opacity-10">
                                                    <div class="flex-shrink-0">
                                                        <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 35px; height: 35px; font-size: 0.8rem;">
                                                            {{ strtoupper(substr($reply->user->username, 0, 1)) }}
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-white small fw-bold">{{ $reply->user->username }}</span>
                                                            <small class="text-muted" style="font-size: 0.7rem; --bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);">{{ $reply->created_at->diffForHumans() }}</small>
                                                        </div>
                                                        {{-- Alt yanıt spoiler içeriyorsa gizli gösterir --}}
                                                        @if($reply->is_spoiler)
                                                            <div class="alert alert-warning py-1 px-2 my-1 rounded-2 border-warning border-opacity-50 bg-dark bg-opacity-75" style="cursor: pointer;" onclick="toggleSpoilerContent(this)">
                                                                <span class="style-small fw-bold text-warning d-block user-select-none" style="font-size: 0.75rem;">
                                                                    <i class="fa-solid fa-eye-slash me-1"></i> Spoiler içeriyor. Okumak için tıklayın.
                                                                </span>
                                                                <p class="comment-text text-secondary small mb-0 mt-1 d-none">
                                                                    {{ $reply->content }}
                                                                </p>
                                                            </div>
                                                        @else
                                                            <p class="text-secondary small mb-1">{{ $reply->content }}</p>
                                                        @endif
                                                        
                                                        <div class="d-flex align-items-center gap-3">
                                                            {{-- Yanıt Beğeni --}}
                                                            <div class="d-flex align-items-center gap-3 vote-container">
                                                                <button type="button" onclick="voteComment({{ $reply->id }}, 'like', this)" class="btn btn-sm border-0 p-0 shadow-none d-flex align-items-center">
                                                                    <i class="fa-thumbs-up {{ $reply->likes->contains(auth()->id()) ? 'fa-solid text-danger' : 'fa-regular text-secondary' }}"></i>
                                                                    <span class="ms-1 text-secondary small like-count" style="font-size: 0.7rem;">{{ $reply->likes->count() }}</span>
                                                                </button>
                                                                <button type="button" onclick="voteComment({{ $reply->id }}, 'dislike', this)" class="btn btn-sm border-0 p-0 shadow-none d-flex align-items-center">
                                                                    <i class="fa-thumbs-down {{ $reply->dislikes->contains(auth()->id()) ? 'fa-solid text-white' : 'fa-regular text-secondary' }}"></i>
                                                                    <span class="ms-1 text-secondary small dislike-count" style="font-size: 0.7rem;">{{ $reply->dislikes->count() }}</span>
                                                                </button>
                                                            </div>

                                                            {{-- YANIT SİLME BUTONU --}}
                                                            @auth
                                                                @if($reply->user_id === auth()->id() || auth()->user()->is_admin)
                                                                    <form action="{{ route('comment.destroy', $reply->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yanıtı silmek istediğine emin misin?')">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="btn btn-sm text-secondary border-0 p-0 ms-2 shadow-none" style="font-size: 0.75rem;">
                                                                            <i class="fa-solid fa-trash-can"></i> Sil
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            @endauth
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="mb-4 p-3 bg-dark bg-opacity-50 rounded-4 border border-secondary border-opacity-25">
                        <p class="text-secondary italic mb-0">Henüz yorum yapılmamış. İlk yorumu sen yap!</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
    
    <div class="modal fade" id="trailerModal" tabindex="-1" aria-labelledby="trailerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-black border-secondary shadow-lg">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-white" id="trailerModalLabel">
                        <i class="fa-solid fa-play text-danger me-2"></i>{{ $movie->name }} - Fragman
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="ratio ratio-16x9">
                        @if($movie->trailer_url)
                            <iframe src="{{ $movie->trailer_url }}"
                                    title="YouTube video player" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                            </iframe>
                        @else
                            <div class="d-flex flex-column align-items-center justify-content-center bg-dark text-secondary">
                                <i class="fa-solid fa-video-slash fa-3x mb-3 text-white"></i>
                                <p class="fw-bold">Bu film için henüz bir fragman eklenmemiş.</p>
                                <span class="small">Lütfen daha sonra tekrar kontrol edin.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        var myModalEl = document.getElementById('trailerModal')
        myModalEl.addEventListener('hidden.bs.modal', function (event) {
            var iframe = myModalEl.querySelector('iframe');
            if (iframe) {
                var src = iframe.src;
                iframe.src = src; // URL'yi yenilemek videoyu durdurur
            }
        })

        function voteComment(commentId, type, button) {
            fetch(`/comment/${commentId}/${type}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // closest artık '.vote-container' arıyor
                    const container = button.closest('.vote-container');
                    
                    if (!container) {
                        console.error("Hata: .vote-container bulunamadı!");
                        return;
                    }

                    const likeIcon = container.querySelector('.fa-thumbs-up');
                    const dislikeIcon = container.querySelector('.fa-thumbs-down');
                    const likeCountSpan = container.querySelector('.like-count');
                    const dislikeCountSpan = container.querySelector('.dislike-count');

                    // --- GÜVENLİK KONTROLÜ: Eğer spanlar yoksa hata bas ---
                    if (!likeCountSpan || !dislikeCountSpan) {
                        console.error("Hata: .like-count veya .dislike-count sınıfları bulunamadı!");
                        return;
                    }

                    // Sayıları güncelle
                    likeCountSpan.innerText = data.likeCount;
                    dislikeCountSpan.innerText = data.dislikeCount;

                    // İkonları sıfırla
                    likeIcon.classList.remove('fa-solid', 'text-danger');
                    likeIcon.classList.add('fa-regular', 'text-secondary');
                    dislikeIcon.classList.remove('fa-solid', 'text-white');
                    dislikeIcon.classList.add('fa-regular', 'text-secondary');

                    // Duruma göre boya
                    if (data.isLiked) {
                        likeIcon.classList.replace('fa-regular', 'fa-solid');
                        likeIcon.classList.replace('text-secondary', 'text-danger');
                    }
                    if (data.isDisliked) {
                        dislikeIcon.classList.replace('fa-regular', 'fa-solid');
                        dislikeIcon.classList.replace('text-secondary', 'text-white');
                    }
                }
            })
            .catch(error => console.error('Hata:', error));
        }

        function toggleReplyForm(commentId) {
            const form = document.getElementById(`reply-form-${commentId}`);
            if (form.classList.contains('d-none')) {
                form.classList.remove('d-none');
            } else {
                form.classList.add('d-none');
            }
        }

        function toggleReplies(commentId, button) {
            const repliesList = document.getElementById(`replies-list-${commentId}`);
            if (!repliesList) return; // Güvenlik kontrolü

            const isHidden = repliesList.classList.contains('d-none');
            // Sayıyı butondaki data-count özelliğinden alıyoruz (PHP hatası vermez)
            const count = button.getAttribute('data-count');
            
            if (isHidden) {
                repliesList.classList.remove('d-none');
                button.innerHTML = `<i class="fa-solid fa-caret-up me-1"></i> Yanıtları Gizle`;
            } else {
                repliesList.classList.add('d-none');
                button.innerHTML = `<i class="fa-solid fa-caret-down me-1"></i> ${count} Yanıtı Gör`;
            }
        }

        function likeMovie(movieId, button) {
            fetch(`/movie/${movieId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                const icon = button.querySelector('i');
                const text = button.querySelector('.like-text');
                const countSpan = button.querySelector('.count');

                if (data.status === 'liked') {
                    button.classList.replace('btn-outline-primary', 'btn-primary');
                    icon.classList.replace('fa-regular', 'fa-solid');
                    text.innerText = 'Beğendin';
                } else {
                    button.classList.replace('btn-primary', 'btn-outline-primary');
                    icon.classList.replace('fa-solid', 'fa-regular');
                    text.innerText = 'Beğen';
                }
                countSpan.innerText = data.likes_count;
            })
            .catch(error => console.error('Hata:', error));
        }

        // Spoiler uyarısına tıklandığında d-none sınıfını kaldırıp yazıyı görünür yapar
        function toggleSpoilerContent(element) {
            const commentText = element.querySelector('.comment-text');
            if (commentText) {
                commentText.classList.toggle('d-none');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Hem success hem error alert'lerini yakalamak için flash-alert id'sini arıyoruz
            const alert = document.getElementById('flash-alert');
            if (alert) {
                // 3 saniye sonra kaybolma animasyonunu başlat
                setTimeout(function() {
                    alert.style.transition = "opacity 0.8s ease";
                    alert.style.opacity = "0";
                    
                    // Opaklık sıfırlandıktan sonra elementi DOM'dan tamamen kaldır
                    setTimeout(() => alert.remove(), 800);
                }, 3000);
            }
        });

    </script>

</body>
</html>