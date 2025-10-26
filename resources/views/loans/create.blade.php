<!DOCTYPE html>
<html>
<head>
    <title>Tambah Loan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>➕ Tambah Loan</h2>
    <a href="{{ route('loans.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if($errors->any())
        <div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Member</label>
            <select name="member_id" class="form-control">
                @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Book</label>
            <select name="book_id" class="form-control">
                @foreach($books as $book)
                    <option value="{{ $book->id }}">{{ $book->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Loan Date</label><input type="date" name="loan_date" class="form-control"></div>
        <div class="mb-3"><label>Return Date</label><input type="date" name="return_date" class="form-control"></div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
</body>
</html>
