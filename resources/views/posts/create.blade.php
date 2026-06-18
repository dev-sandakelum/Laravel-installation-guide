<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post</title>
</head>
<body>
    <h1>Create New Post</h1>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Title:</label><br>
            <input type="text" id="title" name="title" value="{{ old('title') }}" style="width: 300px;">
        </div>
        <br>
        <div>
            <label for="body">Body:</label><br>
            <textarea id="body" name="body" rows="6" style="width: 300px;">{{ old('body') }}</textarea>
        </div>
        <br>
        <button type="submit">Save Post</button>
        <a href="{{ route('posts.index') }}">Cancel</a>
    </form>
</body>
</html>
