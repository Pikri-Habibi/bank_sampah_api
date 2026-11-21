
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

        <p class="menu-title">MENU NASABAH</p>


        {{-- DASHBOARD --}}

        <a
            href="{{ route('nasabah.dashboard') }}"
            class="menu-item {{ request()->routeIs('nasabah.dashboard') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-house"></i>
            </span>

            <span>Dashboard</span>
        </a>


        {{-- PENARIKAN SALDO --}}

        <a
            href="{{ route('nasabah.penarikan.create') }}"
            class="menu-item {{ request()->routeIs('nasabah.penarikan.*') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </span>

            <span>Penarikan Saldo</span>
        </a>


        {{-- RIWAYAT TRANSAKSI --}}

        <a
            href="{{ route('nasabah.riwayat') }}"
            class="menu-item {{ request()->routeIs('nasabah.riwayat') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>

            <span>Riwayat Transaksi</span>
        </a>


        {{-- HARGA SAMPAH --}}

        <a
            href="{{ route('nasabah.harga-sampah') }}"
            class="menu-item {{ request()->routeIs('nasabah.harga-sampah') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-coins"></i>
            </span>

            <span>Harga Sampah</span>
        </a>

    </div>


    {{-- PROFIL + LOGOUT --}}

    <div class="sidebar-bottom">

        {{-- PROFIL NASABAH --}}

        <a href="{{ route('nasabah.profil') }}" class="profile-link">

            <div class="user-info">

                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'N', 0, 1)) }}
                </div>

                <div>
                    <strong>
                        {{ auth()->user()->name ?? 'Nasabah' }}
                    </strong>

                    <small>Nasabah</small>
                </div>

            </div>

        </a>


        {{-- LOGOUT --}}

        <form
            action="{{ route('logout') }}"
            method="POST"
        >

            @csrf

            <button
                type="submit"
                class="logout-nasabah"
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


<style>

    /* =====================================================
       SIDEBAR NASABAH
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


    /* HEADER */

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


    /* PROFIL */

    .profile-link {
        color: inherit;
        text-decoration: none;
        display: block;
    }

    .profile-link:hover {
        opacity: 0.85;
    }

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid rgba(255,255,255,.15);
        padding-top: 18px;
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


    /* LOGOUT */

    .logout-nasabah {
        color: #d8ebe6;
        font-size: 13px;
        margin-left: 12px;
    }

    .logout-nasabah:hover {
        color: rgb(235, 0, 0);
    }


    /* =====================================================
       RESPONSIVE SIDEBAR NASABAH
    ===================================================== */

    @media (max-width: 768px) {

        /* SIDEBAR */

        .sidebar {
            width: 64px !important;
            height: 100vh;
            min-height: 100vh;
            padding: 16px 10px;
            align-items: center;
            overflow-x: hidden;
            overflow-y: auto;
        }


        /* HEADER */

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


        /* MENU */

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


        /* PROFIL */

        .sidebar-bottom {
            width: 100%;
        }

        .sidebar-bottom .profile-link .user-info {
            justify-content: center;
            gap: 0;
        }

        .sidebar-bottom .profile-link .user-info > div:last-child {
            display: none;
        }


        /* LOGOUT */

        .sidebar-bottom .logout-nasabah {
            width: 100%;
            margin-left: 0;
            justify-content: center;
        }

        .sidebar-bottom .logout-nasabah span {
            display: none;
        }


        /* KONTEN UTAMA */

        .sidebar ~ .main,
        .sidebar ~ main {
            margin-left: 64px !important;
            padding: 20px 16px;
            min-width: 0;
        }

    }

    /* =====================================================
   ANIMASI MASUK HALAMAN (PAGE TRANSITION)
===================================================== */
@keyframes pageFadeIn {
    from {
        opacity: 0;
        transform: translateY(12px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.main {
    animation: pageFadeIn 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards;
}

/* Efek muncul bertahap (stagger) untuk kartu/panel di dalam .main */
.main .card,
.main .panel,
.main .table-card,
.main .harga-panel,
.main .summary-card {
    animation: pageFadeIn 0.45s cubic-bezier(0.22, 1, 0.36, 1) backwards;
}

.main .summary-card:nth-child(1) { animation-delay: 0.05s; }
.main .summary-card:nth-child(2) { animation-delay: 0.10s; }
.main .summary-card:nth-child(3) { animation-delay: 0.15s; }
.main .summary-card:nth-child(4) { animation-delay: 0.20s; }

/* Hormati pengaturan aksesibilitas browser jika user mematikan animasi */
@media (prefers-reduced-motion: reduce) {
    .main,
    .main .card,
    .main .panel,
    .main .table-card,
    .main .harga-panel,
    .main .summary-card {
        animation: none;
    }
}

</style>
