<footer class="bg-black text-white pt-5 pb-3 border-top border-secondary border-opacity-25 mt-20">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <a class="navbar-brand fw-bold text-danger fs-3 d-block mb-3" href="/">
                    <i class="fa-solid fa-film me-2"></i>SİNEMA DÜNYASI
                </a>
                <p class="text-secondary pe-lg-5">
                    En güncel filmleri ve dizileri keşfedin, listenize ekleyin ve kendi içerik arşivinizi oluşturun. Sinema tutkunları için hazırlandı.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-secondary fs-5 hover-danger transition-all"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-secondary fs-5 hover-danger transition-all"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="text-secondary fs-5 hover-danger transition-all"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4">Hızlı Menü</h5>
                <ul class="list-unstyled text-secondary">
                    <li class="mb-2"><a href="/" class="text-decoration-none text-secondary hover-white">Ana Sayfa</a></li>
                    <li class="mb-2">
                        @auth
                            <a href="{{ route('favorites.index') }}" class="text-decoration-none text-secondary hover-white">İzleme Listem</a>
                        @else
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#loginPromptModal" class="text-decoration-none text-secondary hover-white">İzleme Listem</a>
                        @endauth
                    </li>
                    <li class="mb-2"><a href="{{ route('movie.random') }}" class="text-decoration-none text-secondary hover-white">Rastgele Film</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4">Popüler Kategoriler</h5>
                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled text-secondary">
                            <li class="mb-2"><a href="/kategori/Aksiyon" class="text-decoration-none text-secondary hover-white">Aksiyon</a></li>
                            <li class="mb-2"><a href="/kategori/Dram" class="text-decoration-none text-secondary hover-white">Dram</a></li>
                            <li class="mb-2"><a href="/kategori/Komedi" class="text-decoration-none text-secondary hover-white">Komedi</a></li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled text-secondary">
                            <li class="mb-2"><a href="/kategori/Bilim Kurgu" class="text-decoration-none text-secondary hover-white">Bilim Kurgu</a></li>
                            <li class="mb-2"><a href="/kategori/Korku" class="text-decoration-none text-secondary hover-white">Korku</a></li>
                            <li class="mb-2"><a href="/kategori/Macera" class="text-decoration-none text-secondary hover-white">Macera</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4">Bize Ulaşın</h5>
                <p class="text-secondary small mb-3">Sorularınız için mail adresimiz:</p>
                <a href="mailto:destek@sinemadunyasi.com" class="text-danger text-decoration-none fw-bold">destek@sinemadunyasi.com</a>
            </div>
        </div>

        <hr class="border-secondary border-opacity-25 my-4">

        <div class="text-center">
                <p class="text-secondary small mb-2">
                    &copy; {{ date('Y') }} Sinema Dünyası. Tüm Hakları Saklıdır.
                </p>
        </div>
    </div>
</footer>

{{-- GİRİŞ YAPILMAMIŞSA MODAL KODU TÜM SAYFALARDA HAZIR BULUNUR --}}
@guest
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
@endguest

<style>
    .hover-danger:hover { color: #dc3545 !important; }
    .hover-white:hover { color: white !important; padding-left: 5px; }
    .transition-all { transition: all 0.3s ease; }
    .grayscale { filter: grayscale(100%); transition: 0.3s; }
    .grayscale:hover { filter: grayscale(0%); opacity: 1 !important; }
</style>