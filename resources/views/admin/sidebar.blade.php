<nav class="sidebar sidebar-offcanvas" id="sidebar">

    <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top">
        <a class="sidebar-brand brand-logo" href="#">
            <h3 class="text-white">ADMIN</h3>
        </a>
    </div>

    <ul class="nav">

        <li class="nav-item nav-category">
            <span class="nav-link">Navigation</span>
        </li>

        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('/users') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-account"></i>
                </span>
                <span class="menu-title">Users</span>
            </a>
        </li>

        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('food') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-food"></i>
                </span>
                <span class="menu-title">Add Foods</span>
            </a>
        </li>


        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('view_food') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-food"></i>
                </span>
                <span class="menu-title">View Food</span>
            </a>
        </li>

        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('reservations') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-calendar"></i>
                </span>
                <span class="menu-title">Reservations</span>
            </a>
        </li>


        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('chefs') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-silverware-fork-knife"></i>
                </span>
                <span class="menu-title">Chefs</span>
            </a>
        </li>

        <li class="nav-item menu-items">
            <a class="nav-link" href="{{ url('/orders') }}">
                <span class="menu-icon">
                    <i class="mdi mdi-cart"></i>
                </span>
                <span class="menu-title">Orders</span>
            </a>
        </li>

        <li class="nav-item menu-items">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent text-white">
                    <span class="menu-icon">
                        <i class="mdi mdi-logout"></i>
                    </span>
                    <span class="menu-title">Logout</span>
                </button>
            </form>
        </li>

    </ul>

</nav>
