<!DOCTYPE html>
<html>
<head>
    <title>CGIA Cargo Management System</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f6fa; margin: 0; }
        nav { background: #004aad; padding: 10px; text-align: center; }
        nav a { color: white; text-decoration: none; margin: 0 15px; font-weight: bold; }
        nav a:hover { text-decoration: underline; }
        .container { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #e9ecef; }
        .btn { padding: 6px 12px; background: #004aad; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background: #003080; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('ships.index') }}">Ships</a>
        <a href="#">Crew</a>
        <a href="#">Ports</a>
        <a href="#">Cargo</a>
        <a href="#">Shipments</a>
        <a href="#">Clients</a>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>

