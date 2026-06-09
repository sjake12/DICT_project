@if (request()->ajax())
    <div class="card">
        <div class="card-header">
            <h5>{{ isset($book) ? 'Edit Book' : 'Add Book' }}</h5>
        </div>

        <div class="card-body">
            <form
                action="{{ isset($book)
                ? route('books.update', $book->id)
                : route('books.store') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $book->title ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Author</label>
                    <select class="form-select" id="author_id" name="author_id" required>
                        <option value="">-- Select Author --</option>
                        @foreach($authors as $author)
                            <option
                                value="{{ $author->id }}"
                                {{ old('author_id', $book->author_id ?? '') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Genre</label>
                    <input type="text" name="genre" class="form-control" value="{{ $book->genre ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Current Cover Photo</label>
                    @if(isset($book) && $book->image_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $book->image_path) }}" alt="Movie Cover" width="150">
                        </div>
                    @endif

                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Publication Year</label>
                    <input
                        type="text"
                        name="publication_year"
                        class="form-control"
                        value="{{ $book->publication_year ?? '' }}">
                </div>
                <button type="submit" class="btn btn-primary">
                    Save
                </button>
                <a href="{{ route('books') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@else
    @extends('layout')
    @section('title',
        isset($book) ? 'Edit Book' : 'Add Book')

    @section('content')
        <div class="card">
            <div class="card-header">
                <h5>{{ isset($book) ? 'Edit Book' : 'Add Book' }}</h5>
        </div>

        <div class="card-body">
            <form
                action="{{ isset($book)
                ? route('books.update', $book->id)
                : route('books.store') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $book->title ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Author</label>
                    <select class="form-select" id="author_id" name="author_id" required>
                        <option value="">-- Select Author --</option>
                        @foreach($authors as $author)
                            <option
                                value="{{ $author->id }}"
                                {{ old('author_id', $book->author_id ?? '') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Genre</label>
                    <input type="text" name="genre" class="form-control" value="{{ $book->genre ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Current Cover Photo</label>
                    @if(isset($book) && $book->image_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $book->image_path) }}" alt="Movie Cover" width="150">
                        </div>
                    @endif

                    <input type="file" name="image" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Publication Year</label>
                    <input
                        type="text"
                        name="publication_year"
                        class="form-control"
                        value="{{ $book->publication_year ?? '' }}">
                </div>
                <button type="submit" class="btn btn-primary">
                    Save
                </button>
                <a href="{{ route('books') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
    @endsection
@endif