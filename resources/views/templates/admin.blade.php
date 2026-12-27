<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>InventaAlat - Admin</title>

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
        }

        /* Wrapper utama sidebar + konten */
        .admin-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar kiri */
        .sidebar-inventa {
            width: 260px;
            flex-shrink: 0;
            background-color: #FFFFFF;
            border-right: 1px solid var(--color-border);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        /* Aksen tipis warna identitas di bagian atas sidebar */
        .sidebar-accent {
            height: 4px;
            display: flex;
            width: 100%;
        }

        .sidebar-accent .accent-primary {
            flex: 1;
            background-color: var(--color-primary);
        }

        .sidebar-accent .accent-secondary {
            width: 56px;
            background-color: var(--color-secondary);
        }

        .sidebar-accent .accent-tertiary {
            width: 20px;
            background-color: var(--color-tertiary);
        }

        /* Brand di bagian atas sidebar */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 20px 18px;
            text-decoration: none;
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

        /* Navigasi sidebar */
        .sidebar-nav {
            flex: 1;
            padding: 12px 14px;
            overflow-y: auto;
        }

        .nav-link-inventa {
            color: #334155;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 4px;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link-inventa i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            color: var(--color-neutral);
            transition: color 0.15s ease;
        }

        .nav-link-inventa:hover {
            background-color: #F1F5F9;
            color: var(--color-primary);
        }

        .nav-link-inventa:hover i {
            color: var(--color-primary);
        }

        .nav-link-inventa.active {
            background-color: var(--color-primary-soft);
            color: var(--color-primary);
            font-weight: 600;
        }

        .nav-link-inventa.active i {
            color: var(--color-primary);
        }

        /* Area bawah sidebar: tombol keluar */
        .sidebar-footer {
            padding: 14px;
            border-top: 1px solid var(--color-border);
        }

        .nav-link-logout {
            color: #334155;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 16px;
            border-radius: 999px;
            font-size: 0.92rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link-logout i {
            width: 20px;
            text-align: center;
            font-size: 1rem;
            color: var(--color-neutral);
            transition: color 0.15s ease;
        }

        .nav-link-logout:hover {
            background-color: var(--color-tertiary-soft);
            color: var(--color-tertiary);
        }

        .nav-link-logout:hover i {
            color: var(--color-tertiary);
        }

        /* Kolom kanan: top navbar + konten */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Navbar atas */
        .topbar-inventa {
            height: 76px;
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--color-border);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title {
            font-size: 1rem;
            font-weight: 600;
            color: #334155;
            margin: 0;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--color-secondary-soft);
            color: var(--color-tertiary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            border: 1.5px solid rgba(250, 204, 21, 0.55);
        }

        .profile-name {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--color-text);
            line-height: 1.2;
        }

        .profile-role {
            font-size: 0.78rem;
            color: var(--color-neutral);
            line-height: 1.2;
            margin-top: 2px;
        }

        /* Area konten utama */
        .content-area {
            flex: 1;
            padding: 28px 32px;
            background-color: var(--color-bg);
        }

        /* Responsif untuk layar kecil */
        @media (max-width: 991.98px) {
            .sidebar-inventa {
                width: 220px;
            }

            .topbar-inventa,
            .content-area {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        @media (max-width: 767.98px) {
            .admin-shell {
                flex-direction: column;
            }

            .sidebar-inventa {
                width: 100%;
                height: auto;
                min-height: auto;
                position: static;
                border-right: none;
                border-bottom: 1px solid var(--color-border);
            }

            .sidebar-nav {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                padding: 8px 14px 12px;
            }

            .nav-link-inventa {
                margin-bottom: 0;
                padding: 9px 14px;
                font-size: 0.85rem;
            }

            .sidebar-footer {
                padding: 10px 14px;
            }

            .topbar-inventa {
                height: auto;
                padding: 14px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="admin-shell">
        <!-- Sidebar -->
        <aside class="sidebar-inventa">
            <!-- Aksen warna identitas -->
            <div class="sidebar-accent" aria-hidden="true">
                <span class="accent-primary"></span>
                <span class="accent-secondary"></span>
                <span class="accent-tertiary"></span>
            </div>

            <!-- Brand -->
            <a href="#" class="sidebar-brand">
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

            <!-- Menu Navigasi -->
            <nav class="sidebar-nav">
                <ul class="nav flex-column mb-0">
                    <li class="nav-item">
                        <a href="{{route('admin.dashboard')}}" class="nav-link-inventa {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-table-columns"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="" class="nav-link-inventa">
                            <i class="fa-solid fa-users"></i>
                            <span>Data User</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{route('admin.categories.index')}}" class="nav-link-inventa {{ request()->routeIs('admin.categories.*') ? 'active' : ''}}">
                            <i class="fa-solid fa-tag"></i>
                            <span>Data Kategori</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link-inventa">
                            <i class="fa-solid fa-box-archive"></i>
                            <span>Data Alat</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link-inventa">
                            <i class="fa-solid fa-clipboard-list"></i>
                            <span>Data Peminjaman</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link-inventa">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>Log Aktivitas</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Tombol Keluar -->
            <div class="sidebar-footer">
                <a href="{{route('logout') }}" class="nav-link-logout">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Keluar</span>
                </a>
            </div>
        </aside>

        <!-- Wrapper Kanan (Navbar + Konten) -->
        <div class="main-wrapper">
            <!-- Header / Navbar -->
            <header class="topbar-inventa">
                <p class="topbar-title">Sistem Inventaris Lab</p>

                <div class="profile-info">
                    <div class="profile-avatar">
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="profile-name">Budi Santoso</div>
                        <div class="profile-role">Admin</div>
                    </div>
                </div>
            </header>

            <!-- Area Konten -->
            <main class="content-area">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
