<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ProdiUnit;
use App\Rules\RecaptchaV2;

class AuthController extends Controller
{
    // Menampilkan Form Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
            'g-recaptcha-response' => [
                'required',
                'string',
                'max:4096',
                new RecaptchaV2(),
            ],
        ], [
            // Pesan error validasi
            'g-recaptcha-response.required' =>
                'Silakan centang verifikasi reCAPTCHA.',
        ]);

        $loginType = filter_var($request->input('username'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $request->input('username'),
            'password' => $request->input('password'),
        ];

        $remember = $request->has('remember');

        try {
            if (Auth::attempt($credentials, $remember)) {
                $request->session()->regenerate();

                // Dashboard sesuai role user
                if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
                    return redirect()->intended(route('admin.dashboard'));
                }

                return redirect()->intended(route('user.dashboard'));
            }
        } catch (\RuntimeException $e) {
            // Tangani jika ada data di database yang diisi password polos / belum di-hash dengan Bcrypt
            $user = User::where($loginType, $request->input('username'))->first();
            if ($user && ($user->password === $request->input('password') || (isset($user->plain_password) && $user->plain_password === $request->input('password')))) {
                $user->password = Hash::make($request->input('password'));
                if (isset($user->plain_password)) {
                    $user->plain_password = $request->input('password');
                }
                $user->save();

                Auth::login($user, $remember);
                $request->session()->regenerate();

                if (in_array($user->role, ['admin', 'super_admin'])) {
                    return redirect()->intended(route('admin.dashboard'));
                }

                return redirect()->intended(route('user.dashboard'));
            }

            return back()->withErrors([
                'username' => 'Format password di database tidak valid. Pastikan password telah di-hash dengan Bcrypt.',
            ])->onlyInput('username');
        }

        return back()->withErrors([
            'username' => 'Username atau password yang dimasukkan salah.',
        ])->onlyInput('username');
    }

    // Menampilkan Form Register
    public function showRegister()
    {
        $prodiList = ProdiUnit::where('nama_prodi_unit', 'not like', '%humas%')->get();
        return view('auth.register', compact('prodiList'));
    }

    // Proses Register
    public function register(Request $request)
    {
        // Normalisasi format email menjadi lowercase
        $request->merge(['email' => strtolower(trim($request->email))]);

        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nim_nik' => ['required', 'string', 'max:30'],
            'prodi_unit_id' => ['required', 'exists:prodi_unit,id'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
                'regex:/^[a-zA-Z0-9._%+-]+@([a-zA-Z0-9-]+\.)*telkomuniversity\.ac\.id$/i'
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'confirmed',
            ],
            'g-recaptcha-response' => [
                'required',
                'string',
                'max:4096',
                new RecaptchaV2(),
            ],
        ], [
            'email.regex' => 'Email harus menggunakan domain resmi Telkom University (@...telkomuniversity.ac.id).',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus kombinasi huruf besar, huruf kecil, angka, dan simbol.',
            'g-recaptcha-response.required' =>
                'Silakan centang verifikasi reCAPTCHA.',
        ]);

        User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'plain_password' => $request->password,
            'nama_lengkap' => $request->nama,
            'nim_nik' => $request->nim_nik,
            'prodi_unit_id' => $request->prodi_unit_id,
            'role' => 'pengaju', // Default role untuk pendaftar baru
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Tampilkan Halaman Lupa Password
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Proses Reset Password
    public function resetPassword(Request $request)
    {
        $request->merge(['email' => strtolower(trim($request->email))]);

        $request->validate([
            'username' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).+$/',
                'confirmed',
            ],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus kombinasi huruf besar, huruf kecil, angka, dan simbol.',
        ]);

        $user = User::where('username', $request->username)
            ->where('email', $request->email)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'username' => 'Username dan email tidak cocok atau tidak ditemukan.',
            ])->withInput($request->only('username', 'email'));
        }

        $user->password = Hash::make($request->password);
        $user->plain_password = $request->password;
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
