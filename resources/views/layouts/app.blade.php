<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Library Log')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav a { margin-right: 15px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('books.index') }}">Books</a>
        <a href="{{ url('/borrowings/create') }}">Borrow a Book</a>
        <a href="{{ url('/borrowings') }}">Borrowing Log</a>
    </nav>
    <hr>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</body>
</html>