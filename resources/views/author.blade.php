@extends('layout')

@section('title', 'Author')

@section('content')
    <div class="card shadow-sm">
        @if(session('success'))
            <div id="alertMessage" class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div id="alertMessage" class="alert alert-danger m-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Author List</h5>

            <div>
                <span class="badge bg-primary me-2">
                    Total Authors: {{ $authors->total() }}
                </span>
                <button type="button" class="btn btn-success btn-sm"
                        data-bs-toggle="modal" data-bs-target="#authorModal"
                        data-url="{{ route('author.create') }}"
                        data-title="Add Author">
                    + Add Author
                </button>
            </div>
        </div>

        <div class="card-body">
            @if($authors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($authors as $author)
                                <tr>
                                    <td>{{ $author->id }}</td>
                                    <td>{{ $author->name }}</td>
                                    <td>
                                        <button type="button" class="btn btn-warning btn-sm"
                                                data-bs-toggle="modal" data-bs-target="#authorModal"
                                                data-url="{{ route('author.edit', $author->id) }}"
                                                data-title="Edit Author">
                                            Edit
                                        </button>
                                        <form
                                            action="{{ route('author.delete', $author->id) }}"
                                            method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this author?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $authors->links() }}
                </div>
            @else
                <div class="alert alert-info mb-0">
                    No authors found.
                </div>
            @endif
        </div>
    </div>

    <!-- Author Form Modal -->
    <div class="modal fade" id="authorModal" tabindex="-1" aria-labelledby="authorModalLabel">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="authorModalLabel">Modal Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form will be loaded here via AJAX -->
                    <div class="text-center py-5">
                        <div class="spinner-border" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary save-btn">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    @scripts
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('authorModal');
            const modal = new bootstrap.Modal(modalEl);

            // Handle modal show event
            modalEl.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget; // Button that triggered the modal
                const title = button.getAttribute('data-title');
                const url = button.getAttribute('data-url');

                // Update modal title
                const modalTitle = modalEl.querySelector('.modal-title');
                modalTitle.textContent = title;

                // Show loading state
                const modalBody = modalEl.querySelector('.modal-body');
                modalBody.innerHTML = '<div class="text-center py-5"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

                // Load form content via AJAX
                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    // Extract the form content from the response
                    // We need to get just the form card from the Blade template
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    // Look for the card element (the form wrapper)
                    const cardElement = doc.querySelector('.card');
                    if (cardElement) {
                        modalBody.innerHTML = cardElement.outerHTML;
                    } else {
                        // Fallback to body if card not found
                        modalBody.innerHTML = doc.body.innerHTML;
                    }

                    // Re-initialize any Bootstrap components in the loaded form
                    const tooltipTriggerList = [].slice.call(modalBody.querySelectorAll('[data-bs-toggle="tooltip"]'))
                    tooltipTriggerList.map(function (tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });
                })
                .catch(error => {
                    console.error('Error loading form:', error);
                    modalBody.innerHTML = '<div class="alert alert-danger">Error loading form. Please try again.</div>';
                });
            });

            // Handle form submission
            modalEl.addEventListener('click', function (event) {
                if (event.target.classList.contains('save-btn')) {
                    const form = modalEl.querySelector('form');
                    if (form) {
                        // Submit the form via AJAX
                        const formData = new FormData(form);

                        fetch(form.action, {
                            method: form.method.toUpperCase(),
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Hide modal
                                modal.hide();

                                // Show success message (using existing alert mechanism)
                                // We'll trigger a page reload to show the success message
                                // Alternatively, we could append to the page directly
                                window.location.reload();
                            } else {
                                // Show validation errors
                                const modalBody = modalEl.querySelector('.modal-body');
                                // Clear previous errors
                                modalBody.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                                modalBody.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

                                // Add error classes and messages
                                if (data.errors) {
                                    Object.keys(data.errors).forEach(field => {
                                        const input = modalBody.querySelector(`[name="${field}"]`);
                                        if (input) {
                                            input.classList.add('is-invalid');
                                            const feedback = document.createElement('div');
                                            feedback.className = 'invalid-feedback';
                                            feedback.textContent = data.errors[field][0];
                                            input.parentNode.appendChild(feedback);
                                        }
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error submitting form:', error);
                            alert('Error submitting form. Please try again.');
                        });
                    }
                }
            });
        });
    </script>
@endsection
