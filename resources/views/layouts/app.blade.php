<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akuntansi BUMDes</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary-color: #1a73e8;
            --hover-color: rgba(255, 255, 255, 0.15);
            --logout-gray: #d1d5db;
            --logout-red: #ff6b6b;
        }

        body {
            background-color: #f8f9fa;
            display: flex;
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background-color: var(--primary-color);
            padding: 20px;
            position: fixed;
            top: 0;
            left: 0;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            max-height: 100vh;
            overflow-y: auto;
        }

        /* Scrollbar Styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }

        .sidebar h2 {
            font-size: 16px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 10px 12px;
            margin-bottom: 8px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background-color: var(--hover-color);
            transform: translateX(3px);
        }

        .sidebar a i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
            font-size: 16px;
        }

        .content {
            margin-left: 260px;
            padding: 30px;
            flex-grow: 1;
            min-height: 100vh;
        }

        .profile {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }

        .logout {
            margin-top: 10px;
            padding-top: 12px;
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }

        .logout a {
            color: var(--logout-gray) !important;
        }

        .logout a:hover {
            color: var(--logout-red) !important;
            background-color: rgba(255, 107, 107, 0.15) !important;
        }

        .logout a i {
            color: var(--logout-gray) !important;
            transition: color 0.3s ease;
        }

        .logout a:hover i {
            color: var(--logout-red) !important;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div>
            @auth
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('perangkat.dashboard') }}">
                    <i class="fas fa-home"></i> Beranda
                </a>
            @endauth

            <h2>Menu Utama</h2>
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('log.index') }}"><i class="fas fa-clipboard-list"></i> Log Aktivitas</a>
                    <a href="{{ route('buku_besar.index') }}"><i class="fas fa-book"></i> Buku Besar</a>
                @endif
                @if(auth()->user()->role === 'perangkat')
                    <a href="{{ route('jurnal.index') }}"><i class="fas fa-file-alt"></i> Jurnal</a>
                    <a href="{{ route('buku_besar.index') }}"><i class="fas fa-book"></i> Buku Besar</a>
                @endif
            @endauth

            <h2>Menu Akuntansi</h2>
            <a href="{{ route('neraca.index') }}"><i class="fas fa-chart-bar"></i> Neraca</a>
            <a href="{{ route('laba_rugi.index') }}"><i class="fas fa-coins"></i> Laba Rugi</a>
            <a href="{{ route('arus_kas.index') }}"><i class="fas fa-money-bill-wave"></i> Arus Kas</a>
            <a href="{{ route('perubahan_modal.index') }}"><i class="fas fa-exchange-alt"></i> Perubahan Modal</a>

            @auth
            <div class="profile">
                <p><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</p>
                <a href="{{ route('profile.edit') }}"><i class="fas fa-cog"></i> Profil</a>
            </div>
            @endauth
        </div>

        <div class="logout">
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.sidebar a');

            navLinks.forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
