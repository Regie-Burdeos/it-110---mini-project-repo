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
        <th>Actions</th>
    </tr>
    @forelse ($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->category }}</td>
            <td>{{ $book->copies_available }}</td>
            <td>
                <a href="{{ route('books.show', $book) }}">View</a> |
                <a href="{{ route('books.edit', $book) }}">Edit</a> |
                <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Delete this book?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5">No books yet.</td>
        </tr>
    @endforelse
</table>
@endsection