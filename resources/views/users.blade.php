@extends('layout')

@section('content')
<div class="card">
    <div class="card-header bg-secondary text-white">
        <h4>Daftar Pengguna</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr><th>Nama</th><th>Email</th></tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
