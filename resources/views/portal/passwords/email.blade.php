@extends('layouts.app')

@section('content')
<div class="auth-page d-flex align-items-center py-4 py-lg-5">
    <div class="row g-4 justify-content-center w-100">
        <div class="col-md-7 col-lg-5">
            <section class="card auth-card">
                <div class="card-body p-4 p-lg-5">

                    <div class="mb-4">
                        <p class="portal-eyebrow mb-2">Account Recovery</p>
                        <h2 class="h3 fw-bold mb-2">Forgot Password?</h2>
                        <p class="text-muted mb-0">
                            Enter the email address associated with your account.
                            We will provide a password reset link if the account exists.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control auth-form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="name@example.com"
                                autocomplete="email"
                                required
                                autofocus
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary fw-semibold py-2">
                                Send Password Reset Link
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('student.login') }}" class="small">
                            Back to Student Login
                        </a>
                        <span class="text-muted mx-2">|</span>
                        <a href="{{ route('admin.login') }}" class="small">
                            Administrator Login
                        </a>
                    </div>

                </div>
            </section>
        </div>
    </div>
</div>
@endsection