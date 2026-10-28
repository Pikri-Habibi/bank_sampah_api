<style>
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
    }

    .brand-icon {
        font-size: 30px;
        line-height: 1;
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

    .menu-title {
        margin-top:0px;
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

    .logout-petugas {
        color: #d8ebe6;
        font-size: 13px;
    }

    .logout-petugas:hover {
        color: rgb(235, 0, 0);
    }
</style>


<aside class="sidebar">

    {{-- HEADER --}}

    <div class="sidebar-header">

        <div class="brand-icon">
            <i class="fa-solid fa-building-columns"></i>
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

            <span>
                Dashboard
            </span>
        </a>


        {{-- SETOR SAMPAH --}}

        <a
            href="{{ route('petugas.setoran.create') }}"
            class="menu-item {{ request()->routeIs('petugas.setoran.create') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-recycle"></i>
            </span>

            <span>
                Setor Sampah
            </span>
        </a>


        {{-- RIWAYAT TRANSAKSI --}}

        <a
            href="{{ route('petugas.transaksi.history') }}"
            class="menu-item {{ request()->routeIs('petugas.transaksi.history') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>

            <span>
                Riwayat Transaksi
            </span>
        </a>


        {{-- PENARIKAN SALDO --}}

        <a
            href="{{ route('petugas.penarikan.index') }}"
            class="menu-item {{ request()->routeIs('petugas.penarikan.*') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </span>

            <span>
                Penarikan Saldo
            </span>
        </a>

    </div>


    {{-- USER + LOGOUT --}}

    <div class="sidebar-bottom">

        <div class="user-info">

            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
            </div>

            <div>

                <strong>
                    {{ auth()->user()->name ?? 'Petugas' }}
                </strong>

                <small>
                    Petugas Pelayanan
                </small>

            </div>

        </div>


        <form
            action="{{ route('logout') }}"
            method="POST"
        >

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

                <span>
                    Keluar
                </span>

            </button>

        </form>

    </div>

</aside>