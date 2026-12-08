@extends('layouts.app')

@section('title', 'Books')

@section('content')
<h2>Books</h2>
<p><a href="{{ route('books.create') }}">Add Book</a></p>

<table>
    <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Copies Available</th>
    </tr>
    @forelse ($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->category }}</td>
            <td>{{ $book->copies_available }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="4">No books yet.</td>
        </tr>
    @endforelse
</table>
@endsection