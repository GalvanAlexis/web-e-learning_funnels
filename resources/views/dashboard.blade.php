<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Agostina Selva Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --color-primary: #DAAD29;
            --color-secondary: #F2DD6C;
            --color-dark: #3E350E;
            --color-brown: #794515;
            --color-light: #EAE9E7;
            --color-accent: #E8BA26;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: var(--color-light);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 280px;
            background: linear-gradient(180deg, #2a2a2a 0%, #1a1a1a 100%);
            border-right: 2px solid var(--color-primary);
            box-shadow: 0 0 30px rgba(218, 173, 41, 0.3);
            padding: 2rem 0;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(218, 173, 41, 0.2);
            margin-bottom: 2rem;
        }

        .sidebar-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            display: block;
            border-radius: 50%;
            border: 3px solid var(--color-primary);
            box-shadow: 0 0 20px rgba(218, 173, 41, 0.5);
            object-fit: cover;
        }

        .sidebar-title {
            text-align: center;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--color-secondary);
            text-shadow: 0 0 10px rgba(242, 221, 108, 0.6);
            margin-bottom: 0.5rem;
        }

        .sidebar-subtitle {
            text-align: center;
            font-size: 0.85rem;
            color: var(--color-primary);
            opacity: 0.9;
        }

        .nav-menu {
            list-style: none;
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            color: var(--color-light);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: rgba(218, 173, 41, 0.1);
            border-color: var(--color-primary);
            box-shadow: 0 0 15px rgba(218, 173, 41, 0.3);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(218, 173, 41, 0.2) 0%, rgba(242, 221, 108, 0.1) 100%);
            border-color: var(--color-primary);
            box-shadow: 0 0 20px rgba(218, 173, 41, 0.4);
        }

        .nav-link i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: var(--color-primary);
            text-shadow: 0 0 10px rgba(218, 173, 41, 0.6);
        }

        .nav-link span {
            font-size: 1rem;
            font-weight: 500;
        }

        /* Logout button */
        .logout-section {
            position: absolute;
            bottom: 2rem;
            left: 1rem;
            right: 1rem;
        }

        .logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background: linear-gradient(90deg, var(--color-brown) 0%, #5a2f0f 100%);
            color: var(--color-light);
            border: 1px solid var(--color-primary);
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(218, 173, 41, 0.2);
        }

        .logout-btn:hover {
            box-shadow: 0 0 25px rgba(218, 173, 41, 0.5);
            transform: scale(1.02);
            color: var(--color-secondary);
        }

        /* Main content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .welcome-card {
            background: linear-gradient(135deg, rgba(218, 173, 41, 0.15) 0%, rgba(242, 221, 108, 0.1) 100%);
            border: 2px solid var(--color-primary);
            border-radius: 20px;
            padding: 3rem;
            margin-bottom: 2rem;
            box-shadow: 0 0 30px rgba(218, 173, 41, 0.2);
            text-align: center;
        }

        .welcome-card h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-secondary);
            text-shadow: 0 0 20px rgba(242, 221, 108, 0.5);
            margin-bottom: 1rem;
        }

        .welcome-card p {
            font-size: 1.2rem;
            color: var(--color-primary);
            opacity: 0.9;
        }

        /* Mobile menu toggle */
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: var(--color-primary);
            border: none;
            border-radius: 8px;
            padding: 0.75rem;
            color: var(--color-dark);
            box-shadow: 0 0 15px rgba(218, 173, 41, 0.5);
        }

        .mobile-toggle i {
            font-size: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding-top: 5rem;
            }

            .mobile-toggle {
                display: block;
            }

            .welcome-card h1 {
                font-size: 2rem;
            }

            .welcome-card {
                padding: 2rem 1rem;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
            }

            .welcome-card h1 {
                font-size: 1.5rem;
            }

            .welcome-card p {
                font-size: 1rem;
            }
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 999;
        }

        .sidebar-overlay.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" id="mobileToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('assets/media/logo.jpg') }}" alt="Logo" class="sidebar-logo">
            <h2 class="sidebar-title">Agostina Selva Studio</h2>
            <p class="sidebar-subtitle">Panel de Administración</p>
        </div>

        <nav>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link active">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-book-fill"></i>
                        <span>Cursos</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-gear-fill"></i>
                        <span>Ajustes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-bar-chart-fill"></i>
                        <span>Estadísticas</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="welcome-card">
            <h1>Bienvenida, {{ Auth::user()->name }}</h1>
            <p>Panel de administración de Agostina Selva Studio</p>
        </div>

        <!-- Empty space for future content -->
        <div class="content-area">
            <!-- El contenido principal irá aquí -->
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        mobileToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

        // Close sidebar when clicking on a link (mobile)
        if (window.innerWidth <= 991) {
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                });
            });
        }
    </script>
</body>
</html>
