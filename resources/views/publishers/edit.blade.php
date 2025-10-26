<!DOCTYPE html>
<html>
<head>
    <title>Edit Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>✏️ Edit Publisher</h2>
    <a href="{{ route('publishers.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form action="{{ route('publishers.update', $publisher->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label>Nama</label><input type="text" name="name" class="form-control" value="{{ $publisher->name }}"></div>
        <div class="mb-3"><label>Alamat</label><input type="text" name="address" class="form-control" value="{{ $publisher->address }}"></div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
</body>
</html>
