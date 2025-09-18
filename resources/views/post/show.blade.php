<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Post</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }
    .card {
      max-width: 700px;
      margin: 40px auto;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="card">
    <div class="card-header">
      <h3 class="mb-0">{{ $post->title ?? 'Untitled Post' }}</h3>
    </div>
    <div class="card-body">
      <p><strong>Author:</strong> {{ $post->auther ?? 'N/A' }}</p>
      <p class="mt-3">{{ $post->content ?? 'No content provided.' }}</p>
    </div>
    <div class="card-footer text-end">
      <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
      <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Edit</a>
      <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline-block;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this post?')">Delete</button>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
