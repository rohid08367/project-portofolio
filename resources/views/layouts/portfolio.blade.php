<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Rohid Arkan Portfolio' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a1a;
            color: white;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background-color: #2a2a2a;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .nav-menu {
            list-style: none;
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: #ccc;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background-color: #007acc;
            color: white;
        }

        .nav-link i {
            margin-right: 12px;
            width: 20px;
        }

        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 2rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem;
        }

        .social-links a {
            color: #ccc;
            font-size: 1.2rem;
            transition: color 0.3s ease;
            text-decoration: none;
        }

        .social-links a:hover {
            color: #007acc;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <nav>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ $active == 'home' ? 'active' : '' }}">
                        <i>🏠</i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link {{ $active == 'about' ? 'active' : '' }}">
                        <i>👤</i> Tentang
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('skills') }}" class="nav-link {{ $active == 'skills' ? 'active' : '' }}">
                        <i>🛠️</i> Keahlian
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('portfolio') }}" class="nav-link {{ $active == 'portfolio' ? 'active' : '' }}">
                        <i>💼</i> Portofolio
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact') }}" class="nav-link {{ $active == 'contact' ? 'active' : '' }}">
                        <i>📧</i> Kontak
                    </a>
                </li>
            </ul>
        </nav>

        <div class="social-links">
            <a href="#" title="Twitter">𝕏</a>
            <a href="#" title="Facebook">📘</a>
            <a href="#" title="Instagram">📷</a>
            <a href="#" title="Skype">💬</a>
            <a href="#" title="LinkedIn">💼</a>
        </div>
    </aside>

    <main class="main-content">
        @yield('content')
    </main>
</body>
</html>