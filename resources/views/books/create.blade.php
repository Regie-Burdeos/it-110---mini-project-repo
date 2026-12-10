@extends('layouts.app')

@section('title', 'Add Book')

@section('content')
<h2>Add Book</h2>

<form action="{{ route('books.store') }}" method="POST">
    @csrf

    <p>
        <label>Title</label><br>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Author</label><br>
        <input type="text" name="author" value="{{ old('author') }}">
        @error('author') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>ISBN</label><br>
        <input type="text" name="isbn" value="{{ old('isbn') }}">
        @error('isbn') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Category</label><br>
        <input type="text" name="category" value="{{ old('category') }}">
        @error('category') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Copies Available</label><br>
        <input type="number" name="copies_available" value="{{ old('copies_available', 1) }}" min="0">
        @error('copies_available') <br><span class="error">{{ $message }}</span> @enderror
    </p>

    <button type="submit">Save</button>
    <a href="{{ route('books.index') }}">Cancel</a>
</form>
@endsectiongit