@extends('layouts.app')

@section('title', 'Borrowing Log')

@section('content')
<h2>Borrowing Log</h2>

<p>
    Filter:
    <a href="{{ route('borrowings.index') }}" class="{{ $status === 'all' ? 'active-filter' : '' }}">All</a> |
    <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}" class="{{ $status === 'borrowed' ? 'active-filter' : '' }}">Borrowed</a> |
    <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}" class="{{ $status === 'overdue' ? 'active-filter' : '' }}">Overdue</a> |
    <a href="{{ route('borrowings.index', ['status' => 'returned']) }}" class="{{ $status === 'returned' ? 'active-filter' : '' }}">Returned</a>
</p>

<table>
    <tr>
        <th>Book</th>
        <th>Borrower</th>
        <th>ID Number</th>
        <th>Borrowed</th>
        <th>Due</th>
        <th>Returned</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    @forelse ($borrowings as $borrowing)
        <tr class="{{ $borrowing->status === 'Overdue' ? 'overdue-row' : '' }}">
            <td>{{ $borrowing->book->title }}</td>
            <td>{{ $borrowing->borrower_name }}</td>
            <td>{{ $borrowing->borrower_id_number }}</td>
            <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
            <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('M d, Y') : '-' }}</td>
            <td>{{ $borrowing->status }}</td>
            <td>
                @if (! $borrowing->returned_at)
                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                          onsubmit="return confirm('Mark this book as returned?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit">Return</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8">No borrowing records found.</td>
        </tr>
    @endforelse
</table>
@endsection