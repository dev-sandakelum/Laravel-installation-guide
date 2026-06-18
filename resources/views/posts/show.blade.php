<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Post</title>
</head>
<body>
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->body }}</p>
    <br>
    <a href="{{ route('posts.edit', $post->id) }}">Edit</a> |
    <a href="{{ route('posts.index') }}">Back to all posts</a>
</body>
</html>
