<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Mail\LoginBaruMail;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // 1) Arahkan user ke halaman login Google
    public function redirect()
    {
        return Socialite::driver('google')
            ->with([
                'hd'     => 'mail.ugm.ac.id',
                'prompt' => 'select_account',
            ])
            ->redirect();
    }

    // 2) Google mengembalikan user ke sini setelah login
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        // Tugas 2: hanya email kampus yang boleh login
        if (! str_ends_with(strtolower($googleUser->getEmail()), '@mail.ugm.ac.id')) {
            return redirect()->route('login')
                ->with('error', 'Hanya akun email kampus (@mail.ugm.ac.id) yang boleh login.');
        }

        // 3) Cari user berdasarkan google_id atau email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun baru
            $user = new User();
            $user->name              = $googleUser->getName();
            $user->email             = $googleUser->getEmail();
            $user->google_id         = $googleUser->getId();
            $user->avatar            = $googleUser->getAvatar();
            $user->email_verified_at = now();
            $user->save();
            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui data Google-nya
            $user->google_id = $googleUser->getId();
            $user->avatar    = $googleUser->getAvatar();
            $user->save();
        }

        // 5) Login-kan user
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // 6) Khusus user baru: email selamat datang + notifikasi ke admin (queue)
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $admin = User::where('level', 'admin')->first();
            $admin?->notify(new UserBaruNotification($user));
        }

        // 7) Tugas 3: setiap login kirim email pemberitahuan (queue)
        Mail::to($user->email)->send(
            new LoginBaruMail($user, $request->ip(), now()->format('d-m-Y H:i:s'))
        );

        return redirect()->intended(route('home'))
            ->with('success', 'Selamat datang, ' . $user->name . '!');
    }
}