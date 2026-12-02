@extends('layouts.app')

@section('title', $post->title . ' - TechNotes')

@section('content')

<div class="row g-4">

    <div class="col-md-12">

        <article class="blog-post">

            <h2 class="blog-post-title">
                {{ $post->title }}
            </h2>

            <p class="blog-post-meta">
                {{ $post->created_at->format('F d, Y') }}
            </p>

            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}"
                     class="img-fluid mb-4"
                     alt="{{ $post->title }}">
            @endif

            <div class="post-content">
    {!! $post->content !!}
</div>

        </article>

        <a href="{{ url('/') }}" class="btn btn-secondary mt-4">
            Back to Home
        </a>

    </div>

</div>

@endsection