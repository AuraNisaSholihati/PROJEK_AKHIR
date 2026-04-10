<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="nav-icon fas fa-home"></i>
                <p>Dashboard</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('user.index') }}"
               class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-user"></i>
                <p>Data Admin</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('warga.index') }}"
               class="nav-link {{ request()->routeIs('warga.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-users"></i>
                <p>Data Warga</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('antrian.index') }}"
               class="nav-link {{ request()->routeIs('antrian.*') ? 'active' : '' }}">
                <i class="nav-icon fas fa-ticket-alt"></i>
                <p>Daftar Antrian</p>
            </a>
        </li>

        <li class="nav-item mt-2">
            <form action="{{ route('logout') }}" method="POST" class="m-0 swal-confirm" data-message="Yakin ingin logout?">
                @csrf
                <button type="submit"
                        class="nav-link btn btn-link w-100 text-left"
                        style="border:none; background:none;">
                    <i class="nav-icon fas fa-sign-out-alt"></i>
                    <p>Logout</p>
                </button>
            </form>
        </li>

    </ul>
</nav>
<!-- /.sidebar-menu -->