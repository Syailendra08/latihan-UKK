<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'InventaAlat SMK Wikrama')</title>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (tanpa JS) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --color-primary: #1E40AF;
            --color-primary-hover: #17328A;
            --color-secondary: #FACC15;
            --color-tertiary: #882D00;
            --color-neutral: #76767F;
            --color-input-bg: #EEF2FA;
            --color-text: #0F172A;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            color: var(--color-text);
            margin: 0;
            min-height: 100vh;
        }

        /* Layout utama dengan sidebar aksen tipis di kiri */
        .page-shell {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        .side-ribbon {
            width: 40px;
            flex-shrink: 0;
            background-color: var(--color-primary);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Aksen tipis warna secondary & tertiary di ujung strip */
        .side-ribbon::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 14px;
            background-color: var(--color-secondary);
        }

        .side-ribbon::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 10px;
            background-color: var(--color-tertiary);
        }

        .side-ribbon-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #FFFFFF;
            white-space: nowrap;
            user-select: none;
        }

        /* Area konten utama */
        .main-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 28px 48px 36px;
        }

        /* Brand di kiri atas */
        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .brand-circle {
            width: 44px;
            height: 44px;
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
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background-color: var(--color-secondary);
            border: 2px solid #FFFFFF;
            position: absolute;
            right: -1px;
            bottom: -1px;
        }

        .brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
            color: var(--color-text);
        }

        .brand-name span {
            color: var(--color-primary);
        }

        .brand-subtitle {
            font-size: 0.78rem;
            color: var(--color-neutral);
            margin-top: 2px;
        }

        /* Grid 2 kolom */
        .content-grid {
            flex: 1;
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(0, 1fr);
            gap: 56px;
            align-items: center;
            max-width: 1240px;
            width: 100%;
            margin: 0 auto;
        }

        /* Panel ilustrasi kiri */
        .illustration-panel {
            background: linear-gradient(155deg, #F5F7FC 0%, #EEF3FF 60%, #FEF9E1 100%);
            border-radius: 28px;
            padding: 36px 32px 28px;
            min-height: 500px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .illustration-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #FFFFFF;
            color: var(--color-tertiary);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            box-shadow: 0 4px 14px rgba(30, 64, 175, 0.08);
            margin-bottom: 18px;
        }

        .illustration-badge .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--color-secondary);
        }

        .illustration-svg {
            width: 100%;
            max-width: 390px;
            height: auto;
        }

        .illustration-caption {
            text-align: center;
            font-size: 0.85rem;
            color: var(--color-neutral);
            margin-top: 14px;
            max-width: 320px;
        }

        /* Form di kanan */
        .auth-form-wrap {
            width: 100%;
            max-width: 480px;
            margin: 0 auto;
        }

        .auth-heading {
            font-size: 2.25rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--color-text);
            margin-bottom: 10px;
        }

        .auth-desc {
            font-size: 0.95rem;
            line-height: 1.55;
            color: var(--color-neutral);
            margin-bottom: 24px;
        }

        .field-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--color-text);
            margin-bottom: 5px;
            padding-left: 16px;
            display: block;
        }

        .input-pill {
            width: 100%;
            background-color: var(--color-input-bg);
            border: 1.5px solid transparent;
            border-radius: 999px;
            padding: 13px 20px;
            font-size: 0.92rem;
            color: var(--color-text);
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .input-pill::placeholder {
            color: #8E95A5;
        }

        .input-pill:focus {
            background-color: #FFFFFF;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(30, 64, 175, 0.12);
        }

        .field-hint {
            font-size: 0.74rem;
            color: var(--color-neutral);
            padding-left: 16px;
            margin-top: 4px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 4px;
            margin: 18px 0 24px;
        }

        .form-check-input {
            width: 1.05rem;
            height: 1.05rem;
            border: 1.5px solid #9AA1B0;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 0;
        }

        .form-check-input:checked {
            background-color: var(--color-primary);
            border-color: var(--color-primary);
        }

        .form-check-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(30, 64, 175, 0.14);
        }

        .form-check-label {
            font-size: 0.9rem;
            color: var(--color-text);
            cursor: pointer;
        }

        .optional-tag {
            font-size: 0.74rem;
            font-weight: 500;
            color: var(--color-neutral);
        }

        .btn-auth {
            width: 100%;
            background-color: var(--color-primary);
            color: #FFFFFF;
            border: none;
            border-radius: 999px;
            padding: 14px 24px;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            transition: background-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
            box-shadow: 0 10px 22px rgba(30, 64, 175, 0.18);
        }

        .btn-auth:hover,
        .btn-auth:focus {
            background-color: var(--color-primary-hover);
            color: #FFFFFF;
        }

        .btn-auth:active {
            transform: translateY(1px);
        }

        .help-text {
            text-align: center;
            font-size: 0.88rem;
            color: var(--color-neutral);
            margin-top: 20px;
            margin-bottom: 0;
        }

        .help-text a {
            color: var(--color-tertiary);
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .help-text a:hover {
            color: var(--color-primary);
        }

        /* Responsif untuk tablet & HP */
        @media (max-width: 991.98px) {
            .main-area {
                padding: 24px 28px 36px;
            }

            .content-grid {
                grid-template-columns: 1fr;
                gap: 32px;
                padding-top: 12px;
            }

            .illustration-panel {
                min-height: 280px;
                padding: 28px 20px 22px;
            }

            .illustration-svg {
                max-width: 260px;
            }

            .auth-heading {
                font-size: 1.9rem;
            }
        }

        @media (max-width: 575.98px) {
            .side-ribbon {
                width: 22px;
            }

            .side-ribbon-text {
                display: none;
            }

            .main-area {
                padding: 20px 18px 32px;
            }

            .illustration-panel {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="page-shell">
        <!-- Strip vertikal di sisi paling kiri -->
        <aside class="side-ribbon" aria-hidden="true">
            <span class="side-ribbon-text">Sistem Manajemen Inventaris &bull; SMK Wikrama</span>
        </aside>

        <!-- Konten utama -->
        <main class="main-area">
            <!-- Header Brand -->
            <header class="brand-header">
                <div class="brand-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/>
                        <path d="m3.3 7 8.7 5 8.7-5"/>
                        <path d="M12 22V12"/>
                    </svg>
                </div>
                <div>
                    <div class="brand-name">Inventa<span>Alat</span></div>
                    <div class="brand-subtitle">Sistem Inventaris Alat &bull; SMK Wikrama</div>
                </div>
            </header>

            <!-- Grid 2 kolom: Ilustrasi kiri & Konten kanan -->
            <section class="content-grid">
                <!-- Kolom kiri: Panel ilustrasi -->
                <div class="illustration-panel">
                    <div class="illustration-badge">
                        <span class="dot"></span>
                        SMK Wikrama Bogor
                    </div>

                    <!-- Ilustrasi SVG bertema inventaris alat -->
                    <svg class="illustration-svg" viewBox="0 0 420 340" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <!-- Lingkaran dekoratif latar -->
                        <circle cx="215" cy="175" r="126" fill="#FFFFFF" fill-opacity="0.72"/>
                        <circle cx="322" cy="84" r="24" fill="#FACC15" fill-opacity="0.38"/>
                        <circle cx="96" cy="242" r="18" fill="#1E40AF" fill-opacity="0.12"/>

                        <!-- Sparkle kecil -->
                        <path d="M336 142L340 152L350 156L340 160L336 170L332 160L322 156L332 152L336 142Z" fill="#FACC15"/>
                        <path d="M98 112L101 119L108 122L101 125L98 132L95 125L88 122L95 119L98 112Z" fill="#882D00" fill-opacity="0.55"/>

                        <!-- Bayangan lantai -->
                        <ellipse cx="210" cy="288" rx="134" ry="12" fill="#1E40AF" fill-opacity="0.1"/>

                        <!-- Rak inventaris -->
                        <rect x="108" y="96" width="12" height="190" rx="6" fill="#1E40AF"/>
                        <rect x="296" y="96" width="12" height="190" rx="6" fill="#1E40AF"/>
                        <rect x="108" y="156" width="200" height="12" rx="6" fill="#1E40AF"/>
                        <rect x="108" y="218" width="200" height="12" rx="6" fill="#1E40AF"/>
                        <rect x="108" y="274" width="200" height="12" rx="6" fill="#1E40AF"/>

                        <!-- Rak atas: kotak kuning & laptop -->
                        <rect x="134" y="114" width="54" height="42" rx="8" fill="#FACC15"/>
                        <rect x="148" y="128" width="26" height="5" rx="2.5" fill="#882D00" fill-opacity="0.65"/>
                        <rect x="206" y="118" width="68" height="34" rx="6" fill="#FFFFFF" stroke="#1E40AF" stroke-width="4"/>
                        <rect x="216" y="126" width="48" height="18" rx="2" fill="#EEF2FA"/>
                        <rect x="198" y="152" width="84" height="4" rx="2" fill="#76767F"/>

                        <!-- Rak tengah: kotak biru, toolbox tertiary, tab alat -->
                        <rect x="132" y="178" width="46" height="40" rx="8" fill="#1E40AF" fill-opacity="0.18" stroke="#1E40AF" stroke-width="3"/>
                        <rect x="144" y="191" width="22" height="5" rx="2.5" fill="#1E40AF"/>
                        <rect x="192" y="182" width="54" height="36" rx="7" fill="#882D00"/>
                        <path d="M208 182V175C208 172.791 209.791 171 212 171H226C228.209 171 230 172.791 230 175V182" stroke="#882D00" stroke-width="4"/>
                        <rect x="213" y="196" width="12" height="7" rx="2" fill="#FACC15"/>
                        <rect x="258" y="176" width="26" height="42" rx="6" fill="#FACC15"/>
                        <circle cx="271" cy="197" r="5" fill="#1E40AF"/>

                        <!-- Rak bawah: dua box besar -->
                        <rect x="132" y="236" width="76" height="38" rx="8" fill="#FFFFFF" stroke="#76767F" stroke-width="3"/>
                        <rect x="144" y="250" width="28" height="5" rx="2.5" fill="#76767F"/>
                        <rect x="180" y="246" width="16" height="16" rx="4" fill="#FACC15"/>

                        <rect x="220" y="236" width="64" height="38" rx="8" fill="#1E40AF"/>
                        <rect x="234" y="250" width="36" height="5" rx="2.5" fill="#FFFFFF"/>

                        <!-- Clipboard centang mengambang di kanan -->
                        <g transform="translate(274 128) rotate(8)">
                            <rect x="0" y="10" width="76" height="96" rx="12" fill="#FFFFFF" stroke="#1E40AF" stroke-width="3.5"/>
                            <rect x="22" y="0" width="32" height="16" rx="5" fill="#FACC15" stroke="#1E40AF" stroke-width="3"/>
                            <path d="M16 38L22 44L33 32" stroke="#1E40AF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="40" y="36" width="22" height="5" rx="2.5" fill="#76767F" fill-opacity="0.5"/>
                            <path d="M16 60L22 66L33 54" stroke="#1E40AF" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="40" y="58" width="20" height="5" rx="2.5" fill="#76767F" fill-opacity="0.5"/>
                            <path d="M16 82L22 88L33 76" stroke="#882D00" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <rect x="40" y="80" width="18" height="5" rx="2.5" fill="#76767F" fill-opacity="0.5"/>
                        </g>

                        <!-- Label barcode kecil di kiri atas -->
                        <g transform="translate(64 148) rotate(-8)">
                            <rect x="0" y="0" width="66" height="44" rx="10" fill="#FFFFFF" stroke="#FACC15" stroke-width="3"/>
                            <rect x="12" y="11" width="4" height="22" rx="1" fill="#1E40AF"/>
                            <rect x="20" y="11" width="2" height="22" rx="1" fill="#1E40AF"/>
                            <rect x="26" y="11" width="5" height="22" rx="1" fill="#1E40AF"/>
                            <rect x="35" y="11" width="2" height="22" rx="1" fill="#882D00"/>
                            <rect x="41" y="11" width="4" height="22" rx="1" fill="#1E40AF"/>
                            <rect x="49" y="11" width="5" height="22" rx="1" fill="#1E40AF"/>
                        </g>
                    </svg>

                    <p class="illustration-caption">
                        @yield('illustration-caption', 'Kelola stok, peminjaman, dan pengembalian alat praktik sekolah dengan lebih rapi dan cepat.')
                    </p>
                </div>

                <!-- Kolom kanan: Form Login / Register -->
                <div class="auth-form-wrap">
                    @yield('content')
                </div>
            </section>
        </main>
    </div>

</body>
</html>
