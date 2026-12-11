@extends('layouts.app')

@section('content')
<div class="auth-page d-flex align-items-center py-4 py-lg-5">
    <div class="row g-4 justify-content-center w-100">
        <div class="col-md-7 col-lg-5">
            <section class="card auth-card">
                <div class="card-body p-4 p-lg-5">

                    <div class="mb-4">
                        <p class="portal-eyebrow mb-2">Account Recovery</p>
                        <h2 class="h3 fw-bold mb-2">Reset Password</h2>
                        <p class="text-muted mb-0">
                            Enter your new password below to regain access to your account.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf

                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control auth-form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $email) }}"
                                autocomplete="email"
                                required
                                readonly
                            >

                            @error('email')
                                <div class="d-block invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                New Password
                            </label>

                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control auth-form-control @error('password') is-invalid @enderror"
                                    placeholder="Enter your new password"
                                    autocomplete="new-password"
                                    required
                                >
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle="password" aria-label="Show new password" aria-pressed="false">
                                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>

                            @error('password')
                                <div class="d-block invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">
                                Confirm New Password
                            </label>

                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control auth-form-control"
                                    placeholder="Confirm your new password"
                                    autocomplete="new-password"
                                    required
                                >
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle="password_confirmation" aria-label="Show password confirmation" aria-pressed="false">
                                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary fw-semibold py-2">
                                Reset Password
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('student.login') }}" class="small">
                            Back to Login
                        </a>
                    </div>

                </div>
            </section>
        </div>
    </div>
</div>
@endsection