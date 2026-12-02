
@extends('layouts.app')

@section('title', 'Introduction to Web Development - TechNotes')

@section('content')

<div class="row g-5 mt-2">

    <div class="col-md-12">

        <a href="/" class="btn btn-outline-secondary btn-sm mb-4">
            ← Back to Home
        </a>

        <article class="blog-post">

            <h1 class="blog-post-title">
                Introduction to Web Development
            </h1>

            <p class="blog-post-meta">
                November 19, 2026 by <a href="#">Admin</a>
            </p>

            <img
                src="https://images.unsplash.com/photo-1498050108023-c5249f4df085"
                class="img-fluid rounded mb-4"
                alt="Web Development">

            <p>
                Web development is the process of creating websites
                and web applications using different technologies.
            </p>

            <h3>Frontend Development</h3>

            <p>
                Frontend development focuses on the visual part of
                a website that users interact with. It uses HTML,
                CSS, JavaScript and frameworks like Bootstrap.
            </p>

            <h3>Backend Development</h3>

            <p>
                Backend development handles server-side operations,
                databases and application logic. Laravel and PHP
                are examples of backend technologies.
            </p>

            <hr>

            <div class="mb-4">
                <button class="btn btn-outline-primary">
                    ♥ Like
                </button>

                <span class="text-muted ms-2">12 Likes</span>
            </div>

        </article>

        <!-- Comment Form -->
        <div class="mt-5">

            <h3>Leave a Comment</h3>

            <form>

                <div class="mb-3">
                    <label class="form-label">Your Name</label>
                    <input type="text" class="form-control"
                           placeholder="Enter your name">
                </div>

                <div class="mb-3">
                    <label class="form-label">Comment</label>
                    <textarea class="form-control" rows="4"
                              placeholder="Write your comment"></textarea>
                </div>

                <button type="button" class="btn btn-primary">
                    Post Comment
                </button>

            </form>

        </div>

        <!-- Previous Comments -->
        <div class="mt-5">

            <h3>Previous Comments</h3>

            <div class="border rounded p-3 mb-3">
                <strong>Ali</strong>
                <small class="text-muted">November 19, 2026</small>
                <p class="mb-0 mt-2">
                    Very useful article. Thanks for sharing!
                </p>
            </div>

            <div class="border rounded p-3 mb-3">
                <strong>Ahmed</strong>
                <small class="text-muted">November 19, 2026</small>
                <p class="mb-0 mt-2">
                    This helped me understand web development.
                </p>
            </div>

        </div>

    </div>

</div>

@endsection