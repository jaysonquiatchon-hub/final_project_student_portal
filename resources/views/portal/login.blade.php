@extends('layouts.app')

@section('content')
<div class="auth-page d-flex align-items-center py-4 py-lg-5">
    <div class="row g-4 g-lg-5 align-items-stretch justify-content-center">
        <div class="col-md-5 col-lg-5">
            <section class="auth-intro d-flex align-items-center p-4 p-lg-5 h-100">
                <div class="auth-intro-content">
                    <span class="auth-icon mb-4" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3 4.5 6v5.5c0 4.4 3.2 7.7 7.5 9.5 4.3-1.8 7.5-5.1 7.5-9.5V6L12 3Z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>

                    <p class="text-uppercase small fw-semibold mb-2 opacity-75">
                        Student Information System
                    </p>

                    <h1 class="display-6 fw-bold mb-3">{{ $portalTitle }}</h1>

                    <p class="lead fs-6 mb-4 opacity-75">
                        {{ $portalDescription }}
                    </p>

                    <div class="d-flex align-items-start gap-3 small">
                        <span class="mt-1" aria-hidden="true">✓</span>
                        <span>Secure access to your portal and records.</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-md-7 col-lg-5">
            <section class="card auth-card h-100">
                <div class="card-body p-4 p-lg-5 d-flex flex-column justify-content-center">

                    <div class="mb-4">
                        <p class="portal-eyebrow mb-2">
                            {{ $isStudentLogin ? 'Student access' : 'Administrator access' }}
                        </p>

                        <h2 class="h3 fw-bold mb-2">Welcome back</h2>

                        <p class="text-muted mb-0">
                            Enter your account details to continue.
                        </p>
                    </div>

                    <form action="{{ route($loginRoute) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">
                                {{ $isStudentLogin ? 'Email address or student ID' : 'Email address' }}
                            </label>

                            <input
                                type="text"
                                name="username"
                                id="username"
                                class="form-control auth-form-control @error('username') is-invalid @enderror"
                                value="{{ old('username') }}"
                                placeholder="{{ $isStudentLogin ? 'name@example.com or student ID' : 'admin@example.com' }}"
                                autocomplete="username"
                                required
                                autofocus
                            >

                            @error('username')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password
                            </label>

                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control auth-form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter your password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    class="btn btn-outline-secondary"
                                    type="button"
                                    data-password-toggle="password"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                >
                                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </button>
                            </div>

                            @error('password')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="text-end mt-2">
                                <a href="{{ route('password.request') }}" class="small text-decoration-none">
                                    Forgot Password?
                                </a>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary fw-semibold py-2">
                                Sign in to portal
                            </button>
                        </div>
                    </form>

                    <div class="border-top mt-4 pt-4">
                        @if ($isStudentLogin)

                            <p class="small text-muted mb-3">
                                New to the portal? Start with an approved enrollment or check your application.
                            </p>

                            <div class="d-grid gap-2 auth-link-list">
                                <a href="{{ route('portal.register') }}" class="btn btn-outline-primary">
                                    Create student account
                                </a>

                                <a href="{{ route('enrollment.create') }}" class="btn btn-outline-secondary">
                                    Start an application
                                </a>

                                <a href="{{ route('enrollment.status') }}" class="btn btn-link btn-sm">
                                    Check application status
                                </a>
                            </div>

                            <p class="small text-center text-muted mt-4 mb-0">
                                Need staff access?
                                <a href="{{ route('admin.login') }}">
                                    Sign in to administrator portal
                                </a>
                            </p>

                        @else

                            <p class="small text-center text-muted mb-0">
                                Looking for student access?
                                <a href="{{ route('student.login') }}">
                                    Sign in to student portal
                                </a>
                            </p>

                        @endif
                    </div>

                </div>
            </section>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';

            button.setAttribute('aria-pressed', String(visible));
            button.setAttribute(
                'aria-label',
                visible ? 'Hide password' : 'Show password'
            );
        });
    });
</script>
@endsection