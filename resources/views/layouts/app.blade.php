<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Online Shop') }}</title>

    <!-- Breeze CSS and JavaScript -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Your custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/homePageStyle.css') }}">
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">

</head>

<body>

    <!-- Your Online Shop Navbar -->
    <header>
        <div class="header-container">

            <div id="logo-and-text">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Online Shop Logo"
                     height="50"
                     width="50">

                <p class="company-name">الحمزه آنلاین پلورنځی</p>
            </div>

            <input type="checkbox" id="menu-toggle">
            <label for="menu-toggle" class="menu-icon">☰</label>

            <nav aria-label="Main Navigation">
                <ul>
                    <li><a href="{{ url('/') }}">کورپاڼه</a></li>
                    <li><a href="{{ route('shop.index') }}">محصولات</a></li>
                    <li><a href="{{ route('admin.categories.index') }}">کتګورۍ</a></li>
                    <li><a href="{{ url('/about') }}">زموږ په اړه</a></li>

                    @guest
                        <li class="auth-links">
                            <a href="{{ route('login') }}" class="btn-login">ننوتل</a>
                            <a href="{{ route('register') }}" class="btn-register">حساب جوړول</a>
                        </li>
                    @endguest

                    @auth
                        <a href="{{ route('profile.edit') }}" class="user-account">
                            <span class="user-icon">👤</span>
                            <span>{{ Auth::user()->name }}</span>
                        </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-login">وتل</button>
                            </form>
                        </li>
                    @endauth

                </ul>
            </nav>

        </div>
    </header>

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">

            <div class="footer-box">
                <h3>اړیکه</h3>
                <p>📍 کابل، افغانستان</p>
                <p>📧 info@example.com</p>
            </div>

            <div class="footer-box">
                <h3>زموږ په اړه</h3>
                <p>زموږ په آنلاین پلورنځي کې د بېلابېلو محصولاتو پیرود وکړئ.</p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; 2026 زموږ آنلاین پلورنځی - ټول حقوق خوندي دي.</p>
        </div>
    </footer>

</body>
</html>
