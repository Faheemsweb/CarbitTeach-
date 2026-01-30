@extends('backend.layout.main')

@section('content')
    <hr class="my-12">
    <div class="card overflow-hidden">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Posters</h5>
            <a href="{{ route('backend.show_add_posters') }}" class="btn btn-primary">
                <i class="icon-base bx bx-plus me-2"></i>
                Add Poster
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-dark">
                <thead>
                    <tr>
                        <th width="5%">S.No</th>
                        <th width="15%">Image</th>
                        <th>Text</th>
                        <th>Subtext</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($posters as $index => $poster)
                        <tr id="poster-row-{{ $poster->id }}">
                            <td>{{ ($posters->currentPage() - 1) * $posters->perPage() + $index + 1 }}</td>

                            <td>
                                @if ($poster->image)
                                    <img src="{{ asset('storage/' . $poster->image) }}" alt="{{ $poster->display_text }}"
                                        class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                        style="width: 80px; height: 80px;">
                                        <i class="bx bx-image text-muted" style="font-size: 24px;"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                @if ($poster->text)
                                    <strong>{{ $poster->text }}</strong>
                                @else
                                    <span class="text-muted">No text</span>
                                @endif
                            </td>

                            <td>
                                @if ($poster->subtext)
                                    <span class="text-muted">{{ $poster->subtext }}</span>
                                @else
                                    <span class="text-muted">No subtext</span>
                                @endif
                            </td>

                            <td>{{ $poster->created_at->format('Y-m-d H:i') }}</td>

                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('backend.posters_edit', $poster->id) }}">
                                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                        </a>

                                        <button type="button" class="dropdown-item delete-poster-btn"
                                            data-id="{{ $poster->id }}" data-name="{{ $poster->display_text }}">
                                            <i class="icon-base bx bx-trash me-1"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @if ($posters->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                No posters found. <a href="{{ route('backend.show_add_posters') }}">Add your first
                                    poster</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <div class="card-footer">
                {{ $posters->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete poster "<span id="posterName"></span>"?</p>
                    <p class="text-danger">This action cannot be undone and will delete the associated image.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        let posterIdToDelete = null;
        let posterNameToDelete = null;

        // Delete button handler
        $(document).on('click', '.delete-poster-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();

            posterIdToDelete = $(this).data('id');
            posterNameToDelete = $(this).data('name');

            $('#posterName').text(posterNameToDelete);

            // Show Bootstrap modal
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        });

        // Confirm delete button click
        $('#confirmDeleteBtn').click(function() {
            if (!posterIdToDelete) {
                return;
            }

            // Disable button and show loading
            $(this).prop('disabled', true).text('Deleting...');

            // Send AJAX request
            $.ajax({
                url: '/admin/posters/' + posterIdToDelete,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Hide modal
                    $('#deleteModal').modal('hide');

                    // Remove row from table
                    $('#poster-row-' + posterIdToDelete).remove();

                    // Show success message
                    toastr.success(response.message || 'Poster deleted successfully');
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting poster:', error);

                    // Reset button
                    $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                    // Show error in modal without closing it
                    const modalBody = $('#deleteModal .modal-body');
                    const originalContent = modalBody.html();

                    modalBody.html(
                        '<div class="alert alert-danger">' +
                        '<i class="bx bx-error"></i> ' +
                        'Error deleting poster. Please try again.' +
                        '</div>' +
                        originalContent
                    );

                    // Reset modal content after 3 seconds
                    setTimeout(function() {
                        modalBody.html(originalContent);
                    }, 3000);
                }
            });
        });

        // Reset modal when hidden
        $('#deleteModal').on('hidden.bs.modal', function() {
            // Reset variables
            posterIdToDelete = null;
            posterNameToDelete = null;

            // Reset button
            $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

            // Clear any error messages
            $('#deleteModal .alert').remove();
        });
    });
</script>
