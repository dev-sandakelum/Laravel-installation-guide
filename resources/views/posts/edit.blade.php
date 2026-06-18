<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Post</h1>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" style="width: 300px;">
        </div>
        <br>
        <div>
            <label for="body">Body:</label><br>
            <textarea id="body" name="body" rows="6" style="width: 300px;">{{ old('body', $post->body) }}</textarea>
        </div>
        <br>
        <button type="submit">Update Post</button>
        <a href="{{ route('posts.index') }}">Cancel</a>
    </form>
</body>
</html>
