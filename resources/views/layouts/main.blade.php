<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Syed Ammar Haider</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="shortcut icon" href="{{ asset('images/syed.jpg') }}" type="image/png">
    <style>
        /* Styling for the logout button */
        .menu-section:last-child .menu-item {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px 20px;
            font-size: 2rem;
            font-weight: 500;
            color: white;
            background: linear-gradient(90deg, #dc3545, #a71d2a);
            border: none;
            border-radius: 8px;
            text-align: left;
            text-transform: uppercase;
            transition: background 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            cursor: pointer;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin-top: 10px;
        }

        .menu-section:last-child .menu-item:hover {
            background: linear-gradient(90deg, #a71d2a, #821015);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }

        .menu-section:last-child .menu-item i {
            margin-right: 10px;
            font-size: 1.2rem;
            color: white;
        }

        /* Focus state for accessibility */
        .menu-section:last-child .menu-item:focus {
            outline: none;
            box-shadow: 0 0 8px rgba(220, 53, 69, 0.5);
        }

        /* Style for Account menu title */
        .menu-section:last-child .menu-title {
            color: #dc3545; /* Red color to match the logout button */
            font-weight: 600;
            margin-bottom: 5px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .menu-section:last-child .menu-item {
                padding: 10px 15px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Drawer (Closed by Default) -->
    <div class="drawer" id="drawer">
        <div class="drawer-header">
            <h3>PROJECTS</h3>
        </div>
        <div class="menu-section">
            <div class="menu-title">Main</div>
            <a href="{{ route('app') }}" class="menu-item">
                <i class="fas fa-home"></i> PORTFOLIO
            </a>
        </div>
        <div class="menu-section">
            <div class="menu-title">Projects</div>
            <a href="{{ route('inputwave') }}" class="menu-item">
                <i class="fas fa-wave-square"></i> Input Wave
            </a>
            <a href="{{ route('hover') }}" class="menu-item">
                <i class="fas fa-mouse-pointer"></i> Hover Effects
            </a>
            <a href="{{ route('navi') }}" class="menu-item">
                <i class="fas fa-bars"></i> Navigation
            </a>
            <a href="{{ route('scroll') }}" class="menu-item">
                <i class="fas fa-mouse"></i> Scroll Effects
            </a>
            <a href="{{ route('alarm') }}" class="menu-item">
                <i class="fas fa-bell"></i> Alarm
            </a>
            <a href="{{ route('whatsapp') }}" class="menu-item">
                <i class="fab fa-whatsapp"></i> WhatsApp Clone
            </a>
        </div>
        
        <div class="menu-section">
            <div class="menu-title">Account</div>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="menu-item w-full text-left">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Toggle Button (Ensured to be visible on all pages) -->
    <button class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </button>

    <div class="main-content">
        @yield('content')
    </div>

    @yield('scripts')
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>