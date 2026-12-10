
@extends('layouts.admin')

@section('title', 'Dashboard - TechNotes Admin')

@section('content')

    <div class="mb-4">
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-subtitle">Welcome back to your TechNotes Admin Panel.</p>
    </div>

    <!-- Dashboard Statistics -->
    <div class="row g-4 mb-4">

        <div class="col-md-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Total Blog Posts</h6>
                    <div class="admin-stat-icon">
                        <i class="bi bi-file-text"></i>
                    </div>
                </div>
                <h2>{{ $postCount }}</h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Total Comments</h6>
                    <div class="admin-stat-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </div>
                </div>
                <h2>{{ $commentCount }}</h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Total Likes</h6>
                    <div class="admin-stat-icon">
                        <i class="bi bi-heart"></i>
                    </div>
                </div>
                <h2>{{ $likeCount }}</h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="admin-stat-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6>Unread Messages</h6>
                    <div class="admin-stat-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>
                <h2>{{ $unreadMessageCount }}</h2>

                <a href="{{ url('/admin/contact-messages') }}"
                   class="text-dark small">
                    View Messages
                </a>
            </div>
        </div>

    </div>


    <!-- Recent Blog Posts -->
    <div class="admin-panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h5 class="fw-bold mb-1">Recent Blog Posts</h5>
                <p class="admin-subtitle mb-0">Manage your latest blog posts.</p>
            </div>

            <a href="{{ url('/admin/posts/create') }}" class="admin-btn">
                <i class="bi bi-plus-lg me-1"></i>
                Add New Post
            </a>

        </div>

        <div class="table-responsive">

            <table class="table table-hover admin-table mb-0">

                <thead>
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

                    @forelse($posts as $post)

                        <tr>
                            <td>{{ $post->id }}</td>

                            <td class="fw-semibold">
                                {{ $post->title }}
                            </td>

                            <td>
                                {{ $post->created_at->format('M d, Y') }}
                            </td>

                            <td>
                                {{ $post->likes()->count() }}
                            </td>

                            <td>
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}"
                                         alt="Post Image">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">

                                    <a href="{{ url('/admin/posts/' . $post->id . '/edit') }}"
                                       class="btn btn-sm btn-dark"
                                       title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>

                                    <form action="{{ url('/admin/posts/' . $post->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this post?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Delete">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                No blog posts found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

@endsection
