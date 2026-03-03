<header class="mb-3 d-flex justify-content-between align-items-center">
    
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>

    @auth
        <div class="dropdown ms-auto">

        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
           data-bs-toggle="dropdown" aria-expanded="false">


            <div class="text-start d-none d-md-block">
                <div class="fw-semibold">{{ Auth::user()->name }}</div>
                <small class="text-muted">
                    {{ Auth::user()->getRoleNames()->first() }}
                </small>
            </div>
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow">
            <li class="dropdown-header text-center">
                {{ Auth::user()->email }}
            </li>
            <li><hr class="dropdown-divider"></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>
    @endauth

</header>
