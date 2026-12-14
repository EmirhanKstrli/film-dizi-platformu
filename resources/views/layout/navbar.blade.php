@php
    // 1. Hem Filmlerin hem de Dizilerin türlerini (genre) çekip birleştiriyoruz
    $filmKategorileri = \App\Models\Movie::pluck('genre');
    $diziKategorileri = \App\Models\Series::pluck('genre');

    $mevcutKategoriler = $filmKategorileri->concat($diziKategorileri)
        ->flatMap(function ($item) {
            return explode(',', $item);
        })
        ->map(fn($item) => trim($item))
        ->unique()
        ->sort()
        ->filter();
@endphp

<style>
    .main-navbar {
        position: relative;
        z-index: 1030;
        min-height: 78px;
        background: rgba(8, 8, 8, 0.96);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
        backdrop-filter: blur(12px);
    }
    .main-navbar .navbar-brand {
        letter-spacing: 0.4px;
        white-space: nowrap;
    }
    .main-navbar .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.16);
        border-radius: 8px;
        padding: 0.45rem 0.65rem;
    }
    .main-navbar .navbar-toggler:focus {
        box-shadow: 0 0 0 0.15rem rgba(220, 53, 69, 0.35);
    }
    .main-navbar .nav-link {
        color: rgba(255, 255, 255, 0.78) !important;
        border-radius: 8px;
        transition: color 0.2s ease, background 0.2s ease;
    }
    .main-navbar .nav-link:hover {
        color: #fff !important;
        background: rgba(220, 53, 69, 0.1);
    }
    .navbar-search {
        width: 100%;
        max-width: 430px;
    }
    .navbar-search .form-control {
        height: 42px;
        border-left: 0;
        border-right: 0;
        min-width: 0;
    }
    .navbar-search .input-group > .btn {
        width: 44px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        flex-shrink: 0;
    }
    .navbar-search .form-control:focus {
        border-color: #dc3545;
        box-shadow: none;
    }
    .navbar-search #search-results {
        width: 100%;
        max-width: 430px;
        max-height: 318px;
        overflow-y: auto;
    }
    .search-result-poster {
        width: 44px;
        height: 62px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .search-result-rating {
        min-width: 50px;
    }
    .main-navbar .category-menu {
        max-width: calc(100vw - 2rem);
    }
    .main-navbar .dropdown-menu {
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 16px 35px rgba(0, 0, 0, 0.45);
    }
    .main-navbar .dropdown-item {
        border-radius: 7px;
        transition: color 0.2s ease, background 0.2s ease;
    }
    .main-navbar .dropdown-item:hover {
        color: #fff;
        background: rgba(220, 53, 69, 0.14);
    }
    .main-navbar .navbar-action,
    .main-navbar .admin-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        line-height: 1;
        border-radius: 8px;
        white-space: nowrap;
    }
    .navbar-actions-group {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    @media (min-width: 992px) {
        .main-navbar {
            height: 78px;
        }
        .navbar-search {
            width: 430px;
            margin-right: 1rem;
        }
    }

    @media (max-width: 991.98px) {
        .main-navbar .navbar-brand {
            margin-right: 0.75rem !important;
            padding-right: 0.75rem !important;
            font-size: 1.05rem;
        }
        .main-navbar .navbar-collapse {
            padding: 0.75rem 0 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 0.5rem;
        }
        .main-navbar .navbar-nav {
            margin-bottom: 0.75rem;
        }
        .navbar-search {
            max-width: 100%;
            margin-bottom: 0.85rem;
        }
        .navbar-search #search-results {
            max-width: 100%;
        }
        .navbar-actions-group {
            width: 100%;
            justify-content: flex-start;
        }
        .navbar-actions-group .admin-action {
            flex: 1 1 auto;
        }
        .navbar-actions-group .auth-btn-group {
            width: 100%;
            display: flex;
        }
        .navbar-actions-group .auth-btn-group .btn {
            flex: 1 1 50%;
        }
    }

    @media (max-width: 575.98px) {
        .main-navbar .navbar-brand {
            font-size: 0.95rem;
            border-end: 0 !important;
            padding-right: 0 !important;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark main-navbar py-2 py-lg-0">
    <div class="container">
        <a class="navbar-brand fw-bold text-danger me-4 border-0 border-end border-danger border-3 pe-4" href="/">
            <i class="fa-solid fa-film me-2"></i>SİNEMA DÜNYASI
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarContent" aria-controls="mainNavbarContent" aria-expanded="false" aria-label="Menüyü Aç/Kapat">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbarContent">
            <ul class="navbar-nav me-auto align-items-lg-center">
                {{-- KATEGORİLER MENÜSÜ --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold px-2 px-lg-1" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Kategoriler</a>

                    <ul class="dropdown-menu dropdown-menu-dark bg-black rounded border-secondary p-0 overflow-hidden category-menu {{ $mevcutKategoriler->count() > 6 ? 'two-column' : '' }}"
                        style="{{ $mevcutKategoriler->count() > 6 ? 'min-width: min(450px, calc(100vw - 2rem));' : 'min-width: 200px;' }}">

                        <div class="d-flex flex-wrap">
                            @foreach($mevcutKategoriler as $kategori)
                                <li class="{{ $mevcutKategoriler->count() > 6 ? 'w-50' : 'w-100' }}">
                                    <a class="dropdown-item fw-bold py-2 border-bottom border-secondary border-opacity-25" href="/kategori/{{ $kategori }}">
                                        {{ $kategori }}
                                    </a>
                                </li>
                            @endforeach
                        </div>
                    </ul>
                </li>
            </ul>

            {{-- CANLI ARAMA KUTUSU VE FORMU --}}
            <div class="navbar-search position-relative">
                <form action="/" method="GET" class="w-100">
                    <div class="input-group">
                        <a href="{{ route('movie.random') }}" class="btn btn-outline-warning" title="Rastgele İçerik Getir">
                            <i class="fa-solid fa-dice"></i>
                        </a>
                        <input class="form-control bg-dark text-white border-secondary shadow-none"
                            type="search"
                            id="live-search-input"
                            name="query"
                            placeholder="Film veya dizi ara..."
                            style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5); color-scheme: dark;"
                            value="{{ request('query') }}"
                            autocomplete="off">
                        <button class="btn btn-outline-danger" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>

                {{-- SONUÇLARIN ÇIKACAĞI AÇILIR KUTU --}}
                <div id="search-results" class="dropdown-menu dropdown-menu-dark bg-black border-secondary shadow-lg mt-1 p-0 position-absolute top-100 start-0 rounded-2" style="display: none; z-index: 1050;">
                </div>
            </div>

            <div class="navbar-actions-group">
                @auth
                    @if(Auth::user()->is_admin == 1)
                        <button type="button" class="btn btn-danger admin-action fw-bold" data-bs-toggle="modal" data-bs-target="#addContentModal">
                            <i class="fa-solid fa-plus me-1"></i> İçerik Ekle
                        </button>
                    @endif

                    <div class="dropdown">
                        <a class="btn btn-outline-danger navbar-action dropdown-toggle fw-bold px-3 d-flex align-items-center" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user-circle me-2 fs-5"></i>
                            <span class="text-truncate" style="max-width: 140px;">{{ Auth::user()->username }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark bg-black border-secondary mt-1 p-0 overflow-hidden shadow-lg rounded-2" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item py-2 border-bottom border-secondary border-opacity-25" href="{{ route('favorites.index') }}">
                                    <i class="fa-solid fa-heart text-white me-2"></i>İzleme Listem
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 border-bottom border-secondary border-opacity-25" href="/profil">
                                    <i class="fa-solid fa-gear me-2"></i>Profil Ayarları
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 text-white" href="/logout">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>Çıkış Yap
                                </a>
                            </li>
                        </ul>
                    </div>
                @else
                    <div class="input-group auth-btn-group">
                        <a href="/login" class="btn btn-danger navbar-action text-white fw-bold shadow-sm">
                            Giriş Yap
                        </a>
                        <a href="/register" class="btn btn-outline-danger navbar-action fw-bold px-3 shadow-sm">
                            Kayıt Ol
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- İçerik Seçim Modali --}}
@auth
    @if(Auth::user()->is_admin == 1)
        <div class="modal fade add-content-modal" id="addContentModal" tabindex="-1" aria-labelledby="addContentModalLabel" aria-describedby="addContentModalDescription" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg add-content-dialog">
                <div class="modal-content add-content-panel text-white">
                    <div class="modal-header add-content-header">
                        <div class="add-content-topline">
                            <span class="add-content-eyebrow">YÖNETİM PANELİ</span>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
                        </div>
                        <h5 class="modal-title fw-bold mt-2" id="addContentModalLabel">Yeni içerik ekle</h5>
                        <p class="text-white-50 mb-0 mt-1" id="addContentModalDescription">Siteye eklemek istediğiniz içerik türünü seçin.</p>
                    </div>

                    <div class="modal-body add-content-body">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <a href="/ekle" class="add-content-option">
                                    <span class="add-content-icon"><i class="fa-solid fa-film" aria-hidden="true"></i></span>
                                    <span class="add-content-option-copy">
                                        <span class="add-content-option-title">Film Ekle</span>
                                        <span class="add-content-option-description">Siteye yeni bir film ekleyin</span>
                                    </span>
                                    <i class="fa-solid fa-arrow-right add-content-arrow" aria-hidden="true"></i>
                                </a>
                            </div>
                            <div class="col-12 col-sm-6">
                                <a href="/dizi-ekle" class="add-content-option">
                                    <span class="add-content-icon"><i class="fa-solid fa-tv" aria-hidden="true"></i></span>
                                    <span class="add-content-option-copy">
                                        <span class="add-content-option-title">Dizi Ekle</span>
                                        <span class="add-content-option-description">Siteye yeni bir dizi ekleyin</span>
                                    </span>
                                    <i class="fa-solid fa-arrow-right add-content-arrow" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .add-content-dialog {
                max-width: 680px;
            }
            .add-content-panel {
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-radius: 20px;
                background: radial-gradient(ellipse at 0 0, rgba(220, 53, 69, 0.15), transparent 48%), #101012;
                box-shadow: 0 24px 80px rgba(0, 0, 0, 0.65);
            }
            .add-content-header {
                display: block;
                padding: 1.75rem 1.75rem 1.25rem;
                border-bottom: 0;
            }
            .add-content-topline {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }
            .add-content-eyebrow {
                display: inline-flex;
                align-items: center;
                color: #ff7b88;
                font-size: 0.7rem;
                font-weight: 800;
                letter-spacing: 0.13em;
                line-height: 1;
            }
            .add-content-header .modal-title {
                font-size: 1.5rem;
                letter-spacing: -0.02em;
            }
            .add-content-header .btn-close {
                flex: 0 0 auto;
                margin: 0;
            }
            .add-content-body {
                padding: 0.75rem 1.75rem 1.75rem;
            }
            .add-content-option {
                display: flex;
                min-height: 132px;
                align-items: center;
                gap: 1rem;
                padding: 1.25rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 15px;
                background: rgba(255, 255, 255, 0.035);
                color: #fff;
                text-decoration: none;
                transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
            }
            .add-content-option:hover,
            .add-content-option:focus-visible {
                transform: translateY(-3px);
                border-color: rgba(220, 53, 69, 0.75);
                background: rgba(220, 53, 69, 0.09);
                box-shadow: 0 12px 28px rgba(220, 53, 69, 0.14);
                color: #fff;
            }
            .add-content-option:focus-visible {
                outline: 2px solid #ff7b88;
                outline-offset: 3px;
            }
            .add-content-icon {
                display: inline-flex;
                width: 52px;
                height: 52px;
                flex: 0 0 52px;
                align-items: center;
                justify-content: center;
                border: 1px solid rgba(220, 53, 69, 0.25);
                border-radius: 14px;
                background: rgba(220, 53, 69, 0.12);
                color: #ff6575;
                font-size: 1.35rem;
            }
            .add-content-option-copy {
                display: flex;
                min-width: 0;
                flex: 1;
                flex-direction: column;
                gap: 0.35rem;
            }
            .add-content-option-title {
                font-size: 1.05rem;
                font-weight: 700;
            }
            .add-content-option-description {
                color: rgba(255, 255, 255, 0.56);
                font-size: 0.82rem;
                line-height: 1.45;
            }
            .add-content-arrow {
                color: rgba(255, 255, 255, 0.4);
                font-size: 0.85rem;
                transition: color 0.2s ease, transform 0.2s ease;
            }
            .add-content-option:hover .add-content-arrow,
            .add-content-option:focus-visible .add-content-arrow {
                transform: translateX(3px);
                color: #ff7b88;
            }
            @media (max-width: 575.98px) {
                .add-content-header {
                    padding: 1.5rem 1.25rem 1rem;
                }
                .add-content-body {
                    padding: 0.75rem 1.25rem 1.25rem;
                }
                .add-content-option {
                    min-height: 108px;
                }
            }
            @media (prefers-reduced-motion: reduce) {
                .add-content-option,
                .add-content-arrow {
                    transition: none;
                }
            }
        </style>
    @endif
@endauth

{{-- CANLI ARAMA JAVASCRIPT KODU --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('live-search-input');
    const searchResults = document.getElementById('search-results');
    let timeout = null;

    if (searchInput && searchResults) {
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.trim();

            if (query.length < 1) {
                searchResults.style.display = 'none';
                searchResults.innerHTML = '';
                return;
            }

            timeout = setTimeout(() => {
                fetch(`{{ route('movies.liveSearch') }}?query=${encodeURIComponent(query)}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Ağ yanıtı başarısız');
                        }
                        return response.json();
                    })
                    .then(items => {
                        searchResults.innerHTML = '';

                        if (!Array.isArray(items) || items.length === 0) {
                            searchResults.innerHTML = `<span class="dropdown-item text-white py-2 bg-transparent">Sonuç bulunamadı</span>`;
                        } else {
                            items.forEach(item => {
                                const isSeries = item.type === 'series';
                                const detailUrl = isSeries ? `/dizi/${item.id}` : `/film/${item.id}`;

                                let imgSrc = item.image || '';
                                if (imgSrc && !imgSrc.startsWith('http') && !imgSrc.startsWith('/')) {
                                    imgSrc = '/' + imgSrc;
                                }

                                const posterImg = imgSrc ? `<img src="${imgSrc}" alt="${item.name || ''}" class="search-result-poster rounded">` : `<div class="search-result-poster bg-dark rounded d-flex align-items-center justify-content-center text-secondary"><i class="fa-solid fa-film"></i></div>`;
                                const formattedRating = item.rating ? Number(item.rating).toFixed(1) : '';
                                const ratingBadge = formattedRating ? `<span class="badge bg-warning text-dark"><i class="fa-solid fa-star"></i> ${formattedRating}</span>` : '';
                                const origName = item.original_name ? `<span class="text-truncate fst-italic">${item.original_name}</span>` : '';
                                const typeBadge = isSeries ? `<span class="badge bg-danger flex-shrink-0">Dizi</span>` : '';

                                searchResults.innerHTML += `
                                    <a href="${detailUrl}" class="dropdown-item d-flex align-items-center gap-2 py-2 border-bottom border-secondary border-opacity-25">
                                        ${posterImg}
                                        <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-bold text-white text-truncate">${item.name || ''}</span>
                                                ${typeBadge}
                                            </div>
                                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                                ${origName}
                                            </div>
                                        </div>
                                        <div class="search-result-rating text-end flex-shrink-0">
                                            ${ratingBadge}
                                        </div>
                                    </a>
                                `;
                            });
                        }
                        searchResults.style.display = 'block';
                    })
                    .catch(error => {
                        console.error('Canlı arama hatası:', error);
                    });
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    }
});
</script>