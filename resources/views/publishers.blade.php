<!DOCTYPE html>
<html>
<head>
    <title>Daftar Publishers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h2 class="mb-3">📕 Daftar Publishers</h2>
        <a href="{{ route('publishers.create') }}" class="btn btn-success mb-3">Tambah Publisher</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th><th>Nama</th><th>Alamat</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($publishers as $publisher)
                    <tr>
                        <td>{{ $publisher->id }}</td>
                        <td>{{ $publisher->name }}</td>
                        <td>{{ $publisher->address }}</td>
                        <td>
                            <a href="{{ route('publishers.edit', $publisher->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('publishers.destroy', $publisher->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
