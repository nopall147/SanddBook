<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\SendOTPMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showRegister() {
        return view('auth.register');
    }

    /**
     * Langkah 1: Proses Registrasi Awal (Kirim OTP)
     */
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.'
        ]);

        // Generate 6 digit angka
        $otp = rand(100000, 999999);

        // Simpan data pendaftaran di Session (Password sudah di-Hash di sini)
        session([
            'registration_data' => [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'client',
            ],
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10), 
        ]);

        // Kirim Email
        try {
            Mail::to($request->email)->send(new SendOTPMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email. Pastikan koneksi internet/SMTP benar.']);
        }

        return redirect()->route('otp.view')->with('success', 'Kode OTP telah dikirim ke email Anda.');
    }

    /**
     * Langkah 2: Tampilan Input OTP
     */
    public function showOtpForm() {
        // Jika tidak ada data registrasi di session atau user sudah login, tendang balik
        if (!session()->has('registration_data')) {
            return redirect()->route('register');
        }
        
        if (Auth::check()) {
            return redirect('/');
        }

        return view('auth.otp');
    }

    /**
     * Langkah 3: Verifikasi OTP & Simpan ke Database
     */
    public function verifyOtp(Request $request) {
        $request->validate([
            'otp' => 'required|numeric|digits:6'
        ], [
            'otp.digits' => 'OTP harus berjumlah 6 digit.'
        ]);

        $sessionOtp = session('otp');
        $expiry = session('otp_expires_at');
        $data = session('registration_data');

        // Validasi keberadaan data session
        if (!$data) {
            return redirect()->route('register')->withErrors(['email' => 'Sesi habis, silakan daftar ulang.']);
        }

        // Cek apakah OTP benar dan belum expired
        if ($request->otp == $sessionOtp && Carbon::now()->lessThanOrEqualTo($expiry)) {
            
            // Simpan User ke Database secara resmi
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'is_verified' => true, 
            ]);

            // Bersihkan semua session terkait registrasi
            session()->forget(['registration_data', 'otp', 'otp_expires_at']);

            // Langsung login-kan user
            Auth::login($user);

            return redirect('/')->with('success', 'Selamat! Akun drgHotel Anda berhasil dibuat.');
        }

        return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kedaluwarsa.']);
    }

    /**
     * Login & Logout (Tetap menggunakan logika Anda yang sudah benar)
     */
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect()->route('admin.index');
            } elseif ($user->role === 'manager') {
                return redirect()->route('manager.index');
            }

            return redirect()->intended('/'); 
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}