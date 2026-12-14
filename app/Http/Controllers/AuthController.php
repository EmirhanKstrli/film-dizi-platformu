<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. Gelen verileri doğrula
        $request->validate([
            'username' => 'required|unique:users|min:3',
            'password' => 'required|min:6|confirmed', // 'confirmed' otomatik olarak password_confirmation ile eşleşmeye bakar
        ], [
            'username.required' => 'Lütfen bir kullanıcı adı girin.',
            'username.unique'   => 'Bu kullanıcı adı zaten alınmış.',
            'username.min'      => 'Kullanıcı adı en az 3 karakter olmalıdır.',
            'password.required' => 'Lütfen bir şifre girin.',
            'password.min'      => 'Şifreniz en az 6 karakter olmalıdır.',
            'password.confirmed'=> 'Girdiğiniz şifreler birbiriyle uyuşmuyor.',
        ]);

        // 2. Kullanıcıyı oluştur
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password), // Şifreyi asla açık metin kaydetmiyoruz!
        ]);

        // 3. Otomatik giriş yap ve ana sayfaya gönder
        Auth::login($user);

        return redirect('/')->with('success', 'Hoş geldin ' . $user->username . '! Kaydın başarıyla oluşturuldu.');
    }

    public function login(Request $request)
    {
        // 1. Verileri doğrula
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Giriş yapmayı dene
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Güvenlik için oturumu yenile
            return redirect('/')->with('success', 'Tekrar hoş geldin, ' . Auth::user()->username . '!');
        }

        // 3. Giriş başarısızsa hata döndür
        return back()->withErrors([
            'username' => 'Girdiğiniz bilgiler kayıtlarımızla eşleşmiyor.',
        ])->onlyInput('username');
    }
}
