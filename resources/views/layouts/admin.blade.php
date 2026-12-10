
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Panel - TechNotes')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/blogs.svg') }}">

    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body>

<div class="admin-sidebar">

    <!-- Brand Logo -->
    <a href="{{ url('/admin/dashboard') }}" class="admin-brand">

        <img src="{{ asset('images/blogs.svg') }}" alt="TechNotes Logo">

        <div>
            <h5>TechNotes</h5>
            <small>ADMIN PANEL</small>
        </div>

    </a>

    <div class="admin-menu-label">MAIN MENU</div>

    <ul class="nav flex-column">

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
               href="{{ url('/admin/dashboard') }}">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/posts*') ? 'active' : '' }}"
               href="{{ url('/admin/dashboard') }}">
                <i class="bi bi-file-text"></i>
                Blog Posts
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link"
               href="{{ url('/admin/posts/create') }}">
                <i class="bi bi-plus-circle"></i>
                Add New Post
            </a>
        </li>

        <li class="nav-item">
    <a class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}"
       href="{{ url('/admin/products') }}">
        <i class="bi bi-book"></i>
        Manage Books
    </a>
</li>

        <li class="nav-item">
            <a class="nav-link {{ request()->is('admin/contact-messages*') ? 'active' : '' }}"
               href="{{ url('/admin/contact-messages') }}">
                <i class="bi bi-envelope"></i>
                Contact Messages
            </a>
        </li>



<li class="nav-item">
    <a class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}"
       href="{{ route('admin.orders.index') }}">
        <i class="bi bi-receipt"></i>
        Customer Orders
    </a>
</li>


    </ul>

</div>


<div class="admin-main">

    <!-- Top Navbar -->
    <header class="admin-topbar">

        <h6 class="mb-0 fw-bold">Admin Dashboard</h6>

        <div class="d-flex align-items-center gap-3">

            <a href="{{ url('/') }}" target="_blank">
                <i class="bi bi-globe me-1"></i>
                View Website
            </a>

            <form method="POST" action="/admin/logout" class="mb-0">
                @csrf

                <button type="submit" class="btn btn-dark btn-sm px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </button>
            </form>

        </div>

    </header>


    <!-- Page Content -->
    <main class="admin-content">

        @yield('content')

    </main>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
