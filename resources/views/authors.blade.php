@extends('layout')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4>Daftar Author</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr><th>Nama</th><th>Email</th></tr>
            </thead>
            <tbody>
                @foreach($authors as $a)
                <tr>
                    <td>{{ $a->name }}</td>
                    <td>{{ $a->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
