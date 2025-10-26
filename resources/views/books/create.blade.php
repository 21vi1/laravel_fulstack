<!DOCTYPE html>
<html>
<head>
    <title>Tambah Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>➕ Tambah Book</h2>
    <a href="{{ route('books.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Judul</label><input type="text" name="title" class="form-control"></div>

        <div class="mb-3"><label>Author</label>
            <select name="author_id" class="form-control">
                @foreach($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Publisher</label>
            <select name="publisher_id" class="form-control">
                @foreach($publishers as $publisher)
                    <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Tahun</label><input type="number" name="year" class="form-control"></div>
        <div class="mb-3"><label>Stock</label><input type="number" name="stock" class="form-control"></div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>
