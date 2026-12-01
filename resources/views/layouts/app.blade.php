<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bookstore Inventory') | Bookstore Inventory</title>
</head>
<body>
    <header>
        <h1>Bookstore Inventory Management System</h1>

        @auth
            <nav>
                <a href="{{ route('books.index') }}">Book List</a> |
                <a href="{{ route('books.create') }}">Add Book</a> |
                <a href="{{ route('reports.index') }}">Reports</a> |
                Logged in as <strong>{{ auth()->user()->name }}</strong>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </nav>
        @endauth
        <hr>
    </header>

    <main>
        {{-- Flash messages --}}
        @if (session('success'))
            <p><strong>{{ session('success') }}</strong></p>
        @endif

        @yield('content')
    </main>

    <footer>
        <hr>
        <small>IT9aL Laboratory Exam &mdash; Bookstore Inventory Management System</small>
    </footer>
</body>
</html>
