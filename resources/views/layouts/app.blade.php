<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            color-scheme: light;
            --portal-dark: #432A19;
            --portal-primary: #783F1D;
            --portal-accent: #FF7D24;
            --portal-apricot: #FFBF78;
            --portal-soft: #FFF0AA;
            --portal-background: #FFFAF4;
            --portal-border: #EAD6C3;
            --portal-ink: var(--portal-dark);
            --bs-primary: var(--portal-primary);
            --bs-primary-rgb: 120, 63, 29;
            --bs-primary-text-emphasis: var(--portal-dark);
            --bs-primary-bg-subtle: var(--portal-soft);
            --bs-primary-border-subtle: var(--portal-apricot);
            --bs-body-color: var(--portal-ink);
            --bs-body-bg: var(--portal-background);
            --bs-secondary-color: rgb(67 42 25 / 70%);
            --bs-border-color: var(--portal-border);
            --bs-link-color: var(--portal-primary);
            --bs-link-hover-color: var(--portal-dark);
            --bs-focus-ring-color: rgb(255 125 36 / 25%);
        }

        body {
            min-height: 100vh;
            color: var(--portal-ink);
            background: linear-gradient(180deg, var(--portal-soft) 0, var(--portal-background) 22rem);
        }

        .portal-navbar {
            background: linear-gradient(110deg, var(--portal-dark), var(--portal-primary) 100%);
            border-bottom: 3px solid var(--portal-accent);
            box-shadow: 0 .4rem 1.5rem rgb(67 42 25 / 14%);
        }

        .portal-nav-link {
            border-bottom: 2px solid transparent;
            color: rgb(255 240 170 / 80%);
            padding: .5rem .25rem;
            text-decoration: none;
        }

        .portal-nav-link:hover,
        .portal-nav-link.active {
            border-bottom-color: var(--portal-accent);
            color: var(--portal-soft);
        }

        .card {
            border-radius: 1.1rem;
            border-color: var(--portal-border);
            background-color: var(--portal-background);
        }

        .dashboard-stat-card {
            border: 1px solid var(--portal-border);
            box-shadow: 0 .35rem 1.25rem rgb(67 42 25 / 6%);
            transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
        }

        .dashboard-stat-card:hover {
            border-color: var(--portal-apricot);
            box-shadow: 0 .7rem 1.6rem rgb(67 42 25 / 12%);
            transform: translateY(-2px);
        }

        .auth-card {
            border: 1px solid var(--portal-border);
            box-shadow: 0 1rem 3rem rgb(67 42 25 / 12%);
        }

        .btn-primary {
            border-color: var(--portal-primary);
            background: var(--portal-primary);
        }

        .btn-primary:hover,
        .btn-primary:focus-visible {
            border-color: var(--portal-dark);
            background: var(--portal-dark);
        }

        .btn-outline-secondary {
            --bs-btn-color: var(--portal-primary);
            --bs-btn-border-color: var(--portal-border);
            --bs-btn-hover-color: var(--portal-dark);
            --bs-btn-hover-bg: var(--portal-soft);
            --bs-btn-hover-border-color: var(--portal-apricot);
            --bs-btn-active-bg: var(--portal-apricot);
            --bs-btn-active-border-color: var(--portal-apricot);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--portal-accent);
            box-shadow: 0 0 0 .25rem var(--bs-focus-ring-color);
        }

        .bg-light {
            background-color: var(--portal-background) !important;
        }

        :focus-visible {
            outline: 3px solid var(--portal-accent);
            outline-offset: 2px;
        }

        .portal-main {
            padding-bottom: 3rem;
        }

        .portal-page-header {
            padding: 1.5rem 1.75rem;
            border: 1px solid var(--portal-border);
            border-radius: 1.1rem;
            background: linear-gradient(120deg, var(--portal-background), var(--portal-soft));
            box-shadow: 0 .35rem 1.25rem rgb(67 42 25 / 5%);
        }

        .portal-eyebrow {
            color: var(--portal-primary);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .portal-section-card {
            border: 1px solid var(--portal-border);
            box-shadow: 0 .35rem 1.25rem rgb(67 42 25 / 5%);
        }

        .portal-section-card .card-header {
            border-bottom-color: var(--portal-border);
            background: var(--portal-background);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-striped-bg: var(--portal-background);
            --bs-table-hover-bg: var(--portal-soft);
        }

        .table thead th {
            color: var(--portal-primary);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .auth-page {
            min-height: calc(100vh - 7rem);
        }

        .auth-intro {
            position: relative;
            overflow: hidden;
            min-height: 25rem;
            border-radius: 1.25rem;
            background: linear-gradient(145deg, var(--portal-dark), var(--portal-primary));
            box-shadow: 0 1rem 3rem rgb(67 42 25 / 18%);
            color: var(--portal-soft);
        }

        .auth-intro::after {
            position: absolute;
            right: -5rem;
            bottom: -7rem;
            width: 18rem;
            height: 18rem;
            border: 1px solid rgb(255 240 170 / 13%);
            border-radius: 50%;
            box-shadow: 0 0 0 2rem rgb(255 240 170 / 5%), 0 0 0 4rem rgb(255 240 170 / 4%);
            content: "";
            pointer-events: none;
        }

        .auth-intro-content {
            position: relative;
            z-index: 1;
        }

        .auth-icon {
            display: inline-flex;
            width: 3.25rem;
            height: 3.25rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgb(255 240 170 / 25%);
            border-radius: 1rem;
            background: rgb(255 240 170 / 12%);
            color: var(--portal-soft);
        }

        .auth-icon svg {
            width: 1.6rem;
            height: 1.6rem;
        }

        .auth-form-control {
            min-height: 3rem;
            border-radius: .7rem;
        }

        .auth-card .input-group > .btn {
            min-height: 3rem;
        }

        .auth-form-control::placeholder {
            color: rgb(120 63 29 / 60%);
        }

        .auth-link-list .btn {
            min-height: 2.5rem;
        }

        .student-overview {
            background: linear-gradient(120deg, var(--portal-background), var(--portal-soft));
        }

        .student-avatar {
            flex: 0 0 auto;
            border: 3px solid var(--portal-background);
            box-shadow: 0 .2rem .8rem rgb(67 42 25 / 14%);
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }

        @media (max-width: 767.98px) {
            .portal-page-header {
                padding: 1.25rem;
            }

            .auth-intro {
                min-height: auto;
            }
        }
    </style>
</head>
<body>

    {{-- Hide the navigation bar on password recovery pages --}}
    @unless(request()->routeIs('password.request', 'password.reset'))
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-dark portal-navbar mb-4">
            <div class="container">
                <span class="navbar-brand fw-semibold">Student Portal</span>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#portal-navigation"
                    aria-controls="portal-navigation"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="portal-navigation">
                    <div class="navbar-nav me-auto gap-lg-3">
                        @guest
                            @unless(request()->routeIs('student.login', 'admin.login'))
                                <a href="{{ route('student.login') }}" class="nav-link portal-nav-link">Student Login</a>
                                <a href="{{ route('enrollment.create') }}" class="nav-link portal-nav-link">Apply for Enrollment</a>
                                <a href="{{ route('enrollment.status') }}" class="nav-link portal-nav-link">Check Application Status</a>
                            @endunless
                        @endguest

                        @auth
                            <a
                                href="{{ auth()->user()?->role === 'student' ? route('student.dashboard') : route('dashboard') }}"
                                @class(['nav-link', 'portal-nav-link', 'active' => request()->routeIs('dashboard', 'student.dashboard')])
                                @if (request()->routeIs('dashboard', 'student.dashboard')) aria-current="page" @endif
                            >Dashboard</a>
                        @endauth

                        @unless(auth()->user()?->role === 'student' || request()->routeIs('student.login', 'admin.login'))
                            <a
                                href="{{ auth()->user()?->role === 'admin' ? route('courses.index') : route('catalog.courses.index') }}"
                                @class(['nav-link', 'portal-nav-link', 'active' => request()->routeIs('courses.*', 'catalog.courses.index')])
                                @if (request()->routeIs('courses.*', 'catalog.courses.index')) aria-current="page" @endif
                            >Courses</a>
                        @endunless

                        @if(auth()->user()?->role === 'admin')
                            <a
                                href="{{ route('admin.enrollment-applications.index') }}"
                                @class(['nav-link', 'portal-nav-link', 'active' => request()->routeIs('admin.enrollment-applications.*')])
                                @if (request()->routeIs('admin.enrollment-applications.*')) aria-current="page" @endif
                            >Enrollment Applications</a>

                            <a
                                href="{{ route('students.index') }}"
                                @class(['nav-link', 'portal-nav-link', 'active' => request()->routeIs('students.*')])
                                @if (request()->routeIs('students.*')) aria-current="page" @endif
                            >Students</a>
                        @endif
                    </div>

                    @auth
                        <form action="{{ route('portal.logout') }}" method="POST" class="d-inline ms-auto">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </nav>
    @endunless

    <!-- Main Container -->
    <main class="container portal-main">
        <!-- Dynamic Page Content -->
        @yield('content')
    </main>

    @php
        $flashMessages = collect([
            ['id' => 'success-toast', 'type' => 'success', 'message' => session('success'), 'delay' => 2000],
            ['id' => 'warning-toast', 'type' => 'warning', 'message' => session('warning'), 'delay' => 6000],
            ['id' => 'error-toast', 'type' => 'danger', 'message' => session('error'), 'delay' => 8000],
            ['id' => 'status-toast', 'type' => 'info', 'message' => session('status'), 'delay' => 6000],
            ['id' => 'message-toast', 'type' => 'info', 'message' => session('message'), 'delay' => 6000],
        ])->filter(fn (array $flashMessage): bool => filled($flashMessage['message']));

        $validationMessages = $errors->all();

        if ($validationMessages !== []) {
            $flashMessages->push([
                'id' => 'validation-errors-toast',
                'type' => 'danger',
                'messages' => $validationMessages,
                'delay' => 8000,
            ]);
        }
    @endphp

    @if ($flashMessages->isNotEmpty())
        <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1090; max-width: 100vw;">
            @foreach ($flashMessages as $flashMessage)
                <div
                    id="{{ $flashMessage['id'] }}"
                    class="toast portal-flash-toast text-bg-{{ $flashMessage['type'] }} border-0"
                    role="{{ $flashMessage['type'] === 'danger' ? 'alert' : 'status' }}"
                    aria-live="{{ $flashMessage['type'] === 'danger' ? 'assertive' : 'polite' }}"
                    aria-atomic="true"
                    data-bs-autohide="true"
                    data-bs-delay="{{ $flashMessage['delay'] }}"
                >
                    <div class="d-flex">
                        <div class="toast-body">
                            @if (isset($flashMessage['messages']))
                                <strong>Please review the following:</strong>
                                <ul class="mb-0 mt-1">
                                    @foreach ($flashMessage['messages'] as $validationMessage)
                                        <li>{{ $validationMessage }}</li>
                                    @endforeach
                                </ul>
                            @else
                                {{ $flashMessage['message'] }}
                            @endif
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Bootstrap 5 JavaScript Bundle -->
    <script>
        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const button = event.target.closest('[data-password-toggle]');
            if (!button) {
                return;
            }

            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) {
                return;
            }

            const visible = input.type === 'password';
            input.type = visible ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(visible));
            button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
        });

        document.querySelectorAll('[data-live-search]').forEach((input) => {
            const form = input.form;
            if (!form) {
                return;
            }

            let timeout;
            input.addEventListener('input', () => {
                window.clearTimeout(timeout);
                const query = input.value.trim();
                const minLength = Number(input.dataset.liveSearchMinLength ?? 2);

                if (query.length > 0 && Array.from(query).length < minLength) {
                    return;
                }

                timeout = window.setTimeout(() => form.requestSubmit(), 250);
            });
        });

        document.querySelectorAll('[data-auto-submit]').forEach((input) => {
            input.addEventListener('change', () => input.form?.requestSubmit());
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @if ($flashMessages->isNotEmpty())
        <script>
            document.querySelectorAll('.portal-flash-toast').forEach((toast) => {
                bootstrap.Toast.getOrCreateInstance(toast).show();
            });
        </script>
    @endif
</body>
</html>