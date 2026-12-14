<!DOCTYPE html>
<html lang="tr">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sinema Dünyası - Profil Ayarları</title>
</head>
<style>
    .card {
        animation: none !important;
        transform: none !important;
        transition: none !important;
        border: 1px solid #333;
    }
</style>
<body class="bg-dark text-white">
    <div class="form-backdrop"></div>

    @include('layout/navbar')

    <div class="position-fixed top-0 end-0 p-3 w-100 pe-none" style="z-index: 1055; max-width: 375px;">
        @if(session('success'))
            <div id="flash-alert" class="alert alert-success text-white border-0 shadow-lg alert-dismissible fade show small pe-auto" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Kapat"></button>
            </div>
        @endif
        @if(session('error'))
            <div id="flash-alert" class="alert alert-danger text-white border-0 shadow-lg alert-dismissible fade show small pe-auto" role="alert">
                <i class="fa-solid fa-circle-xmark me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Kapat"></button>
            </div>
        @endif
    </div>

    <main class="container py-4 py-lg-5 form-page-content">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <section class="card bg-black border-secondary shadow-lg rounded-3 overflow-hidden">
                    <header class="card-header bg-dark border-secondary px-4 py-3">
                        <h1 class="h4 mb-1 text-danger fw-bold">
                            <i class="fa-solid fa-user-gear me-2"></i>Profil Ayarları
                        </h1>
                        <p class="mb-0 text-secondary small">Hesap bilgilerinizi ve şifrenizi buradan güncelleyebilirsiniz.</p>
                    </header>

                    <div class="card-body p-3 p-md-4 p-lg-5">
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="mb-4">
                                <label for="username" class="form-label text-secondary small fw-bold">KULLANICI ADI</label>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-control bg-dark text-white border-secondary shadow-none @error('username') is-invalid @enderror"
                                    value="{{ old('username', Auth::user()->username) }}"
                                    autocomplete="username"
                                    required
                                >
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="border-top border-secondary border-opacity-25 pt-4">
                                <h2 class="h6 text-danger fw-bold mb-1">
                                    <i class="fa-solid fa-lock me-2"></i>Şifre Değiştir
                                </h2>
                                <p class="text-secondary small mb-3">Şifrenizi değiştirmek istemiyorsanız alanları boş bırakın.</p>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label text-secondary small fw-bold">YENİ ŞİFRE</label>
                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control bg-dark text-white border-secondary shadow-none @error('password') is-invalid @enderror"
                                            autocomplete="new-password"
                                        >
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label text-secondary small fw-bold">ŞİFRE TEKRAR</label>
                                        <input
                                            type="password"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            class="form-control bg-dark text-white border-secondary shadow-none"
                                            autocomplete="new-password"
                                        >
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                                <button type="submit" class="btn btn-danger btn-lg fw-bold flex-grow-1">
                                    <i class="fa-solid fa-floppy-disk me-2"></i>Değişiklikleri Kaydet
                                </button>
                                <a href="/" class="btn btn-outline-secondary btn-lg px-4">Vazgeç</a>
                            </div>
                        </form>
                    </div>

                </section>
            </div>
        </div>
    </main>

    {{-- ALERT'IN 3 SANİYE SONRA OTOMATİK KAPANMASINI SAĞLAYAN SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.getElementById('flash-alert');
            if (alert) {
                setTimeout(function() {
                    alert.style.transition = "opacity 0.8s ease";
                    alert.style.opacity = "0";
                    setTimeout(() => alert.remove(), 800);
                }, 3000);
            }
        });
    </script>

</body>
</html>
