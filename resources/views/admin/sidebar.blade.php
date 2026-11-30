
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

<aside class="sidebar">

    <div class="sidebar-brand">

        <div class="brand-text">
            <h2>UKS<span>.</span></h2>
            <small>Management System</small>
        </div>
    </div>

    <div class="sidebar-content">

        <div class="menu-label">MENU UTAMA</div>

        <ul class="sidebar-menu">
            <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                <a href="{{ route('admin.siswa.index') }}">
                    <i class="fa-solid fa-user-graduate"></i>
                    <span>Data Siswa</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.obat.*') ? 'active' : '' }}">
                <a href="{{ route('admin.obat.index') }}">
                    <i class="fa-solid fa-pills"></i>
                    <span>Data Obat</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}">
                <a href="{{ route('admin.kunjungan.index') }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Data Kunjungan</span>
                </a>
            </li>
        </ul>


    </div>

    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="admin-avatar">A</div>

            <div class="admin-info">
                <strong>Administrator</strong>
                <span>Admin UKS</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button onclick="return confirm('Apakah Anda yakin ingin logout?')" type="submit" class="logout-btn" title="Logout">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>
    </div>

</aside>
