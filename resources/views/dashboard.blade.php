<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
</head>
<body style="font-family: system-ui, sans-serif; padding: 32px;">
    <h1>Dashboard Admin</h1>
    <p>Halo, {{ auth()->user()->name }}. Kamu login sebagai <strong>admin</strong>. (Halaman ini placeholder.)</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
