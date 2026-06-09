@if (request()->ajax())
    <div class="card">
        <div class="card-header">
            <h5>{{ isset($movie) ? 'Edit Movie' : 'Add Movie' }}</h5>
        </div>

        <div class="card-body">
            <form
                action="{{ isset($movie)
                ? route('movies.update', $movie->id)
                : route('movies.store') }}"
                method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control" value="{{ $movie->title ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <input
                        type="text"
                        name="description"
                        class="form-control"
                        value="{{ $movie->description ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Author</label>
                    <select class="form-select" id="author_id" name="author_id" required>
                        <option value="">-- Select Author --</option>
                        @foreach($authors as $author)
                            <option
                                value="{{ $author->id }}"
                                {{ old('author_id', $movie->author_id ?? '') == $author->id ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('author_id')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label>Synopsis</label>
                    <input type="text" name="synopsis" class="form-control" value="{{ $movie->synopsis ?? '' }}">
                </div>

                <div class="mb-3">
                    <label>Current Cover Photo</label>
                    @if(isset($movie) && $movie->image_path)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $movie->image_path) }}" alt="Movie Cover" width="150">
                        </div>
                    @endif

                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">
                    Save
                </button>
                <a href="{{ route('movies') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@else
    @extends('layout')
    @section('title',
        isset($movie) ? 'Edit Movie' : 'Add Movie')

    @section('content')
        <div class="card">
            <div class="card-header">
                <h5>{{ isset($movie) ? 'Edit Movie' : 'Add Movie' }}</h5>
            </div>

            <div class="card-body">
                <form
                    action="{{ isset($movie)
                    ? route('movies.update', $movie->id)
                    : route('movies.store') }}"
                    method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="{{ $movie->title ?? '' }}">
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <input
                            type="text"
                            name="description"
                            class="form-control"
                            value="{{ $movie->description ?? '' }}">
                    </div>

                    <div class="mb-3">
                        <label>Author</label>
                        <select class="form-select" id="author_id" name="author_id" required>
                            <option value="">-- Select Author --</option>
                            @foreach($authors as $author)
                                <option
                                    value="{{ $author->id }}"
                                    {{ old('author_id', $movie->author_id ?? '') == $author->id ? 'selected' : '' }}>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('author_id')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Synopsis</label>
                        <input type="text" name="synopsis" class="form-control" value="{{ $movie->synopsis ?? '' }}">
                    </div>

                    <div class="mb-3">
                        <label>Current Cover Photo</label>
                        @if(isset($movie) && $movie->image_path)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $movie->image_path) }}" alt="Movie Cover" width="150">
                            </div>
                        @endif

                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Save
                    </button>
                    <a href="{{ route('movies') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </form>
            </div>
        </div>
    </div>
    @endsection
@endif