<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>InventaAlat - SMK Wikrama</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Font Awesome (tanpa JS) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --color-primary: #1E40AF;
            --color-primary-hover: #17328A;
            --color-primary-soft: rgba(30, 64, 175, 0.1);
            --color-secondary: #FACC15;
            --color-secondary-soft: rgba(250, 204, 21, 0.24);
            --color-tertiary: #882D00;
            --color-tertiary-soft: rgba(136, 45, 0, 0.08);
            --color-neutral: #76767F;
            --color-text: #0F172A;
            --color-border: #E8ECF4;
            --color-bg: #F6F8FC;
            --color-pill-bg: #EEF2FA;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Aksen tipis warna identitas di paling atas */
        .top-accent {
            height: 4px;
            display: flex;
            width: 100%;
        }

        .top-accent .accent-primary {
            flex: 1;
            background-color: var(--color-primary);
        }

        .top-accent .accent-secondary {
            width: 96px;
            background-color: var(--color-secondary);
        }

        .top-accent .accent-tertiary {
            width: 32px;
            background-color: var(--color-tertiary);
        }

        /* Header / Navbar utama */
        .app-header {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--color-border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .app-header-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        /* Brand kiri */
        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .brand-circle {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background-color: var(--color-primary);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            position: relative;
        }

        .brand-circle::after {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--color-secondary);
            border: 2px solid #FFFFFF;
            position: absolute;
            right: -1px;
            bottom: -1px;
        }

        .brand-name {
            font-size: 1.2rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
            color: var(--color-text);
        }

        .brand-name span {
            color: var(--color-primary);
        }

        .brand-subtitle {
            font-size: 0.76rem;
            color: var(--color-neutral);
            margin-top: 2px;
        }

        /* Navigasi tengah berbentuk pill */
        .center-nav {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background-color: var(--color-pill-bg);
            padding: 5px;
            border-radius: 999px;
        }

        .center-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .center-nav-link i {
            font-size: 0.92rem;
            color: var(--color-neutral);
            transition: color 0.15s ease;
        }

        .center-nav-link:hover {
            color: var(--color-primary);
        }

        .center-nav-link:hover i {
            color: var(--color-primary);
        }

        .center-nav-link.active {
            background-color: var(--color-secondary-soft);
            color: var(--color-tertiary);
            font-weight: 600;
        }

        .center-nav-link.active i {
            color: var(--color-tertiary);
        }

        /* Area kanan: profil + tombol keluar */
        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-shrink: 0;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--color-secondary-soft);
            color: var(--color-tertiary);
            border: 1.5px solid rgba(250, 204, 21, 0.55);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .profile-name {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--color-text);
            line-height: 1.2;
        }

        .profile-role {
            font-size: 0.76rem;
            color: var(--color-neutral);
            line-height: 1.2;
            margin-top: 2px;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 500;
            color: #334155;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .btn-logout i {
            color: var(--color-neutral);
            transition: color 0.15s ease;
        }

        .btn-logout:hover {
            background-color: var(--color-tertiary-soft);
            color: var(--color-tertiary);
        }

        .btn-logout:hover i {
            color: var(--color-tertiary);
        }

        /* Area konten utama */
        .app-content {
            flex: 1;
            width: 100%;
            max-width: 1320px;
            margin: 0 auto;
            padding: 32px 28px;
        }

        /* Footer */
        .app-footer {
            background-color: #EEF2FA;
            border-top: 1px solid var(--color-border);
            margin-top: auto;
        }

        .app-footer-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 20px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px 14px;
            font-size: 0.85rem;
            color: var(--color-neutral);
        }

        .footer-brand {
            font-weight: 700;
            color: var(--color-tertiary);
        }

        /* Responsif untuk tablet & HP */
        @media (max-width: 991.98px) {
            .app-header-inner {
                flex-wrap: wrap;
                padding: 14px 20px;
            }

            .center-nav {
                order: 3;
                width: 100%;
                justify-content: center;
            }

            .center-nav-link {
                flex: 1;
                justify-content: center;
            }

            .app-content {
                padding: 24px 20px;
            }

            .app-footer-inner {
                padding: 18px 20px;
            }
        }

        @media (max-width: 575.98px) {
            .profile-text {
                display: none;
            }

            .btn-logout span {
                display: none;
            }

            .btn-logout {
                padding: 8px 10px;
            }

            .center-nav-link {
                font-size: 0.82rem;
                padding: 8px 12px;
            }
        }
    </style>
</head>
<body>

    <!-- Aksen warna identitas -->
    <div class="top-accent" aria-hidden="true">
        <span class="accent-primary"></span>
        <span class="accent-secondary"></span>
        <span class="accent-tertiary"></span>
    </div>

    <!-- Header / Navbar -->
    <header class="app-header">
        <div class="app-header-inner">
            <!-- Brand kiri -->
            <a href="#" class="brand-link">
                <div class="brand-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                        <path d="m3.3 7 8.7 5 8.7-5"/>
                        <path d="M12 22V12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-name">Inventa<span>Alat</span></div>
                    <div class="brand-subtitle">SMK Wikrama</div>
                </div>
            </a>

            <!-- Menu navigasi tengah -->
            <nav class="center-nav">
                <a href="#" class="center-nav-link active">
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Katalog Alat</span>
                </a>
                <a href="#" class="center-nav-link">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Peminjaman Saya</span>
                </a>
            </nav>

            <!-- Profil & Keluar -->
            <div class="header-right">
                <div class="profile-info">
                    <div class="profile-avatar">
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                    </div>
                    <div class="profile-text">
                        <div class="profile-name">Rina Kartika</div>
                        <div class="profile-role">Murid</div>
                    </div>
                </div>

                <a href="{{route('logout')}}" class="btn-logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Area Konten -->
    <main class="app-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <div class="app-footer-inner">
            <span class="footer-brand">InventaAlat</span>
            <span>Sistem Manajemen Peminjaman &amp; Inventaris Alat Praktikum</span>
        </div>
    </footer>

</body>
</html>
