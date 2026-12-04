<link rel="icon" type="image/png" href="{{ asset('assets/logo-griya-ayu-sidebar.png') }}">
{{-- Anti-flash: terapkan class dark-mode sebelum halaman dirender --}}
<script>
    @if (session('reset_theme'))
        // Login baru: mulai dengan mode terang.
        localStorage.setItem('griya_ayu_theme', 'light');
        document.documentElement.classList.remove('dark-mode');
    @else
        // Perpindahan halaman: pertahankan tema sebelumnya.
        if (localStorage.getItem('griya_ayu_theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    @endif
</script>

<style>
    /* =====================================================
       SIDEBAR PETUGAS
    ===================================================== */

    .sidebar {
        width: 230px;
        min-height: 100vh;
        background: #0f463d;
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 24px 18px;
        box-sizing: border-box;
        z-index: 1000;
        font-family: 'Segoe UI', Arial, sans-serif;
        transition: background-color 0.95s ease-in-out;
    }

    /* LOGO */

    .brand-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        background: white;
        border-radius: 8px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .brand-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 35px;
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 16px;
    }

    .sidebar-header p {
        margin: 2px 0 0;
        font-size: 14px;
    }

    /* MENU */

    .menu-title {
        margin-top: 0;
        font-size: 11px;
        color: #8fb7ad;
        margin-bottom: 12px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 13px;
        color: white;
        text-decoration: none;
        padding: 13px 14px;
        border-radius: 9px;
        margin-bottom: 6px;
        font-size: 14px;
        transition: background-color 0.2s ease;
    }

    .menu-item:hover {
        background: #216b5c;
    }

    .menu-item.active {
        background: #2f806b;
    }

    .menu-icon {
        width: 20px;
        min-width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    /* TOMBOL MODE GELAP */

    .theme-toggle-btn {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        margin-bottom: 16px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.08);
        color: #e6f4f0;
        font-size: 13px;
        font-family: inherit;
        cursor: pointer;
        transition:
            background-color 0.25s ease,
            transform 0.2s ease,
            border-color 0.25s ease;
    }

    .theme-toggle-btn:hover {
        background: rgba(255, 255, 255, 0.16);
    }

    .theme-toggle-btn:active {
        transform: scale(0.97);
    }

    .theme-icon-wrap {
        width: 20px;
        min-width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .theme-toggle-btn.spinning .theme-icon-wrap {
        transform: rotate(180deg);
    }

    /* BAGIAN BAWAH SIDEBAR */

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        padding-top: 16px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #4eb58b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .user-info strong {
        display: block;
        font-size: 13px;
    }

    .user-info small {
        color: #a9c9c1;
        font-size: 11px;
    }

    .logout-petugas {
        color: #d8ebe6;
        font-size: 13px;
        margin-left: 12px;
    }

    .logout-petugas:hover {
        color: rgb(235, 0, 0);
    }

    /* =====================================================
       ANIMASI TEMA
    ===================================================== */

    body.theme-animating,
    body.theme-animating .sidebar,
    body.theme-animating .card,
    body.theme-animating .panel,
    body.theme-animating .table-card,
    body.theme-animating .harga-panel,
    body.theme-animating .summary-card,
    body.theme-animating .stat-card,
    body.theme-animating .secondary-stat,
    body.theme-animating .chart-card,
    body.theme-animating .transaction-card,
    body.theme-animating .filter-area,
    body.theme-animating .data-box,
    body.theme-animating table,
    body.theme-animating thead,
    body.theme-animating th,
    body.theme-animating td,
    body.theme-animating input,
    body.theme-animating select,
    body.theme-animating textarea,
    body.theme-animating .page-btn,
    body.theme-animating h1,
    body.theme-animating h2,
    body.theme-animating h3,
    body.theme-animating p,
    body.theme-animating span,
    body.theme-animating div {
        transition:
            background-color 0.45s ease,
            color 0.45s ease,
            border-color 0.45s ease,
            box-shadow 0.45s ease !important;
    }

    /* Lapisan swipe transparan */

    .theme-wave-overlay {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 9998;
        opacity: 0;
        transform: translateX(-100%);
        background: linear-gradient(
            90deg,
            transparent 0%,
            var(--swipe-color, rgba(13, 23, 21, 0.10)) 35%,
            var(--swipe-color, rgba(13, 23, 21, 0.10)) 65%,
            transparent 100%
        );
        will-change: transform, opacity;
    }

    .theme-wave-overlay.active {
        animation: horizontalSwipe 0.75s
            cubic-bezier(0.76, 0, 0.24, 1) forwards;
    }

    @keyframes horizontalSwipe {
        0% {
            opacity: 0;
            transform: translateX(-100%);
        }

        8% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            transform: translateX(100%);
        }
    }

    /* Aksesibilitas */

    @media (prefers-reduced-motion: reduce) {
        .theme-wave-overlay,
        .theme-icon-wrap,
        body.theme-animating,
        body.theme-animating * {
            animation: none !important;
            transition: none !important;
        }
    }

    /* =====================================================
       TEMA MODE GELAP GLOBAL
    ===================================================== */

    html.dark-mode body {
        background: #0d1715 !important;
        color: #e4efec !important;
    }

    html.dark-mode .sidebar {
        background: #082924 !important;
        border-right: 1px solid #173b34;
    }

    html.dark-mode .menu-item.active {
        background: #1c594b !important;
    }

    html.dark-mode .menu-item:hover {
        background: #144439 !important;
    }

    /* Header dan judul */

    html.dark-mode .page-header h1,
    html.dark-mode .card-title,
    html.dark-mode .panel-title,
    html.dark-mode .summary-value,
    html.dark-mode .stat-value,
    html.dark-mode .data-value,
    html.dark-mode .popup-title,
    html.dark-mode .modal-content h2 {
        color: #eef6f4 !important;
    }

    html.dark-mode .page-header p,
    html.dark-mode .card-description,
    html.dark-mode .panel-description,
    html.dark-mode .summary-label,
    html.dark-mode .summary-description,
    html.dark-mode .data-label,
    html.dark-mode .table-info,
    html.dark-mode .form-help,
    html.dark-mode .unit,
    html.dark-mode .berat,
    html.dark-mode .empty {
        color: #93aba4 !important;
    }

    /* Card, panel, tabel, filter, modal */

    html.dark-mode .card,
    html.dark-mode .panel,
    html.dark-mode .table-card,
    html.dark-mode .harga-panel,
    html.dark-mode .summary-card,
    html.dark-mode .stat-card,
    html.dark-mode .secondary-stat,
    html.dark-mode .chart-card,
    html.dark-mode .transaction-card,
    html.dark-mode .filter-area,
    html.dark-mode .modal-content,
    html.dark-mode .popup-box {
        background: #142421 !important;
        border: 1px solid #1f3631 !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28) !important;
        color: #e4efec !important;
    }

    html.dark-mode .data-box {
        background: #182b27 !important;
    }

    html.dark-mode .nominal,
    html.dark-mode .price,
    html.dark-mode .kode {
        color: #4fd1a5 !important;
    }

    /* Tabel */

    html.dark-mode thead {
        background: #182b27 !important;
    }

    html.dark-mode th {
        color: #93aba4 !important;
        border-bottom-color: #223b35 !important;
    }

    html.dark-mode td {
        color: #dbe8e4 !important;
        border-top-color: #1f3530 !important;
        border-bottom-color: #1f3530 !important;
    }

    html.dark-mode .table-footer {
        border-color: #1f3631 !important;
    }

    /* Fallback global */

    html.dark-mode .main,
    html.dark-mode .content,
    html.dark-mode .container,
    html.dark-mode .page,
    html.dark-mode .wrapper {
        background: #0d1715 !important;
        color: #e4efec !important;
    }

    html.dark-mode [class*="table-wrap"],
    html.dark-mode [class*="table-card"],
    html.dark-mode [class*="card"],
    html.dark-mode [class*="panel"],
    html.dark-mode [class*="box"],
    html.dark-mode [class*="modal"],
    html.dark-mode [class*="popup"],
    html.dark-mode [class*="container"],
    html.dark-mode [class*="wrapper"] {
        background: #142421 !important;
        border-color: #1f3631 !important;
        color: #e4efec !important;
    }

    html.dark-mode table,
    html.dark-mode tbody,
    html.dark-mode tr,
    html.dark-mode .table-wrap {
        background: #142421 !important;
        color: #dbe8e4 !important;
    }

    html.dark-mode thead,
    html.dark-mode thead tr,
    html.dark-mode thead th {
        background: #182b27 !important;
        color: #93aba4 !important;
    }

    html.dark-mode tbody tr,
    html.dark-mode tbody td {
        background: #142421 !important;
        color: #dbe8e4 !important;
    }

    html.dark-mode tbody tr:nth-child(even),
    html.dark-mode tbody tr:nth-child(even) td {
        background: #111f1c !important;
    }

    html.dark-mode table,
    html.dark-mode th,
    html.dark-mode td,
    html.dark-mode caption {
        border-color: #223b35 !important;
    }

    /* Input dan select */

    html.dark-mode input,
    html.dark-mode select,
    html.dark-mode textarea {
        background: #101d1b !important;
        border-color: #27423c !important;
        color: #e4efec !important;
    }

    html.dark-mode input::placeholder {
        color: #6b857e !important;
    }

    html.dark-mode .form-label,
    html.dark-mode .form-group label {
        color: #d6e6e2 !important;
    }

    /* Pagination dan tombol sekunder */

    html.dark-mode .page-btn {
        background: #142421 !important;
        border-color: #26423b !important;
        color: #d6e6e2 !important;
    }

    html.dark-mode .page-btn.active {
        background: #2d765d !important;
        border-color: #2d765d !important;
        color: #ffffff !important;
    }

    html.dark-mode a.page-btn:hover,
    html.dark-mode button.page-btn:hover:not(:disabled) {
        border-color: #4fd1a5 !important;
        color: #4fd1a5 !important;
    }

    html.dark-mode .btn-secondary,
    html.dark-mode .btn-cancel {
        background: #192c28 !important;
        border-color: #28453e !important;
        color: #d6e6e2 !important;
    }

    /* =====================================================
       RESPONSIVE SIDEBAR
    ===================================================== */

    @media (max-width: 768px) {

        .sidebar {
            width: 64px !important;
            height: 100vh;
            min-height: 100vh;
            padding: 16px 10px;
            align-items: center;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Header */

        .sidebar-header {
            justify-content: center;
            gap: 0;
            width: 100%;
            margin-bottom: 28px;
        }

        .sidebar-header > div:last-child {
            display: none;
        }

        .sidebar-header .brand-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
        }

        /* Menu */

        .sidebar-menu {
            width: 100%;
        }

        .sidebar-menu .menu-title {
            display: none;
        }

        .sidebar-menu .menu-item {
            width: 44px;
            box-sizing: border-box;
            justify-content: center;
            padding: 12px;
            gap: 0;
            margin-left: auto;
            margin-right: auto;
        }

        .sidebar-menu .menu-item > span:not(.menu-icon) {
            display: none;
        }

        .sidebar-menu .menu-icon {
            width: 20px;
            min-width: 20px;
            font-size: 14px;
        }

        /* Download aplikasi */

        .app-download-link {
            width: 44px;
            box-sizing: border-box;
            justify-content: center;
            padding: 12px;
            gap: 0;
            margin-left: auto;
            margin-right: auto;
        }

        .app-download-link > span:not(.menu-icon) {
            display: none;
        }

        /* Tombol mode gelap */

        .theme-toggle-btn {
            width: 44px;
            justify-content: center;
            padding: 10px;
            margin-left: auto;
            margin-right: auto;
        }

        .theme-toggle-btn .theme-text {
            display: none;
        }

        /* User dan logout */

        .sidebar-bottom {
            width: 100%;
        }

        .sidebar-bottom .user-info {
            justify-content: center;
            gap: 0;
        }

        .sidebar-bottom .user-info > div:last-child {
            display: none;
        }

        .sidebar-bottom .logout-petugas {
            width: 100%;
            margin-left: 0;
            justify-content: center;
        }

        .sidebar-bottom .logout-petugas span {
            display: none;
        }

        /* Konten halaman */

        .sidebar ~ .main,
        .sidebar ~ main {
            margin-left: 64px !important;
            padding: 20px 16px;
            min-width: 0;
        }
    }

    /* =====================================================
       ANIMASI MASUK HALAMAN
    ===================================================== */

    @keyframes pageFadeIn {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }

        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes rowFadeIn {
        0% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    .main,
    main {
        animation: pageFadeIn 0.4s ease-out forwards;
    }

    .main tbody tr,
    main tbody tr {
        animation: rowFadeIn 0.35s ease-out backwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .main,
        main,
        .main tbody tr,
        main tbody tr,
        .theme-wave-overlay {
            animation: none !important;
        }
    }
</style>


{{-- =====================================================
     SIDEBAR PETUGAS
===================================================== --}}

<aside class="sidebar">

    {{-- HEADER --}}
    <div class="sidebar-header">

        <div class="brand-icon">
            <img
                src="{{ asset('assets/images/logo-griya-ayu-sidebar.png') }}"
                alt="Logo Bank Sampah Griya Ayu"
            >
        </div>

        <div>
            <h2>Bank Sampah</h2>
            <p>Griya Ayu</p>
        </div>

    </div>


    {{-- MENU --}}
    <div class="sidebar-menu">

        <p class="menu-title">
            MENU PETUGAS
        </p>

        {{-- DASHBOARD --}}
        <a
            href="{{ route('petugas.dashboard') }}"
            class="menu-item {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-house"></i>
            </span>
            <span>Dashboard</span>
        </a>

        {{-- SETOR SAMPAH --}}
        <a
            href="{{ route('petugas.setoran.create') }}"
            class="menu-item {{ request()->routeIs('petugas.setoran.create') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-recycle"></i>
            </span>
            <span>Setor Sampah</span>
        </a>

        {{-- RIWAYAT TRANSAKSI --}}
        <a
            href="{{ route('petugas.transaksi.history') }}"
            class="menu-item {{ request()->routeIs('petugas.transaksi.history') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>
            <span>Riwayat Transaksi</span>
        </a>

        {{-- PENARIKAN SALDO --}}
        <a
            href="{{ route('petugas.penarikan.index') }}"
            class="menu-item {{ request()->routeIs('petugas.penarikan.*') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </span>
            <span>Penarikan Saldo</span>
        </a>

    </div>


    {{-- DARK MODE + USER + LOGOUT --}}
    <div class="sidebar-bottom">

        {{-- DOWNLOAD APLIKASI --}}
        <a
            href="{{ route('aplikasi.download') }}"
            class="menu-item app-download-link"
            title="Download Aplikasi SIRAYA"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-mobile-screen-button"></i>
            </span>
            <span>Download Aplikasi</span>
        </a>

        {{-- TOMBOL TOGGLE MODE GELAP --}}
        <button
            type="button"
            id="themeToggleBtn"
            class="theme-toggle-btn"
            onclick="toggleDarkMode(event)"
            title="Ganti Tema Tampilan"
        >
            <span class="theme-icon-wrap">
                <i class="fa-solid fa-moon" id="themeIcon"></i>
            </span>
            <span class="theme-text" id="themeLabel">Mode Gelap</span>
        </button>

        {{-- PROFIL PETUGAS --}}
        <a
            href="{{ route('petugas.profil') }}"
            class="user-info"
            style="text-decoration: none; color: inherit; cursor: pointer;"
        >
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name ?? 'Petugas' }}</strong>
                <small>Petugas Pelayanan</small>
            </div>
        </a>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button
                type="submit"
                class="logout-petugas"
                style="
                    background: none;
                    border: none;
                    padding: 0;
                    cursor: pointer;
                    font-family: inherit;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                "
            >
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>


{{-- OVERLAY ANIMASI GELOMBANG SAAT GANTI TEMA --}}
<div id="themeWaveOverlay" class="theme-wave-overlay"></div>


<script>
    let themeTimeout = null;

    function syncThemeButtonUI() {
        const isDark = document.documentElement.classList.contains('dark-mode');
        const icon = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');

        if (icon && label) {
            if (isDark) {
                icon.className = 'fa-solid fa-sun';
                label.textContent = 'Mode Terang';
            } else {
                icon.className = 'fa-solid fa-moon';
                label.textContent = 'Mode Gelap';
            }
        }
    }

    function toggleDarkMode(event) {
        const html = document.documentElement;
        const body = document.body;
        const btn = document.getElementById('themeToggleBtn');
        const wave = document.getElementById('themeWaveOverlay');

        const willBeDark = !html.classList.contains('dark-mode');

        if (themeTimeout) {
            clearTimeout(themeTimeout);
        }

        // Atur warna swipe transparan
        if (wave) {
            wave.style.setProperty(
                '--swipe-color',
                willBeDark
                    ? 'rgba(13, 23, 21, 0.10)'
                    : 'rgba(255, 255, 255, 0.18)'
            );

            // Gelap: kiri ke kanan
            // Terang: kanan ke kiri
            wave.style.animationDirection = willBeDark
                ? 'normal'
                : 'reverse';

            wave.classList.remove('active');
            void wave.offsetWidth;
            wave.classList.add('active');
        }

        // Aktifkan transisi warna
        body.classList.add('theme-animating');

        // Animasi ikon
        if (btn) {
            btn.classList.remove('spinning');
            void btn.offsetWidth;
            btn.classList.add('spinning');
        }

        // Ganti tema ketika swipe mencapai tengah
        setTimeout(() => {
            html.classList.toggle('dark-mode', willBeDark);

            localStorage.setItem(
                'griya_ayu_theme',
                willBeDark ? 'dark' : 'light'
            );

            syncThemeButtonUI();
        }, 375);

        // Bersihkan animasi
        themeTimeout = setTimeout(() => {
            body.classList.remove('theme-animating');

            if (wave) {
                wave.classList.remove('active');
            }

            if (btn) {
                btn.classList.remove('spinning');
            }
        }, 800);
    }

    document.addEventListener('DOMContentLoaded', () => {
        syncThemeButtonUI();

        const targets = [
            '.page-header',
            '.filter-area',
            '.attention',
            '.summary-card',
            '.stat-card',
            '.secondary-stat',
            '.chart-card',
            '.transaction-card',
            '.section-header',
            '.card',
            '.panel',
            '.table-card',
            '.harga-panel'
        ].join(', ');

        const elements = document.querySelectorAll(targets);

        elements.forEach((el, index) => {
            const delay = Math.min(index * 0.04, 0.32);

            el.style.opacity = '0';
            el.style.transform = 'translateY(10px)';

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    el.style.transition =
                        `opacity 0.4s ease-out ${delay}s, transform 0.4s ease-out ${delay}s`;

                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';

                    setTimeout(() => {
                        el.style.removeProperty('transition');
                        el.style.removeProperty('transform');
                        el.style.removeProperty('opacity');
                    }, (0.4 + delay) * 1000 + 50);
                });
            });
        });
    });
</script>
