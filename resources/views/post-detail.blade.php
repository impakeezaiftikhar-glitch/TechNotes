
@extends('layouts.app')

@section('title', $post->title . ' - TechNotes')

@section('content')

<style>
    .post-content,
    .post-content * {
        color: #212529 !important;
    }
</style>

<div class="row g-4 mt-2">

    <div class="col-12">

        <article class="blog-post">
            @if($post->image)
    <div class="border rounded-3 p-3 bg-white shadow-sm mb-4">
        <img src="{{ asset('storage/' . $post->image) }}"
             class="img-fluid w-100 rounded-3"
             style="height: 600px; object-fit: cover;"
             alt="{{ $post->title }}">
    </div>
@endif

            <div class="border rounded-3 p-4 bg-white shadow-sm mb-4">
    <div class="post-content text-dark px-5" style="text-align: justify; font-size: 16px; line-height: 1.8;">
        {!! $post->content !!}
    </div>
</div>

       
        </article>

        <hr class="my-4">


<form action="{{ url('/posts/' . $post->id . '/like') }}"
      method="POST"
      class="mb-3">

    @csrf

    <button type="submit" class="btn text-white" style="background-color: #03070c;">
    Like ({{ $post->likes->count() }})
</button>

</form>


        
<div class="row g-4 mt-3">

    <!-- Left Side: Comment Form -->
    <div class="col-md-8">

        <div class="border rounded-3 p-4 bg-white shadow-sm h-100">

            <h3 class="mb-4">Leave a Comment</h3>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p class="mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ url('/posts/' . $post->id . '/comments') }}"
                  method="POST">

                @csrf

             <div class="mb-3">
    <label class="form-label fw-bold">Your Name</label>
    <input type="text"
           name="reader_name"
           class="form-control"
           value="{{ old('reader_name') }}"
           required>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Your Comment</label>
    <textarea name="comment_text"
              class="form-control"
              rows="5"
              required>{{ old('comment_text') }}</textarea>
</div>

                <button type="submit"
                        class="btn text-white"
                        style="background-color: #000307;">
                    Submit Comment
                </button>

            </form>

        </div>

    </div>

    <!-- Right Side: Submitted Comments -->
    <div class="col-md-4">

        <div class="border rounded-3 p-4 bg-white shadow-sm h-100">

            <h3 class="mb-4">Comments</h3>

            @foreach($post->comments as $comment)

                <div class="border rounded-3 p-3 mb-3">

                    <h5 class="mb-2">{{ $comment->reader_name }}</h5>

                    <p class="mb-2">{{ $comment->comment_text }}</p>

                    <small class="text-muted">
                        {{ $comment->created_at->format('F d, Y') }}
                    </small>

                </div>

            @endforeach

        </div>

    </div>

</div>

        <a href="{{ url('/') }}" class="btn btn-secondary mt-3">
            Back to Home
        </a>


    </div>

</div>

@endsection
