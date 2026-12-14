<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Sinema Dünyası</title>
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

        .register-card {
            width: 100%;
            max-width: 460px;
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
        .register-button { min-height: 46px; box-shadow: 0 8px 20px rgba(220, 53, 69, 0.18); }
        .register-button:hover { box-shadow: 0 10px 24px rgba(220, 53, 69, 0.28); }
    </style>
</head>
<body class="text-white d-flex align-items-center justify-content-center px-3 py-4" style="min-height: 100vh;">

    <div class="card register-card">
        <div class="card-body p-4 p-sm-5">
            <h4>
                <a href="/" class="d-block text-center text-danger text-decoration-none fw-bold mb-4">
                    <i class="fa-solid fa-film me-2"></i>SİNEMA DÜNYASI
                </a>
            </h4>
            <h4 class="text-center text-white fw-bold mb-2">Yeni hesap oluştur</h4>
            <p class="text-secondary text-center small mb-4">İzlemelerini kaydetmek için hemen kayıt ol.</p>

            <form action="/register" method="POST" id="registerForm">
                @csrf 
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Kullanıcı Adı</label>
                    <input type="text" name="username" class="form-control bg-dark text-white border-secondary shadow-none" value="{{ old('username') }}" placeholder="Kullanıcı adınızı seçin"
                    style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);" required>
                    @error('username') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Şifre Alanı --}}
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Şifre</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="••••••••"
                        style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);" required>
                        <button class="btn bg-dark text-secondary border-secondary toggle-password-btn" type="button" id="togglePassword" aria-label="Şifreyi göster veya gizle">
                            <i class="fa-solid fa-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                    @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                </div>

                {{-- Şifre Tekrar Alanı --}}
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Şifre Tekrar</label>
                    <div class="input-group">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control bg-dark text-white border-secondary shadow-none" placeholder="••••••••"
                        style="--bs-body-color: white; --bs-secondary-color: rgba(255,255,255,0.5);" required>
                        <button class="btn bg-dark text-secondary border-secondary toggle-password-btn" type="button" id="togglePasswordConfirm" aria-label="Şifre tekrarını göster veya gizle">
                            <i class="fa-solid fa-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                    <div id="passwordError" class="text-danger small mt-2 d-none">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> Şifreler birbiriyle uyuşmuyor!
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-danger register-button fw-bold">Kayıt Ol</button>
                    <a href="/" class="btn btn-link text-secondary text-decoration-none small">Ana Sayfaya Dön</a>
                </div>

                <div class="text-center mt-3">
                    <span class="text-secondary small">Zaten hesabın var mı?</span>
                    <a href="/login" class="text-danger small fw-bold text-decoration-none ms-1">Giriş Yap</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Şifre Göster/Gizle Fonksiyonu
        function setupPasswordToggle(buttonId, inputId, iconId) {
            const button = document.getElementById(buttonId);
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (button && input && icon) {
                button.addEventListener('click', function () {
                    const isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }
        }

        // İki şifre alanı için de göz butonlarını aktifleştiriyoruz
        setupPasswordToggle('togglePassword', 'password', 'toggleIcon1');
        setupPasswordToggle('togglePasswordConfirm', 'password_confirmation', 'toggleIcon2');

        // Şifre eşleşme kontrolü
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('password_confirmation').value;
            const errorDiv = document.getElementById('passwordError');

            if (pass !== confirm) {
                e.preventDefault(); // Eşleşmiyorsa formu gönderme
                errorDiv.classList.remove('d-none');
            } else {
                errorDiv.classList.add('d-none');
            }
        });
    </script>

</body>
</html>