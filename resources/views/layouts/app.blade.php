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
        th { background: #eee; }
        .success { color: green; }
        .error { color: red; }
        .overdue-row { background: #ffd6d6; color: #b00000; }
        .active-filter { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('books.index') }}">Books</a>
        <a href="{{ route('borrowings.create') }}">Borrow a Book</a>
        <a href="{{ route('borrowings.index') }}">Borrowing Log</a>
    </nav>
    <hr>

    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @yield('content')
</body>
</html>