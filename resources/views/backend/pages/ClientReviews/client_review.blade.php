@extends('backend.layout.main')

@section('content')
    <hr class="my-12">
    <div class="card overflow-hidden">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Client Reviews</h5>
            <a href="{{ route('backend.show_add_client_reviews') }}" class="btn btn-primary">
                <i class="icon-base bx bx-plus me-2"></i>
                Add Client Review
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-dark">
                <thead>
                    <tr>
                        <th width="5%">S.No</th>
                        <th width="10%">Image</th>
                        <th>Client</th>
                        <th>Review</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($reviews as $index => $review)
                        <tr id="review-row-{{ $review->id }}">
                            <td>{{ ($reviews->currentPage() - 1) * $reviews->perPage() + $index + 1 }}</td>

                            <td>
                                @if ($review->image)
                                    <img src="{{ asset('storage/' . $review->image) }}" alt="{{ $review->client_name }}"
                                        class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="bx bx-user text-muted"></i>
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex flex-column">
                                    <strong>{{ $review->client_name }}</strong>
                                    @if ($review->client_position)
                                        <small class="text-muted">{{ $review->client_position }}</small>
                                    @endif
                                    @if ($review->company)
                                        <small class="text-info">{{ $review->company }}</small>
                                    @endif
                                </div>
                            </td>

                            <td>
                                <div class="review-text" title="{{ $review->review }}">
                                    @php
                                        // Show only 20-30 characters
                                        $reviewText = $review->review ?? '';
                                        $shortText =
                                            strlen($reviewText) > 30 ? substr($reviewText, 0, 30) . '...' : $reviewText;
                                    @endphp
                                    {{ $shortText }}
                                </div>
                            </td>

                            <td>

                                <span class="badge {{ $review->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $review->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>{{ $review->created_at->format('Y-m-d H:i') }}</td>

                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item"
                                            href="{{ route('backend.client_reviews_edit', $review->id) }}">
                                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                        </a>

                                        <button type="button" class="dropdown-item delete-review-btn"
                                            data-id="{{ $review->id }}" data-name="{{ $review->client_name }}">
                                            <i class="icon-base bx bx-trash me-1"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @if ($reviews->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                No client reviews found. <a href="{{ route('backend.show_add_client_reviews') }}">Add your
                                    first client review</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <div class="card-footer">
                {{ $reviews->links() }}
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
                    <p>Are you sure you want to delete review from "<span id="clientName"></span>"?</p>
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
        let reviewIdToDelete = null;
        let clientNameToDelete = null;

        // Status toggle
        $(document).on('change', '.status-toggle', function() {
            const reviewId = $(this).data('id');
            const isActive = $(this).is(':checked');

            $.ajax({
                url: '/admin/client-reviews/' + reviewId + '/status',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: isActive ? 'active' : 'inactive'
                },
                success: function(response) {
                    toastr.success('Review status updated successfully');
                    // Reload after 1 second to update status badge
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                },
                error: function(xhr) {
                    toastr.error('Error updating status');
                    // Revert toggle
                    $(this).prop('checked', !isActive);
                }
            });
        });

        // Delete button handler
        $(document).on('click', '.delete-review-btn', function(e) {
            e.preventDefault();
            e.stopPropagation();

            reviewIdToDelete = $(this).data('id');
            clientNameToDelete = $(this).data('name');

            $('#clientName').text(clientNameToDelete);

            // Show Bootstrap modal
            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        });

        // Confirm delete button click
        $('#confirmDeleteBtn').click(function() {
            if (!reviewIdToDelete) {
                return;
            }

            // Disable button and show loading
            $(this).prop('disabled', true).text('Deleting...');

            // Send AJAX request
            $.ajax({
                url: '/admin/client-reviews/' + reviewIdToDelete,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    // Hide modal
                    $('#deleteModal').modal('hide');

                    // Remove row from table
                    $('#review-row-' + reviewIdToDelete).remove();

                    // Show success message
                    toastr.success(response.message ||
                        'Client review deleted successfully');
                },
                error: function(xhr, status, error) {
                    console.error('Error deleting review:', error);

                    // Reset button
                    $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                    // Show error in modal without closing it
                    const modalBody = $('#deleteModal .modal-body');
                    const originalContent = modalBody.html();

                    modalBody.html(
                        '<div class="alert alert-danger">' +
                        '<i class="bx bx-error"></i> ' +
                        'Error deleting review. Please try again.' +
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
            reviewIdToDelete = null;
            clientNameToDelete = null;

            // Reset button
            $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

            // Clear any error messages
            $('#deleteModal .alert').remove();
        });
    });
</script>
