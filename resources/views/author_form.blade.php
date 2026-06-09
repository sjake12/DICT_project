@if (request()->ajax())
    <div class="card">
        <div class="card-header">
            <h5>{{ isset($author) ? 'Edit Author' : 'Add Author' }}</h5>
        </div>

        <div class="card-body">
            <form
                action="{{ isset($author)
                ? route('author.update', $author->id)
                : route('author.store') }}"
                method="POST">
                @csrf
                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" value="{{ $author->name ?? '' }}">
                </div>
                <button type="submit" class="btn btn-primary">
                    Save
                </button>
                <a href="{{ route('author') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </form>
        </div>
    </div>
@else
    @extends('layout')
    @section('title',
        isset($author) ? 'Edit Author' : 'Add Author')

    @section('content')
        <div class="card">
            <div class="card-header">
                <h5>{{ isset($author) ? 'Edit Author' : 'Add Author' }}</h5>
            </div>

            <div class="card-body">
                <form
                    action="{{ isset($author)
                    ? route('author.update', $author->id)
                    : route('author.store') }}"
                    method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $author->name ?? '' }}">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        Save
                    </button>
                    <a href="{{ route('author') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </form>
            </div>
        </div>
    @endsection
@endif