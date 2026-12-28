<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
</head>
<body>

    <h2>Edit Book</h2>
    <a href="{{ route('books.index') }}">Back to List</a>
    <br><br>

    <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Title</label><br>
        <input type="text" name="title" value="{{ $book->title }}" required><br><br>

        <label>Author</label><br>
        <input type="text" name="author" value="{{ $book->author }}"><br><br>

        <label>Price</label><br>
        <input type="number" name="price" value="{{ $book->price }}" required><br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="1" {{ $book->status == 1 ? 'selected' : '' }}>Available</option>
            <option value="0" {{ $book->status == 0 ? 'selected' : '' }}>Out of Stock</option>
        </select><br><br>

        <label>Image</label><br>
        @if ($book->image)
            <img src="{{ asset('uploads/' . $book->image) }}" width="50"><br>
        @endif
        <input type="file" name="image"><br><br>

        <button type="submit">Update Book</button>
    </form>

</body>
</html>
