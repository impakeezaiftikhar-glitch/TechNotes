
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post - TechNotes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h2>Edit Blog Post</h2>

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

    <form method="POST"
          action="{{ url('/admin/posts/' . $post->id) }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Post Title</label>

            <input type="text"
                   name="title"
                   class="form-control"
                   value="{{ old('title', $post->title) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Post Content</label>

            <textarea name="content"
                      class="form-control"
                      rows="6">{!! old('content', $post->content) !!}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image</label>
            <br>

            @if($post->image)
                <img src="{{ asset('storage/' . $post->image) }}"
                     width="150"
                     class="mb-3">
            @else
                <p>No image uploaded.</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Choose New Image (Optional)</label>

            <input type="file"
                   name="image"
                   class="form-control"
                   accept="image/jpeg,image/png,image/webp">
        </div>

        <button type="submit" class="btn btn-primary">
            Update Post
        </button>

        <a href="{{ url('/admin/dashboard') }}"
           class="btn btn-secondary">
            Cancel
        </a>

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

</body>
</html>
