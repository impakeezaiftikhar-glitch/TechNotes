
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Panel - TechNotes')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
</head>
<body>

<header class="navbar navbar-dark bg-dark shadow px-3">
    <a class="navbar-brand" href="/admin/dashboard">
        TechNotes Admin
    </a>

    <form method="POST" action="/admin/logout">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm">
            Logout
        </button>
    </form>
</header>

<div class="container-fluid">
    <div class="row">

        <nav class="col-md-3 col-lg-2 bg-light min-vh-100 p-3">
            <ul class="nav flex-column">
                <li class="nav-item">
    <a class="nav-link text-dark" href="/admin/dashboard">Dashboard</a>
</li>

<li class="nav-item">
    <a class="nav-link text-dark" href="/admin/posts/create">Add New Post</a>
</li>

<li class="nav-item">
    <a class="nav-link text-dark" href="/admin/contact-messages">Contact Messages</a>
</li>
            </ul>
        </nav>

        <main class="col-md-9 col-lg-10 px-md-4 py-4">
            @yield('content')
        </main>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
