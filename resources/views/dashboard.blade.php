<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<div class="container">
    <h2>🏠 Dashboard</h2>
    <div class="row mt-4">
        <div class="col-md-2"><div class="card p-3 bg-primary text-white">Members: {{ $memberCount }}</div></div>
        <div class="col-md-2"><div class="card p-3 bg-success text-white">Authors: {{ $authorCount }}</div></div>
        <div class="col-md-2"><div class="card p-3 bg-warning text-white">Publishers: {{ $publisherCount }}</div></div>
        <div class="col-md-2"><div class="card p-3 bg-info text-white">Books: {{ $bookCount }}</div></div>
        <div class="col-md-2"><div class="card p-3 bg-danger text-white">Loans: {{ $loanCount }}</div></div>
    </div>
</div>
</body>
</html>
