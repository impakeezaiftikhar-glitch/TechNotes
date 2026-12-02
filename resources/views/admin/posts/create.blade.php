@extends('layouts.admin')

@section('title', 'Add New Post - TechNotes')

@section('content')
<div class="container mt-5">

    <h2>Add New Blog Post</h2>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix these errors:</strong>

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.posts.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">Post Title</label>

            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Post Content</label>

            <textarea name="content"
          class="form-control"
          rows="6">{{ old('content') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Post Image</label>

            <input type="file"
       name="image"
       class="form-control"
       accept="image/jpeg,image/png,image/webp"
       required>
        </div>

       <button type="submit" class="btn text-white" style="background-color: #000000;">
    Create Post
</button>>

    </form>

</div>

<script src="https://cdn.tiny.cloud/1/k4d61sv9aq5daic02ghe9e6q2ubifder5za8tqh6b81ythmp/tinymce/8/tinymce.min.js"></script>

<script>
    tinymce.init({
        selector: 'textarea[name="content"]',
        height: 350,
        menubar: true,
        plugins: 'lists link table code wordcount',
        toolbar: 'undo redo | blocks | bold italic underline | bullist numlist | link table | code'
    });

    document.querySelector('form').addEventListener('submit', function () {
        tinymce.triggerSave();
    });
</script>

@endsection