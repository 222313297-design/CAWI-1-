<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; }
        .container { max-width: 600px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #444; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: bold; }
        input[type="text"], textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; color: white; border: none; cursor: pointer; font-size: 16px; }
        .btn-update { background-color: #28a745; }
        .link-back { display: inline-block; margin-top: 20px; color: #007BFF; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Buku</h1>
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Judul:</label>
                <input type="text" name="title" value="{{ $book->title }}">
            </div>
            <div class="form-group">
                <label>Penulis:</label>
                <input type="text" name="author" value="{{ $book->author }}">
            </div>
            <div class="form-group">
                <label>Deskripsi:</label>
                <textarea name="description" rows="4">{{ $book->description }}</textarea>
            </div>
            <button type="submit" class="btn btn-update">Perbarui</button>
        </form>
        <a href="{{ route('books.index') }}" class="link-back">Kembali ke Daftar Buku</a>
    </div>
</body>
</html>