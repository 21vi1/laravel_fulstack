<!DOCTYPE html>
<html>
<head>
    <title>Edit Loan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>✏️ Edit Loan</h2>
    <a href="{{ route('loans.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form action="{{ route('loans.update', $loan->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3"><label>Member</label>
            <select name="member_id" class="form-control">
                @foreach($members as $member)
                    <option value="{{ $member->id }}" {{ $loan->member_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Book</label>
            <select name="book_id" class="form-control">
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ $loan->book_id == $book->id ? 'selected' : '' }}>{{ $book->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3"><label>Loan Date</label><input type="date" name="loan_date" class="form-control" value="{{ $loan->loan_date }}"></div>
        <div class="mb-3"><label>Return Date</label><input type="date" name="return_date" class="form-control" value="{{ $loan->return_date }}"></div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
</body>
</html>
