<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Customer</title>
</head>
<body style="font-family: system-ui, sans-serif; padding: 32px;">
    <h1>Halo, {{ auth()->user()->name }}!</h1>
    <p>Kamu login sebagai <strong>customer</strong>. (Halaman ini placeholder, nanti diganti halaman menu/pemesanan.)</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
