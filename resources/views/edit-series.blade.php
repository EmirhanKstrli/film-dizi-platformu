<!DOCTYPE html>
<html lang="tr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <title>Diziyi Düzenle - Sinema Dünyası</title>
<style>
    .edit-series-card:hover { transform: none; }
    .form-control:focus, .form-select:focus { border-color: #dc3545 !important; box-shadow: 0 0 0 .25rem rgba(220, 53, 69, .2) !important; }
    .detail-bg {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100vh;
        background: linear-gradient(to bottom, rgba(0,0,0,0.8), #121212), url('{{ asset($series->image) }}');
        background-size: cover; background-position: center;
        filter: blur(20px); z-index: -1; transform: scale(1.1);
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

    <div class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card bg-black border-secondary shadow-lg rounded-3 overflow-hidden edit-series-card">
                    <div class="card-header bg-dark border-secondary px-4 py-3">
                        <h4 class="mb-1 text-danger fw-bold"><i class="fa-solid fa-tv me-2"></i>Diziyi Düzenle</h4>
                        <p class="mb-0 text-secondary small">Dizi bilgilerini güncelleyip değişiklikleri kaydedin.</p>
                    </div>

                    <div class="card-body p-3 p-md-4 p-lg-5">
                        <form action="{{ route('series.update', $series->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            {{-- Dizi İsimleri --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Dizi Adı (Türkçe)</label>
                                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('name', $series->name) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Orijinal Adı (Opsiyonel)</label>
                                    <input type="text" name="original_name" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('original_name', $series->original_name) }}">
                                </div>
                            </div>   
                            
                            {{-- Dizi Afişi --}}
                            <div class="mb-3">
                                <label class="form-label text-secondary small fw-bold d-block">Mevcut Dizi Afişi</label>
                                <img src="{{ asset($series->image) }}" width="90" class="rounded mb-2 border border-secondary shadow-sm">
                                <input type="file" name="image" class="form-control bg-dark text-white border-secondary shadow-none" accept="image/*">
                                <small class="text-secondary">Değiştirmek istemiyorsanız boş bırakın.</small>
                            </div>

                            {{-- Sezon, Bölüm, Yayın Yılı, Puan, Yaş Sınırı --}}
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Başlangıç Yılı</label>
                                    <input type="number" name="year" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('year', $series->year) }}" required>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Bitiş Yılı</label>
                                    <input type="number" name="end_year" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('end_year', $series->end_year) }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Puan (0-10)</label>
                                    <input type="number" step="0.1" name="rating" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('rating', $series->rating) }}" required>
                                </div>
                                <div class="col-md-5 mb-3">
                                    <label for="age_limit" class="form-label text-secondary small fw-bold">Yaş Sınırı</label>
                                    <select name="age_limit" id="age_limit" class="form-select bg-dark text-white border-secondary">
                                        <option value="">Seçiniz (Varsayılan: Genel İzleyici)</option>
                                        <option value="Genel İzleyici" {{ old('age_limit', $series->age_limit) == 'Genel İzleyici' ? 'selected' : '' }}>Genel İzleyici</option>
                                        <option value="6+" {{ old('age_limit', $series->age_limit) == '6+' ? 'selected' : '' }}>6+</option>
                                        <option value="10+" {{ old('age_limit', $series->age_limit) == '10+' ? 'selected' : '' }}>10+</option>
                                        <option value="13+" {{ old('age_limit', $series->age_limit) == '13+' ? 'selected' : '' }}>13+</option>
                                        <option value="16+" {{ old('age_limit', $series->age_limit) == '16+' ? 'selected' : '' }}>16+</option>
                                        <option value="18+" {{ old('age_limit', $series->age_limit) == '18+' ? 'selected' : '' }}>18+</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Dizi Durumu ve Yaratıcı/Yapımcı --}}
                            <div class="row">
                                <div class="col-md-2 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Sezon</label>
                                    <input type="number" name="season_count" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('season_count', $series->season_count) }}" min="1" required>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Toplam Bölüm</label>
                                    <input type="number" name="episode_count" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('episode_count', $series->episode_count) }}">
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Dizi Durumu</label>
                                    <select name="status" class="form-select bg-dark text-white border-secondary">
                                        <option value="Devam Ediyor" {{ old('status', $series->status) == 'Devam Ediyor' ? 'selected' : '' }}>Devam Ediyor</option>
                                        <option value="Final Yaptı" {{ old('status', $series->status) == 'Final Yaptı' ? 'selected' : '' }}>Final Yaptı</option>
                                    </select>
                                </div>
                                <div class="col-md-5 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Yaratıcı / Yapımcı</label>
                                    <input type="text" name="creator" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('creator', $series->creator) }}">
                                </div>
                            </div>
                            
                            {{-- Oyuncular --}}
                            <div class="mb-3">
                                @include('partials.actor-cast-field', ['castValue' => $series->cast ?? ''])
                            </div>
                            
                            {{-- Kategoriler ve Fragman --}}
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">Kategoriler (Virgülle ayır)</label>
                                    <input type="text" name="genre" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="Aksiyon, Dram, Bilim Kurgu" value="{{ old('genre', $series->genre) }}" required 
                                    style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-secondary small fw-bold">YouTube Fragman Linki</label>
                                    <input type="text" name="trailer_url" class="form-control bg-dark text-white border-secondary shadow-none" 
                                        placeholder="Örn: https://www.youtube.com/watch?v=..." value="{{ old('trailer_url', $series->trailer_url) }}"
                                        style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);">
                                </div>
                            </div>

                            {{-- Dizi Konusu --}}
                            <div class="mb-4">
                                <label class="form-label text-secondary small fw-bold">Dizi Konusu / Özet</label>
                                <textarea name="description" class="form-control bg-dark text-white border-secondary shadow-none" rows="4" placeholder="Dizinin konusunu buraya yazın..."
                                style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);">{{ old('description', $series->description) }}</textarea>
                            </div>

                            <div class="form-check mb-4">
                                <input type="checkbox"
                                    class="form-check-input" id="is_awarded" name="is_awarded" value="1" {{ old('is_awarded', $series->is_awarded ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label text-secondary small fw-bold" for="is_awarded">Ödüllü Yapım (Üst Slider'da Göster)</label>
                            </div>

                            {{-- Butonlar --}}
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold flex-grow-1"><i class="fa-solid fa-floppy-disk me-2"></i>Değişiklikleri Kaydet</button>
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