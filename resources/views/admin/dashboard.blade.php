
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Dashboard - TechNotes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/blogs.svg') }}">
    <link href="{{ asset('css/dashboard.css') }}" rel="stylesheet">
</head>
<body>

<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">

    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="/admin/dashboard">
        TechNotes
    </a>

    <button class="navbar-toggler position-absolute d-md-none collapsed"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#sidebarMenu">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="navbar-nav ms-auto d-flex flex-row align-items-center">

    <div class="nav-item text-nowrap">
        <a href="{{ url('/') }}" class="nav-link px-3">
            View Website
        </a>
    </div>

    <div class="nav-item text-nowrap">
        <form method="POST" action="/admin/logout">
            @csrf
            <button type="submit" class="nav-link px-3 border-0 bg-transparent">
                Logout
            </button>
        </form>
    </div>

</div>

</header>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">

            <div class="position-sticky pt-3">

                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a class="nav-link active" href="/admin/dashboard">
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/dashboard') }}">
                            Blog Posts
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/posts/create') }}">
                            Add New Post
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/contact-messages') }}">
                            Contact Messages
                        </a>
                    </li>

                </ul>

            </div>

        </nav>

        <!-- Main Dashboard -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2" style="color: #060d1a;">Dashboard</h1>
            </div>

            <h2>Welcome to TechNotes Admin Panel</h2>


            <!-- Dashboard Statistics -->
            <div class="row mt-4">

                <div class="col-md-4 mb-3">
                    <div class="card text-white" style="background-color: #44474c !important;">
                        <div class="card-body">
                            <h5 class="card-title">Total Blog Posts</h5>
                            <h2>{{ $postCount }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card text-white" style="background-color: #44474c !important;">
                        <div class="card-body">
                            <h5 class="card-title">Total Comments</h5>
                            <h2>{{ $commentCount }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card text-white" style="background-color: #44474c !important;">
                        <div class="card-body">
                            <h5 class="card-title">Total Likes</h5>
                            <h2>{{ $likeCount }}</h2>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card text-white" style="background-color: #44474c !important;">
                        <div class="card-body">
                            <h5 class="card-title">Unread Messages</h5>
                            <h2>{{ $unreadMessageCount }}</h2>

                            <a href="{{ url('/admin/contact-messages') }}" class="text-white">
                                View Messages
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Recent Blog Posts -->
           <div class="d-flex justify-content-between align-items-center mt-4 mb-3">

    <h2 class="mt-4" style="color: #080f1a;">Recent Blog Posts</h2>

    <a href="{{ url('/admin/posts/create') }}" class="btn text-white" style="background-color: #020a16;">
        + Add New Post
    </a>

</div>

            <div class="table-responsive">

                <table class="table table-striped table-hover table-sm align-middle">

                  <thead class="table-secondary">
    <tr>
        <th>#</th>
        <th>Title</th>
        <th>Date</th>
        <th>Total Likes</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>
</thead>

                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td>{{ $post->id }}</td>

                                <td>{{ $post->title }}</td>

                                <td>{{ $post->created_at->format('M d, Y') }}</td>

                                <td>{{ $post->likes()->count() }}</td>

                                <td>
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}"
                                             width="60"
                                             alt="Post Image">
                                    @else
                                        No Image
                                    @endif
                                </td>

                                <td>
    <div class="d-flex align-items-center gap-2">

        <!-- Edit Icon -->
        <a href="{{ url('/admin/posts/' . $post->id . '/edit') }}"
           class="btn btn-sm text-white action-btn"
           style="background-color: #000711;"
           title="Edit">

            <i class="bi bi-pencil-fill"></i>
        </a>

        <!-- Delete Icon -->
        <form action="{{ url('/admin/posts/' . $post->id) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this post?');">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="btn btn-sm btn-danger action-btn"
                    title="Delete">

                <i class="bi bi-trash-fill"></i>
            </button>
        </form>

    </div>
</td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>

        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
