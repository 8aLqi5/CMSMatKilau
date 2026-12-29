<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;

class AuthController extends Controller
{
    // 1. Papar login Page
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2. Proses log masuk
    public function login(Request $request)
    {
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // 1. Sahkan emel, kata laluan dan peranan yang dibenarkan
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
            'role'     => ['required', 'in:ict,guru,pk,panitia'],
        ]);

        // 2. Semak e-mel dan kata laluan
        if (Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();
            $user = Auth::user();

            $roleRoutes = [
                'ict'     => 'ict.dashboard',
                'guru'    => 'guru.dashboard',
                'pk'      => 'pk.dashboard',
                'panitia' => 'panitia.dashboard',
            ];

            $roleAliases = [
                'ict'     => ['ict', 'guru ict', 'staf ict'],
                'guru'    => ['guru', 'guru biasa', 'guru biasa (pdp)'],
                'pk'      => ['pk', 'penolong kanan'],
                'panitia' => ['panitia', 'ketua panitia'],
            ];

            $selectedRole = $credentials['role'];
            $userRoles = collect(explode(',', (string) $user->role))
                ->map(fn ($r) => strtolower(trim($r)))
                ->filter()
                ->values()
                ->all();

            $hasMatchingRole = collect($roleAliases[$selectedRole] ?? [$selectedRole])
                ->contains(fn ($alias) => in_array($alias, $userRoles, true));

            if (! $hasMatchingRole) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Peranan (role) yang anda pilih tidak sepadan dengan akaun ini.',
                ])->onlyInput('email', 'role');
            }

            return redirect()->route($roleRoutes[$selectedRole]);
        }

        // 5. Jika e-mel / kata laluan salah
        return back()->withErrors([
            'email' => 'Emel atau kata laluan yang anda masukkan tidak sah.',
        ])->onlyInput('email', 'role');
    }

    // 3. Papar forgot password
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Pautan baru sahaja diminta. Sila tunggu sebentar sebelum mencuba lagi.',
            ])->onlyInput('email');
        }

        return back()->with(
            'status',
            'Jika alamat emel itu berdaftar, pautan tetapan semula akan dihantar. Sila semak peti masuk anda.'
        );
    }

    public function showResetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $credentials = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $credentials,
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with(
                'status',
                'Kata laluan berjaya ditetapkan semula. Sila log masuk dengan kata laluan baharu.'
            );
        }

        return back()->withErrors([
            'email' => 'Pautan tetapan semula tidak sah atau telah tamat tempoh. Sila minta pautan baharu.',
        ])->onlyInput('email');
    }

    // 4. Kemaskini kata laluan dari halaman Profil (selepas log masuk)
    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required'         => 'Sila masukkan kata laluan semasa anda.',
            'current_password.current_password' => 'Kata laluan semasa tidak tepat.',
            'password.required'                 => 'Sila masukkan kata laluan baharu.',
            'password.min'                      => 'Kata laluan baharu mestilah sekurang-kurangnya 8 aksara.',
            'password.confirmed'                => 'Pengesahan kata laluan baharu tidak sepadan.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    // 5. Proses log keluar (Logout)
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}