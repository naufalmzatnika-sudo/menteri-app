<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Data Menteri</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('landing') }}">Data Menteri RI</a>
        <div class="navbar-nav">
            <a class="nav-link" href="{{ route('landing') }}">Beranda</a>
            <a class="nav-link" href="{{ route('menteri.index') }}">Data Menteri</a>
        </div>
    </div>
</nav>
```[cite: 18, 19]
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>