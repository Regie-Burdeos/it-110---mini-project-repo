@extends('layouts.app')

@section('title', $book->title)

@section('content')
<h2>{{ $book->title }}</h2>

<p><strong>Author:</strong> {{ $book->author }}</p>
<p><strong>ISBN:</strong> {{ $book->isbn }}</p>
<p><strong>Category:</strong> {{ $book->category }}</p>
<p><strong>Copies Available:</strong> {{ $book->copies_available }}</p>

<p>
    <a href="{{ route('books.edit', $book) }}">Edit</a> |
    <a href="{{ route('books.index') }}">Back to Books</a>
</p>

<h3>Borrowing History</h3>

<table>
    <tr>
        <th>Borrower</th>
        <th>ID Number</th>
        <th>Borrowed</th>
        <th>Due</th>
        <th>Returned</th>
        <th>Status</th>
    </tr>
    @forelse ($book->borrowings as $borrowing)
        <tr>
            <td>{{ $borrowing->borrower_name }}</td>
            <td>{{ $borrowing->borrower_id_number }}</td>
            <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
            <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('M d, Y') : '-' }}</td>
            <td>
                @if ($borrowing->returned_at)
                    Returned
                @elseif ($borrowing->due_date->lt(today()))
                    <span class="error">Overdue</span>
                @else
                    Borrowed
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">No borrowing history yet.</td>
        </tr>
    @endforelse
</table>
@endsection