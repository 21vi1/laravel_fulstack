<!DOCTYPE html>
<html>
<head>
    <title>Daftar Loans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>🔖 Daftar Loans</h2>
    <a href="{{ route('loans.create') }}" class="btn btn-success mb-3">Tambah Loan</a>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Member</th><th>Book</th><th>Loan Date</th><th>Return Date</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loans as $loan)
            <tr>
                <td>{{ $loan->id }}</td>
                <td>{{ $loan->member->name }}</td>
                <td>{{ $loan->book->title }}</td>
                <td>{{ $loan->loan_date }}</td>
                <td>{{ $loan->return_date }}</td>
                <td>
                    <a href="{{ route('loans.edit', $loan->id) }}" class="btn btn-primary btn-sm">Edit</a>
                    <form action="{{ route('loans.destroy', $loan->id) }}" method="POST" style="display:inline;">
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
