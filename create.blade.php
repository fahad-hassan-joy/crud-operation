<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Book</title>
</head>
<body>

    <h2>Add New Book</h2>
    <a href="{{ route('books.index') }}">Back to List</a>
    <br><br>

    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>
            <label>Book Title</label><br>
            <input type="text" name="title" required>
        </p>

        <p>
            <label>Author Name</label><br>
            <input type="text" name="author" required>
        </p>

        <p>
            <label>Price</label><br>
            <input type="number" name="price" min="0" required>
        </p>

        <p>
            <label>Status</label><br>
            <select name="status" required>
                <option value="1">Available</option>
                <option value="0">Out of Stock</option>
            </select>
        </p>

        <p>
            <label>Book Image</label><br>
            <input type="file" name="image">
        </p>

        <p>
            <button type="submit">Save Book</button>
        </p>
    </form>

</body>
</html>