@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<h2>Edit Book</h2>

<form action="{{ route('books.update', $book) }}" method="POST">
    @csrf
    @method('PUT')

    <p>
        <label>Title</label><br>
        <input type="text" name="title" value="{{ old('title', $book->title) }}">
        @error('title') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Author</label><br>
        <input type="text" name="author" value="{{ old('author', $book->author) }}">
        @error('author') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>ISBN</label><br>
        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
        @error('isbn') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Category</label><br>
        <input type="text" name="category" value="{{ old('category', $book->category) }}">
        @error('category') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Copies Available</label><br>
        <input type="number" name="copies_available" value="{{ old('copies_available', $book->copies_available) }}" min="0">
        @error('copies_available') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <button type="submit">Update</button>
    <a href="{{ route('books.index') }}">Cancel</a>
</form>
@endsection