<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div id="app" class="d-flex" style="min-height: 100vh;">
        <div
            class="d-flex flex-column shrink-0 p-3 text-bg-dark"
            style="width: 280px"
        >
            <a
                href="/"
                class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none"
            >
                <svg
                    class="bi pe-none me-2"
                    width="40"
                    height="32"
                    aria-hidden="true"
                >
                    <use xlink:href="#bootstrap"></use>
                </svg>
                <span class="fs-4">Sistem Transaksi</span>
            </a>
            <hr />
            <ul class="nav nav-pills flex-column mb-auto">
                @if(auth()->user()->hasRole('staff'))
                    <li class="nav-item">
                        <a href="{{ route('transaction-submission.create') }}" class="nav-link {{ request()->routeIs('transaction-submission.create') ? 'active' : 'text-white' }}">
                            <i class="bi bi-credit-card-2-front"></i>
                            Pengajuan Transaksi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('transaction-submission.history') }}" class="nav-link {{ request()->routeIs(['transaction-submission.history', 'transaction-submission.show']) ? 'active' : 'text-white' }}">
                            <i class="bi bi-info-circle"></i>
                            Status Pengajuan
                        </a>
                    </li>
                @elseif(auth()->user()->hasRole('supervisor'))
                    <li>
                        <a href="{{ route('approvals.index') }}" class="nav-link {{ request()->routeIs('approvals.*') ? 'active' : 'text-white' }}">
                            <i class="bi bi-card-checklist"></i>
                            Daftar Pengajuan
                        </a>
                    </li>
                @elseif(auth()->user()->hasRole(['manager', 'direktur']))
                    <li>
                        <a href="{{ route('approvals.index') }}" class="nav-link {{ request()->routeIs('approvals.*') ? 'active' : 'text-white' }}">
                            <i class="bi bi-card-checklist"></i>
                            Daftar Pengajuan
                        </a>
                    </li>
                @elseif(auth()->user()->hasRole('finance'))
                    <li>
                        <a href="{{ route('transaction-submission.waiting-payment') }}" class="nav-link {{ request()->routeIs('transaction-submission.waiting-payment') ? 'active' : 'text-white' }}">
                            <i class="bi bi-check-circle"></i>
                            Menunggu Pembayaran
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('budgets.index') }}" class="nav-link {{ request()->routeIs('budgets.*') ? 'active' : 'text-white' }}">
                            <i class="bi bi-cash-coin"></i>
                            Saldo
                        </a>
                    </li>
                @endif
            </ul>
            <hr />
            <div class="dropdown">
                <a
                    href="#"
                    class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <img
                        src="https://github.com/mdo.png"
                        alt=""
                        width="32"
                        height="32"
                        class="rounded-circle me-2"
                    />
                    <strong>{{ auth()->user()->name }}</strong>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                    <li>
                        <a
                            class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();"
                        >
                            Sign out
                        </a>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </ul>
            </div>
        </div>

        <main class="flex-grow-1 p-4 bg-light overflow-y-auto" style="height: 100vh;">
            @yield('content')
        </main>

        <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 11">
            <div id="liveToast" class="toast align-items-center text-white {{ session('error') ? 'bg-danger' : 'bg-success' }} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') ?? session('error') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success') || session('error'))
            const toastElement = document.getElementById('liveToast');
            const toast = new window.bootstrap.Toast(toastElement);
            toast.show();
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
