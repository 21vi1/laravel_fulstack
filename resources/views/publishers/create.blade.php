<!DOCTYPE html>
<html>
<head>
    <title>Tambah Publisher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>➕ Tambah Publisher</h2>
    <a href="{{ route('publishers.index') }}" class="btn btn-secondary mb-3">← Kembali</a>
    @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form action="{{ route('publishers.store') }}" method
