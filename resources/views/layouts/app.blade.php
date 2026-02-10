<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Project')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="header">
        <h1>Project Saya</h1>
    </header>

    <nav class="navbar">
        <a href="/">Beranda</a>
        <a href="/data">Data</a>
        <a href="/tentang">Tentang</a>
    </nav>

    <main class="content">
        @yield('content')
    </main>

    <footer class="footer">
        <p>&copy; 2026 Project Saya</p>
    </footer>

</body>
</html>
