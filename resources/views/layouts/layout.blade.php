<!DOCTYPE html>
<html lang="en">

<head>
    <title>@yield("title")</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
    /* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;
    min-height: 100vh;
}

/* Top Header */
.top-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* Navbar */
.navbar {
    padding: 0;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Menu */
.menu {
    list-style: none;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 15px;
    padding: 0;
    margin: 0;
}

.menu li {
    display: inline-block;
}

.menu li a {
    display: block;
    padding: 18px 25px;
    color: white;
    text-decoration: none;
    font-size: 15px;
    font-weight: 600;
    transition: all 0.3s ease;
    border-radius: 6px;
    position: relative;
}

.menu li a:hover {
    background-color: rgba(255, 255, 255, 0.15);
    transform: translateY(-2px);
}

.menu li a:active {
    transform: translateY(0);
}

/* Active Link Style (optional) */
.menu li a.active {
    background-color: rgba(255, 255, 255, 0.2);
}

/* Body Content */
.body-content {
    padding: 40px 0;
    min-height: calc(100vh - 70px);
}

.body-content .container {
    background-color: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Alert Styles */
.alert {
    background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
    color: #155724;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    font-size: 15px;
    font-weight: 500;
    border-left: 4px solid #28a745;
    box-shadow: 0 3px 10px rgba(40, 167, 69, 0.2);
    animation: slideDown 0.5s ease-out;
    position: relative;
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

/* Alert Auto-hide Animation */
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

/* Responsive Design */
@media (max-width: 768px) {
    .menu {
        gap: 5px;
    }

    .menu li a {
        padding: 15px 18px;
        font-size: 14px;
    }

    .body-content {
        padding: 25px 0;
    }

    .body-content .container {
        padding: 20px;
    }

    .alert {
        padding: 12px 15px;
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 15px;
    }

    .menu {
        justify-content: center;
        gap: 0;
    }

    .menu li a {
        padding: 12px 15px;
        font-size: 13px;
    }

    .body-content .container {
        padding: 15px;
        border-radius: 8px;
    }
}

/* Optional: Add hover effect for logout button specifically */
.menu li:last-child a {
    background-color: rgba(255, 255, 255, 0.1);
}

.menu li:last-child a:hover {
    background-color: rgba(231, 76, 60, 0.9);
    color: white;
}

/* Optional: Mobile Menu Toggle (if needed for hamburger menu) */
.menu-toggle {
    display: none;
    background: none;
    border: none;
    color: white;
    font-size: 24px;
    cursor: pointer;
    padding: 10px;
}

@media (max-width: 576px) {
    .menu-toggle {
        display: block;
    }

    .menu {
        display: none;
        flex-direction: column;
        width: 100%;
        position: absolute;
        top: 100%;
        left: 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 10px 0;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .menu.active {
        display: flex;
    }

    .menu li {
        width: 100%;
    }

    .menu li a {
        width: 100%;
        text-align: center;
        border-radius: 0;
    }
}
    </style>
        <link rel="stylesheet" href="">

    </head>

<body>

    <header class="top-header">
        <nav class="navbar">
            <div class="container">
                <ul class="menu">
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.logout') }}">Logout</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <div class="body-content">
        <div class="container">
            @session("success")
                <div class="alert" id="success-alert">
                    {{ session("success") }}
                </div>
            @endsession

            @yield("content")
        </div>
    </div>

</body>

</html>
