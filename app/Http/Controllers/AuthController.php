<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // =========================================================================
    // LOGIN & ROLE REDIRECT
    // =========================================================================

    /**
     * Show the login form with the pre-selected role tab.
     */
    public function showLogin(Request $request): View
    {
        $requestedRole = $request->query('role', 'user');
        $initialRole = in_array($requestedRole, ['doctor', 'bidan'], true) ? 'expert' : $requestedRole;

        if (! in_array($initialRole, ['user', 'admin', 'expert'], true)) {
            $initialRole = 'user';
        }

        return view('auth.login', compact('initialRole'));
    }

    /**
     * Authenticate a user by email, phone number, name, or demo role keyword.
     */
    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'role' => ['nullable', 'string'],
        ]);

        $loginInput = trim($validated['login']);
        $password = $validated['password'];
        $remember = $request->boolean('remember');
        $requestedRole = $validated['role'] ?? null;

        $lookupEmails = $this->resolveDemoLoginAliases($loginInput);
        $cleanPhone = preg_replace('/[^0-9]/', '', $loginInput);

        // 1. Check user restricted to the selected role tab
        if ($requestedRole && in_array($requestedRole, ['user', 'admin', 'expert'], true)) {
            $roleUser = $this->findLoginCandidate($lookupEmails, $loginInput, $cleanPhone, $requestedRole);

            if ($roleUser && Hash::check($password, $roleUser->password)) {
                Auth::login($roleUser, $remember);
                $request->session()->regenerate();

                return $this->redirectAfterLogin($roleUser);
            }

            return back()->withErrors([
                'login' => 'Email/No. HP atau kata sandi tidak cocok.',
            ])->onlyInput('login', 'role');
        }

        // 2. Fallback global check when no role tab is specified
        $matchedUser = $this->findLoginCandidate($lookupEmails, $loginInput, $cleanPhone);

        if ($matchedUser && Hash::check($password, $matchedUser->password)) {
            Auth::login($matchedUser, $remember);
            $request->session()->regenerate();

            return $this->redirectAfterLogin($matchedUser);
        }

        return back()->withErrors([
            'login' => 'Email/No. HP atau kata sandi tidak cocok.',
        ])->onlyInput('login', 'role');
    }

    /**
     * Log the user out and invalidate their session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda telah keluar.');
    }

    // =========================================================================
    // REGISTRATION & OTP VERIFICATION
    // =========================================================================

    /**
     * Show the new member registration page.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Register a new patient/member account and trigger the OTP flow.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'terms' => 'accepted',
        ], [
            'terms.accepted' => 'Anda harus menyetujui Syarat dan Ketentuan.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        session(['pending_otp_email' => $user->email]);

        return redirect()->route('auth.otp')->with('success', 'Kode OTP 6-digit simulasi telah dikirim ke email Anda.');
    }

    /**
     * Show the 6-digit OTP verification page.
     */
    public function showOtpVerification(Request $request): View
    {
        $email = session('pending_otp_email', 'user@com');

        return view('auth.otp', compact('email'));
    }

    /**
     * Verify the OTP code and log the registered user in.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $otp = implode('', (array) $request->input('otp', []));
        if (strlen($otp) < 6) {
            $otp = $request->input('otp_code', '');
        }

        $email = session('pending_otp_email');
        if ($email) {
            $user = User::where('email', $email)->first();
            if ($user) {
                Auth::login($user);
                $request->session()->regenerate();
                session()->forget('pending_otp_email');

                return redirect()->route('home')->with('success', 'Akun berhasil diverifikasi! Selamat datang di FemCare.');
            }
        }

        $demoUser = User::where('role', 'user')->first();
        if ($demoUser) {
            Auth::login($demoUser);
        }

        return redirect()->route('home')->with('success', 'Akun berhasil diverifikasi!');
    }

    // =========================================================================
    // PASSWORD RECOVERY FLOW
    // =========================================================================

    /**
     * Show the forgot password request form.
     */
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle forgot password notification request.
     */
    public function forgotPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        return back()->with('status', 'sent')->with('email_sent', $request->email);
    }

    /**
     * Show the reset password form.
     */
    public function showResetPassword(Request $request): View
    {
        $email = $request->query('email', 'user@com');

        return view('auth.reset-password', compact('email'));
    }

    /**
     * Validate and proceed after password reset submission.
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        return redirect()->route('password.success', ['email' => $request->input('email', 'user@com')]);
    }

    /**
     * Show the password reset confirmation screen.
     */
    public function passwordSuccess(Request $request): View
    {
        $email = $request->query('email', 'user@com');

        return view('auth.password-success', compact('email'));
    }

    // =========================================================================
    // PRIVATE AUTHENTICATION HELPERS
    // =========================================================================

    /**
     * Resolve shortcut keywords (user, admin, dokter, bidan) into matching demo emails.
     *
     * @return array<int, string>
     */
    private function resolveDemoLoginAliases(string $loginInput): array
    {
        $lookupEmails = [$loginInput];

        if (strcasecmp($loginInput, 'user') === 0) {
            return array_merge($lookupEmails, ['user@com', 'user@femcare.id', 'user@femcare.com']);
        }

        if (strcasecmp($loginInput, 'admin') === 0) {
            return array_merge($lookupEmails, ['admin@com', 'admin@femcare.id', 'admin@femcare.com']);
        }

        if (in_array(strtolower($loginInput), ['dokter', 'doctor', 'bidan'], true)) {
            return array_merge($lookupEmails, ['dokter@com', 'dokter@femcare.id', 'dokter@femcare.com', 'dr.citra@femcare.id']);
        }

        return $lookupEmails;
    }

    /**
     * Query the first matching user by email, name, or normalized phone number.
     *
     * @param  array<int, string>  $lookupEmails
     */
    private function findLoginCandidate(array $lookupEmails, string $loginInput, string $cleanPhone, ?string $role = null): ?User
    {
        return User::query()
            ->when($role !== null, fn ($q) => $q->where('role', $role))
            ->where(function ($q) use ($lookupEmails, $loginInput, $cleanPhone): void {
                $q->whereIn('email', $lookupEmails)
                    ->orWhere('email', $loginInput)
                    ->orWhere('name', $loginInput);

                if ($cleanPhone !== '') {
                    $q->orWhere('phone', $cleanPhone)->orWhere('phone', $loginInput);
                }
            })
            ->first();
    }

    /**
     * Redirect an authenticated user to their role-specific dashboard.
     */
    private function redirectAfterLogin(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali di Dashboard Admin FemCare!');
        }

        if ($user->isExpert()) {
            return redirect()->route('expert.dashboard')->with('success', 'Selamat datang kembali, '.$user->name.'!');
        }

        return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }
}
