<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Restoran</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center;
               background: #f4f1ec; font-family: system-ui, sans-serif; color: #2b2b2b; }
        .card { width: 100%; max-width: 400px; background: #FCFBE8; padding: 32px; border-radius: 12px;
                box-shadow: 0 4px 20px rgba(0,0,0,.08); }
        h1 { margin: 0 0 20px; font-size: 24px; }
        label { display: block; margin: 14px 0 6px; font-size: 14px; font-weight: 600; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px; }
        .remember { display: flex; align-items: center; gap: 8px; margin-top: 14px; font-size: 14px; }
        button { width: 100%; margin-top: 20px; padding: 11px; border: 0; border-radius: 8px;
                 background: #c2410c; color: #FCFBE8; font-size: 16px; cursor: pointer; }
        button:hover { background: #B30000; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .alert { background: #fee2e2; color: #B30000; padding: 10px 12px; border-radius: 8px; font-size: 14px; }
        .link { margin-top: 16px; text-align: center; font-size: 14px; }
        .link a { color: #c2410c; }
    </style>
</head>
<body>
    <div class="card">
        @yield('content')
    </div>
</body>
</html>
