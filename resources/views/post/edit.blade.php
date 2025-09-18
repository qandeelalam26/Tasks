<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .form-container {
      max-width: 600px;
      margin: 40px auto;
      padding: 30px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="container">
  <div class="form-container">
    <h2 class="mb-4 text-center">Edit Post</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
      @csrf
      @method('PUT') {{-- for updating --}}

      <!-- Title -->
      <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $post->title) }}">
      </div>

      <!-- Content -->
      <div class="mb-3">
        <label for="content" class="form-label">Content</label>
        <textarea class="form-control" id="content" name="content" rows="5">{{ old('content', $post->content) }}</textarea>
      </div>

      <!-- Author -->
      <div class="mb-3">
        <label for="auther" class="form-label">Author</label>
        <input type="text" class="form-control" id="auther" name="auther" value="{{ old('auther', $post->auther) }}">
      </div>

      <button type="submit" class="btn btn-primary w-100">Update Post</button>
    </form>

    <div class="mt-3 text-center">
      <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
