@extends('layouts.app')

@section('title', 'Borrow a Book')

@section('content')
<h2>Borrow a Book</h2>

@if ($books->isEmpty())
    <p class="error">No books are available to borrow right now.</p>
@else
<form action="{{ route('borrowings.store') }}" method="POST">
    @csrf

    <p>
        <label>Book</label><br>
        <select name="book_id">
            <option value="">-- Select a book --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                    {{ $book->title }} ({{ $book->copies_available }} available)
                </option>
            @endforeach
        </select>
        @error('book_id') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Borrower Name</label><br>
        <input type="text" name="borrower_name" value="{{ old('borrower_name') }}">
        @error('borrower_name') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Borrower ID Number</label><br>
        <input type="text" name="borrower_id_number" value="{{ old('borrower_id_number') }}">
        @error('borrower_id_number') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Due Date</label><br>
        <input type="date" name="due_date" value="{{ old('due_date') }}"
               min="{{ now()->addDay()->toDateString() }}">
        @error('due_date') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <button type="submit">Borrow</button>
    <a href="{{ route('books.index') }}">Cancel</a>
</form>
@endif
@endsection