<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Stockify</title>
</head>
<body>
    <h1>Selamat Datang di Stockify!</h1>
    <p>Login berhasil.</p>
    <p>Selamat datang, {{ auth()->user()->name }}.</p>
    <p>Role: {{ auth()->user()->role }}</p>
</body>
</html>
