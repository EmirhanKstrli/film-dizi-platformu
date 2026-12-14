<!DOCTYPE html>
<html lang="tr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <title>Yeni Film Ekle - Sinema Dünyası</title>
<style>
    .film-form-card:hover { transform: none; }
    .form-control:focus, .form-select:focus { border-color: #dc3545 !important; box-shadow: 0 0 0 .25rem rgba(220, 53, 69, .2) !important; }
</style>
</head>
<body class="bg-dark text-white">
    <div class="form-backdrop"></div>

    <div class="position-fixed top-0 end-0 p-0" style="z-index: 9999; max-width: 375px; width: 100%;">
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

    <div class="container py-4 py-lg-5 form-page-content">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card bg-black border-secondary shadow-lg rounded-3 overflow-hidden film-form-card">
                    <div class="card-header bg-dark border-secondary px-4 py-3">
                        <h4 class="mb-1 text-danger fw-bold"><i class="fa-solid fa-film me-2"></i>Yeni Film Ekle</h4>
                        <p class="mb-0 text-secondary small">Film bilgilerini doldurarak arşive ekleyin.</p>
                    </div>

                    <div class="card-body p-3 p-md-4 p-lg-5">
                        <form action="/ekle" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Film Adı (Türkçe)</label>
                                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('name') }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Orijinal Adı (Opsiyonel)</label>
                                    <input type="text" name="original_name" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('original_name') }}">
                                </div>
                            </div>   
                            
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold">Film Afişi Seç</label>
                                <input type="file" name="image" class="form-control bg-dark text-white border-secondary shadow-none" accept="image/*" required>
                            </div>

                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Yıl</label>
                                    <input type="number" name="year" class="form-control bg-dark text-white border-secondary shadow-none" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Puan (0-10)</label>
                                    <input type="number" step="0.1" name="rating" class="form-control bg-dark text-white border-secondary shadow-none" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Süre (Dakika)</label>
                                    <input type="number" name="duration" class="form-control bg-dark text-white border-secondary shadow-none">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="age_limit" class="form-label text-secondary small fw-bold">Yaş Sınırı</label>
                                    <select name="age_limit" id="age_limit" class="form-select bg-dark text-white border-secondary">
                                        <option value="">Seçiniz (Varsayılan: Genel İzleyici)</option>
                                        <option value="Genel İzleyici">Genel İzleyici</option>
                                        <option value="6+">6+</option>
                                        <option value="10+">10+</option>
                                        <option value="13+">13+</option>
                                        <option value="16+">16+</option>
                                        <option value="18+">18+</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Yönetmen</label>
                                    <input type="text" name="director" class="form-control bg-dark text-white border-secondary shadow-none">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Senarist</label>
                                    <input type="text" name="writer" class="form-control bg-dark text-white border-secondary shadow-none">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                @include('partials.actor-cast-field', ['castValue' => ''])
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Kategoriler (Virgülle ayır)</label>
                                    <input type="text" name="genre" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="Aksiyon, Dram, Bilim Kurgu" required 
                                    style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">YouTube Fragman Linki</label>
                                    <input type="text" name="trailer_url" class="form-control bg-dark text-white border-secondary shadow-none" 
                                        placeholder="Örn: https://www.youtube.com/watch?v=dQw4w9WgXcQ"
                                        style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-secondary small fw-bold">Film Konusu / Özet</label>
                                <textarea name="description" class="form-control bg-dark text-white border-secondary shadow-none" rows="4" placeholder="Filmin konusunu buraya yazın..."
                                style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);"></textarea>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox"
                                    class="form-check-input" id="is_awarded" name="is_awarded" value="1" {{ old('is_awarded', $movie->is_awarded ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary small fw-bold" for="is_awarded">Ödüllü Yapım (Üst Slider'da Göster)</label>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold flex-grow-1"><i class="fa-solid fa-floppy-disk me-2"></i>Filmi Kaydet</button>
                                <a href="/" class="btn btn-outline-secondary btn-lg px-4">Vazgeç</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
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