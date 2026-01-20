<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { max-width: 600px; margin: auto; }
        header, footer { background: #f4f4f4; padding: 10px; text-align: center; }
        ul { padding-left: 20px; }
        li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <header>
        <h2>Aplikasi Manajemen Waktu Pribadi</h2>
    </header>

    <div class="container">
        @yield('content')
    </div>

    <footer>
        <p>© 2025 Laravel Project</p>
    </footer>
</body>
</html>
