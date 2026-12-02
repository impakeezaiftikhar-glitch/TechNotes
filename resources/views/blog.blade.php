
@extends('layouts.app')

@section('title', 'TechNotes - Home')

@section('content')

<div class="container-fluid">

   <h3 class="pb-4 mb-4 border-bottom fw-bold">
    Latest Blog Posts
</h3>

    <div class="row row-cols-1 row-cols-md-3 g-4">

        @forelse($posts as $post)

            <div class="col">

                <article class="blog-card h-100">

                    @if($post->image)
                        <a href="{{ url('/posts/' . $post->id) }}">
    <img
        src="{{ asset('storage/' . $post->image) }}"
        class="img-fluid w-100 blog-card-image"
        alt="{{ $post->title }}"
    >
</a>
                    @endif

                    <div class="pt-3">

                        <p class="blog-post-meta mb-2">
                            {{ $post->created_at->format('F d, Y') }}
                        </p>

                        <h4 class="blog-card-title">
    <a href="{{ url('/posts/' . $post->id) }}"
       class="text-dark text-decoration-none">
        {{ $post->title }}
    </a>
</h4>

                        <p>
                            {{ Str::limit(strip_tags($post->content), 80) }}
                        </p>

                        <p class="text-muted">
                            {{ $post->likes_count }} Likes
                            |
                            {{ $post->comments_count }} Comments
                        </p>

                         <a href="{{ url('/posts/' . $post->id) }}"
   class="btn btn-primary mb-4">
    Read More
</a>

                    </div>

                </article>

            </div>

        @empty

            <p>No blog posts available yet.</p>

        @endforelse

    </div>

</div>

@endsection
