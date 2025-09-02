<!DOCTYPE html>
<html>
<head>
    <title>{{ $post->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('posts.index') }}">Posts Management</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('profile.edit') }}">Profile</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="card">
        <div class="card-header">
            <h1>{{ $post->title }}</h1>
        </div>
        <div class="card-body">
            <p>{{ $post->description }}</p>
        </div>
        <div class="card-footer text-muted">
            <small>Created By: {{ $post->created_by ?? $post->user->name ?? 'Unknown User' }}</small><br>
            <small>Created At: {{ $post->created_at->diffForHumans() }} ({{ $post->created_at->format('d M Y, h:i A') }})</small>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('posts.index') }}" class="btn btn-primary">Back to All Posts</a>
        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-secondary">Edit this Post</a>
    </div>
</div>
</body>
</html>
