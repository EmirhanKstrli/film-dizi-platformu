<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Sinema Dünyası</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Ekle sayfasındaki gibi kartı sabitliyoruz */
        .card {
            animation: none !important;
            transform: none !important;
            transition: none !important;
            border: 1px solid #333;
        }

        body {
            background:
                radial-gradient(circle at top, rgba(220, 53, 69, 0.12), transparent 32rem),
                #111;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: rgba(10, 10, 10, 0.92);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.45);
        }

        .form-control {
            transition: border-color 0.2s, box-shadow 0.2s;
            min-height: 46px;
            border: 1px solid #383838;
        }

        .form-control:focus {
            background-color: #1a1a1a !important;
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.15) !important;
        }

        .toggle-password-btn {
            border: 1px solid #383838;
            border-left: 0;
            width: 46px;
        }

        .toggle-password-btn:hover { color: #dc3545 !important; }
        .login-button { min-height: 46px; box-shadow: 0 8px 20px rgba(220, 53, 69, 0.18); }
        .login-button:hover { box-shadow: 0 10px 24px rgba(220, 53, 69, 0.28); }
    </style>
</head>
<body class="text-white d-flex align-items-center justify-content-center px-3" style="min-height: 100vh;">

    <div class="card login-card">
        <div class="card-body p-4 p-sm-5">
            <h4>
                <a href="/" class="d-block text-center text-danger text-decoration-none fw-bold mb-4">
                    <i class="fa-solid fa-film me-2"></i>SİNEMA DÜNYASI
                </a>
            </h4>
            <h4 class="text-center text-white fw-bold mb-2">Tekrar hoş geldiniz</h4>
            <p class="text-secondary text-center small mb-4">Hesabına giriş yap ve sinema dünyasına devam et.</p>

            <form action="/login" method="POST" id="loginForm">
                @csrf 
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Kullanıcı Adı</label>
                    <input type="text" name="username" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('username') }}" placeholder="Kullanıcı adınız"
                    style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);" required>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Şifre</label>
                    
                    {{-- Göz ikonlu şifre alanı grubu --}}
                    <div class="input-group">
                        <input type="password" id="passwordInput" name="password" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="••••••••"
                        style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);" required>
                        <button class="btn bg-dark text-secondary border-secondary toggle-password-btn" type="button" id="togglePassword" aria-label="Şifreyi göster veya gizle">
                            <i class="fa-solid fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    
                    @error('username') 
                        <div class="text-danger small mt-2">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </div> 
                    @enderror
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-danger login-button fw-bold">Giriş Yap</button>
                    <a href="/" class="btn btn-link text-secondary text-decoration-none small">Vazgeç</a>
                </div>

                <div class="text-center mt-3">
                    <span class="text-secondary small">Henüz hesabın yok mu?</span>
                    <a href="/register" class="text-danger small fw-bold text-decoration-none ms-1">Hemen Kayıt Ol</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Şifre Göster/Gizle Mantığı
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            
            // Input türünü değiştir
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            // İkonu değiştir (fa-eye <-> fa-eye-slash)
            toggleIcon.classList.toggle('fa-eye');
            toggleIcon.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>