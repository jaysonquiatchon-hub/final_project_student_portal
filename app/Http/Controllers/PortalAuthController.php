<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PortalAuthController extends Controller
{
    public function showStudentLogin(): View
    {
        return view('portal.login', [
            'portalTitle' => 'Student Login',
            'portalDescription' => 'Sign in to view your student information, courses, and grades.',
            'loginRoute' => 'student.login.submit',
            'isStudentLogin' => true,
        ]);
    }

    public function showAdminLogin(): View
    {
        return view('portal.login', [
            'portalTitle' => 'Administrator Login',
            'portalDescription' => 'Sign in to manage the student portal and enrollment applications.',
            'loginRoute' => 'admin.login.submit',
            'isStudentLogin' => false,
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('student.login')->with(
            'status',
            'Student portal accounts are created automatically after an enrollment application is approved. Check your email for your login details.',
        );
    }

    public function register(): RedirectResponse
    {
        return $this->create();
    }

    // ==========================================
    // PASSWORD RESET
    // ==========================================

    public function showLinkRequestForm(): View
    {
        return view('portal.passwords.email');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('portal.passwords.reset', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $resetRole = null;

        $status = Password::reset(
            $data,
            function (User $user, string $password) use (&$resetRole): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ]);

                $user->setRememberToken(Str::random(60));
                $user->save();

                $resetRole = $user->role;

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route($resetRole === 'admin' ? 'admin.login' : 'student.login')
                ->with('success', __($status));
        }

        return back()->withErrors([
            'email' => __($status),
        ]);
    }

    public function showPasswordChange(Request $request): View|RedirectResponse
    {
        if (! $request->user()->must_change_password) {
            return redirect()->route('student.dashboard');
        }

        return view('portal.password-change');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user->must_change_password) {
            return redirect()->route('student.dashboard');
        }

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $user->forceFill([
            'password' => $data['password'],
            'must_change_password' => false,
        ])->save();

        $user->enrollmentApplications()
            ->whereNotNull('sample_password')
            ->update(['sample_username' => null, 'sample_password' => null]);

        $request->session()->regenerate();

        return redirect()->route('student.dashboard')
            ->with('success', 'Your password has been changed successfully.');
    }

    // ==========================================
    // LOGIN
    // ==========================================

    public function studentLogin(Request $request): RedirectResponse
    {
        return $this->loginForRole($request, 'student');
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        return $this->loginForRole($request, 'admin');
    }

    // ==========================================
    // LOGOUT
    // ==========================================

    public function logout(Request $request): RedirectResponse
    {
        $wasAdmin = $request->user()?->role === 'admin';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($wasAdmin ? 'admin.login' : 'student.login')
            ->with('success', 'You have been signed out.');
    }

    // ==========================================
    // LOGIN VALIDATION
    // ==========================================

    private function loginForRole(Request $request, string $expectedRole): RedirectResponse
    {
        $identifierPrompt = $expectedRole === 'admin'
            ? 'email address'
            : 'email address or student ID';

        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => "Enter your {$identifierPrompt}.",
            'password.required' => 'Enter your password.',
        ]);

        $username = mb_strtolower(trim($credentials['username']));

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$username])
            ->first();

        if (! $user && $expectedRole === 'student') {
            $student = Student::query()
                ->whereRaw('LOWER(student_id) = ?', [$username])
                ->orWhereRaw('LOWER(student_number) = ?', [$username])
                ->first();

            $user = $student?->user;
        }

        if (
            ! $user
            || $user->role !== $expectedRole
            || ! Hash::check($credentials['password'], $user->password)
        ) {
            throw ValidationException::withMessages([
                'username' => $expectedRole === 'admin'
                    ? 'The email address or password is incorrect.'
                    : 'The email address/student ID or password is incorrect.',
            ]);
        }

        if ($expectedRole === 'student') {
            $student = $user->student;

            if (! $student || $student->status !== 'active') {
                throw ValidationException::withMessages([
                    'username' => $student
                        ? 'This student account is inactive or dropped and cannot sign in. Contact the administrator for help.'
                        : 'This account is not linked to a student profile. Contact the administrator for help.',
                ]);
            }
        }

        Auth::login($user);

        $request->session()->regenerate();
        $request->session()->put('portal_access', true);

        if ($expectedRole === 'student' && $user->must_change_password) {
            return redirect()->route('student.password.change');
        }

        return redirect()->route(
            $expectedRole === 'admin' ? 'dashboard' : 'student.dashboard'
        );
    }
}
