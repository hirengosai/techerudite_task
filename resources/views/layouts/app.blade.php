<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield("title")</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

</head>

<body>

<style>
    /* ===== NAVBAR STYLES ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .site-header {
        position: fixed;
        left: 0;
        right: 0;
        top: 0;
        height: 70px;
        background: linear-gradient(90deg, #0f172a 0%, #1e293b 100%);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        z-index: 1000;
    }

    .nav-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: #fff;
        text-decoration: none;
        transition: all 0.3s ease;
        letter-spacing: 0.5px;
    }

    .brand:hover {
        color: #06b6d4;
    }

    .nav-links {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .nav-link {
        padding: 0.5rem 1rem;
        border-radius: 6px;
        text-decoration: none;
        color: #e2e8f0;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 0.95rem;
        white-space: nowrap;
    }

    .nav-link:hover {
        transform: translateY(-2px);
        border-color: #06b6d4;
        color: #06b6d4;
        box-shadow: 0 8px 18px rgba(6, 182, 212, 0.2);
    }

    .nav-link.primary {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: #fff;
        border-color: #06b6d4;
    }

    .nav-link.primary:hover {
        box-shadow: 0 8px 18px rgba(6, 182, 212, 0.4);
        transform: translateY(-2px);
    }

    /* Dropdown Styles */
    .dropdown {
        position: relative;
    }

    .dropdown-toggle {
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .dropdown-toggle::after {
        content: "▾";
        font-size: 0.7rem;
        transition: transform 0.3s ease;
    }

    .dropdown.show .dropdown-toggle::after {
        transform: rotate(180deg);
    }

    .dropdown-menu {
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        background: #1e293b;
        color: #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        display: none;
        min-width: 220px;
        overflow: hidden;
        padding: 0.5rem 0;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .dropdown.show .dropdown-menu {
        display: block;
        animation: slideDown 0.2s ease-out;
    }

    .dropdown-item {
        display: block;
        padding: 0.75rem 1.25rem;
        color: #e2e8f0;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .dropdown-item:hover {
        background: #0f172a;
        color: #06b6d4;
        padding-left: 1.5rem;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mobile Menu Toggle */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        color: #fff;
        font-size: 1.5rem;
        cursor: pointer;
        flex-direction: column;
        gap: 0.4rem;
    }

    .mobile-menu-toggle span {
        width: 25px;
        height: 2px;
        background: #06b6d4;
        transition: all 0.3s ease;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .nav-container {
            padding: 0 1rem;
        }

        .brand {
            font-size: 1.25rem;
        }

        .nav-links {
            gap: 0.6rem;
            font-size: 0.9rem;
        }

        .nav-link {
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .mobile-menu-toggle {
            display: flex;
        }

        .nav-links.mobile-hidden {
            display: none;
        }

        .nav-links.mobile-show {
            position: absolute;
            top: 70px;
            left: 0;
            right: 0;
            background: #0f172a;
            flex-direction: column;
            gap: 0.3rem;
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0 0 8px 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .dropdown-menu {
            position: static;
            box-shadow: none;
            background: #1a1f2e;
            margin-top: 0.5rem;
            display: none;
        }

        .dropdown.show .dropdown-menu {
            display: block;
        }
    }

    /* Prevent content from hiding behind fixed header */
    body {
        padding-top: 70px;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Container */
    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Base Alert Styles */
    .alert {
        padding: 16px 20px;
        border-radius: 8px;
        margin-bottom: 25px;
        font-size: 15px;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        animation: slideDown 0.5s ease-out;
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Success Alert */
    .alert {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border-left: 5px solid #28a745;
    }

    /* Add icon effect for success */
    .alert::before {
        content: "✓";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background-color: #28a745;
        color: white;
        border-radius: 50%;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* Error Alert */
    .alert-error {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
        color: #721c24;
        border-left: 5px solid #dc3545;
    }

    /* Add icon effect for error */
    .alert-error::before {
        content: "✕";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background-color: #dc3545;
        color: white;
        border-radius: 50%;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* Close Button (Optional) */
    .alert-close {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        background: none;
        border: none;
        font-size: 20px;
        color: inherit;
        opacity: 0.6;
        cursor: pointer;
        padding: 5px 10px;
        transition: opacity 0.3s ease;
    }

    .alert-close:hover {
        opacity: 1;
    }

    /* Alert Fade Out Animation */
    .alert.fade-out {
        animation: fadeOut 0.5s ease-out forwards;
    }

    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }

    /* Alternative Alert Styles (Modern/Flat Design) */
    .alert.modern {
        border-left: none;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
    }

    .alert.modern {
        background: #28a745;
        color: white;
    }

    .alert-error.modern {
        background: #dc3545;
        color: white;
    }

    .alert.modern::before,
    .alert-error.modern::before {
        background-color: rgba(255, 255, 255, 0.3);
        color: white;
    }

    /* Warning Alert (Bonus) */
    .alert-warning {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        color: #856404;
        border-left: 5px solid #ffc107;
    }

    .alert-warning::before {
        content: "⚠";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background-color: #ffc107;
        color: #856404;
        border-radius: 50%;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* Info Alert (Bonus) */
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        color: #0c5460;
        border-left: 5px solid #17a2b8;
    }

    .alert-info::before {
        content: "ℹ";
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        background-color: #17a2b8;
        color: white;
        border-radius: 50%;
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    /* Responsive Design for Alerts */
    @media (max-width: 768px) {
        .container {
            padding: 0 15px;
        }

        .alert {
            padding: 14px 18px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .alert::before,
        .alert-error::before,
        .alert-warning::before,
        .alert-info::before {
            width: 22px;
            height: 22px;
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .container {
            padding: 0 12px;
        }

        .alert {
            padding: 12px 15px;
            font-size: 13px;
            border-radius: 6px;
            gap: 10px;
        }

        .alert::before,
        .alert-error::before,
        .alert-warning::before,
        .alert-info::before {
            width: 20px;
            height: 20px;
            font-size: 11px;
        }
    }

    /* Auto-dismiss progress bar (Optional) */
    .alert-progress {
        position: absolute;
        bottom: 0;
        left: 0;
        height: 3px;
        background: rgba(0, 0, 0, 0.2);
        border-radius: 0 0 8px 8px;
        animation: shrink 5s linear forwards;
    }

    @keyframes shrink {
        from {
            width: 100%;
        }
        to {
            width: 0%;
        }
    }

    /* Stacking Multiple Alerts */
    .alert + .alert {
        margin-top: -10px;
    }

    /* Pulse Animation for Important Alerts */
    .alert.pulse {
        animation: slideDown 0.5s ease-out, pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        50% {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
    }
</style>

<!-- Navbar -->
<header class="site-header">
    @if (Route::has('login') || Route::has('customer.login') || Route::has('admin.login'))
        <nav class="nav-container">
            <a href="{{ url('/') }}" class="brand">{{ config('app.name', 'TechErudite') }}</a>

            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            @auth
                <div class="nav-links" id="navLinks">
                    <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                    <div class="dropdown" id="profileDropdown">
                        <button type="button" class="nav-link dropdown-toggle" id="profileToggle" aria-haspopup="true" aria-expanded="false">Profile</button>
                        <div class="dropdown-menu" role="menu" aria-labelledby="profileToggle">
                            <a href="{{ url('/profile') }}" class="dropdown-item">My Profile</a>
                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <a href="{{ route('admin.logout') }}" class="dropdown-item">Admin Logout</a>
                            @else
                                <a href="{{ route('customer.logout') }}" class="dropdown-item">Logout</a>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="nav-links" id="navLinks">
                    @php
                        $loginRoutes = [];
                        if (Route::has('customer.login')) { $loginRoutes['Customer Login'] = route('customer.login'); }
                        if (Route::has('admin.login')) { $loginRoutes['Admin Login'] = route('admin.login'); }
                        if (Route::has('login')) { $loginRoutes['Log in'] = route('login'); }
                        $loginCount = count($loginRoutes);
                        if ($loginCount) { reset($loginRoutes); $firstUrl = current($loginRoutes); $firstLabel = key($loginRoutes); }
                    @endphp

                    @if($loginCount === 1)
                        <a href="{{ $firstUrl }}" class="nav-link">{{ $firstLabel }}</a>
                    @elseif($loginCount > 1)
                        <div class="dropdown" id="loginDropdown">
                            <button type="button" class="nav-link dropdown-toggle" id="loginToggle" aria-haspopup="true" aria-expanded="false">Login</button>
                            <div class="dropdown-menu" role="menu" aria-labelledby="loginToggle">
                                @foreach($loginRoutes as $label => $url)
                                    <a href="{{ $url }}" class="dropdown-item">{{ $label }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (Route::has('customer.register'))
                        <a href="{{ route('customer.register') }}" class="nav-link primary">Customer Register</a>
                    @endif

                    @if (Route::has('admin.register'))
                        <a href="{{ route('admin.register') }}" class="nav-link">Admin Register</a>
                    @endif

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link">Register</a>
                    @endif
                </div>
            @endauth
        </nav>
    @endif
</header>

    <div class="container">
        @session("success")
            <div class="alert" id="success-alert">
                 {{ session("success") }}
            </div>
        @endsession

        @session("error")
            <div class="alert alert-error" id="error-alert">
                {{ session("error") }}
            </div>
        @endsession

        @yield("content")

    </div>

<script>
    // Mobile Menu Toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const navLinks = document.getElementById('navLinks');

        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                navLinks.classList.toggle('mobile-hidden');
                navLinks.classList.toggle('mobile-show');
            });

            // Close menu when a link is clicked
            const links = navLinks.querySelectorAll('a');
            links.forEach(link => {
                link.addEventListener('click', function() {
                    navLinks.classList.remove('mobile-show');
                    navLinks.classList.add('mobile-hidden');
                });
            });
        }

        // Dropdown toggle for login menu
        const loginDropdown = document.getElementById('loginDropdown');
        if (loginDropdown) {
            const loginToggle = document.getElementById('loginToggle');

            loginToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                loginDropdown.classList.toggle('show');
                loginToggle.setAttribute('aria-expanded',
                    loginToggle.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'
                );
            });

            document.addEventListener('click', function(e) {
                if (!loginDropdown.contains(e.target)) {
                    loginDropdown.classList.remove('show');
                    loginToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }

        // Dropdown toggle for profile menu
        const profileDropdown = document.getElementById('profileDropdown');
        if (profileDropdown) {
            const profileToggle = document.getElementById('profileToggle');

            profileToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                profileDropdown.classList.toggle('show');
                profileToggle.setAttribute('aria-expanded',
                    profileToggle.getAttribute('aria-expanded') === 'true' ? 'false' : 'true'
                );
            });

            document.addEventListener('click', function(e) {
                if (!profileDropdown.contains(e.target)) {
                    profileDropdown.classList.remove('show');
                    profileToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>

</body>

</html>
