@extends('backend.layout.main')

@section('content')
<hr class="my-12">
<div class="card overflow-hidden">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Banners</h5>
        <a href="{{ route('backend.show_add_banner') }}" class="btn btn-primary">
            <i class="icon-base bx bx-plus me-2"></i>
            Add Banner
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-dark">
            <thead>
                <tr>
                    <th width="5%">S.No</th>
                    <th>Image</th>
                    <th>Headline</th>
                    <th>Subtitle</th>
                    <th>Status</th>
                    <th>Ends At</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach($banners as $index => $banner)
                <tr id="banner-row-{{ $banner->id }}">
                    <td>{{ ($banners->currentPage() - 1) * $banners->perPage() + $index + 1 }}</td>
                    <td>
                        @if($banner->banner_image)
                        <img src="{{ asset('storage/' . $banner->banner_image) }}"
                             alt="{{ $banner->headline }}"
                             class="img-thumbnail"
                             style="width: 80px; height: 60px; object-fit: cover;">
                        @else
                        <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>
                        <strong>{{ Str::limit($banner->headline, 30) }}</strong>
                    </td>
                    <td>{{ Str::limit($banner->subtitle, 20) }}</td>
                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input status-toggle"
                                   type="checkbox"
                                   data-id="{{ $banner->id }}"
                                   {{ $banner->is_active ? 'checked' : '' }}>
                            <label class="form-check-label">
                                {{ $banner->is_active ? 'Active' : 'Inactive' }}
                            </label>
                        </div>
                    </td>
                    <td>
                        @if($banner->ends_at)
                            {{ $banner->ends_at->format('Y-m-d H:i') }}
                        @else
                            <span class="text-muted">Not set</span>
                        @endif
                    </td>
                    <td>{{ $banner->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $banner->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="icon-base bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('backend.banners_edit', $banner->id) }}">
                                    <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                </a>

                                <button type="button"
                                        class="dropdown-item delete-banner-btn"
                                        data-id="{{ $banner->id }}"
                                        data-name="{{ $banner->headline }}">
                                    <i class="icon-base bx bx-trash me-1"></i> Delete
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if($banners->isEmpty())
                <tr>
                    <td colspan="9" class="text-center py-4">
                        No banners found. <a href="{{ route('backend.show_add_banner') }}">Add your first banner</a>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="card-footer">
            {{ $banners->links() }}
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
                <p>Are you sure you want to delete banner "<span id="bannerName"></span>"?</p>
                <p class="text-danger">This action cannot be undone.</p>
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
    let bannerIdToDelete = null;
    let bannerNameToDelete = null;

    // Single event handler for delete buttons
    $(document).on('click', '.delete-banner-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();

        bannerIdToDelete = $(this).data('id');
        bannerNameToDelete = $(this).data('name');

        $('#bannerName').text(bannerNameToDelete);

        // Show Bootstrap modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });

   

    // Confirm delete button click
    $('#confirmDeleteBtn').click(function() {
        if (!bannerIdToDelete) {
            return;
        }

        // Disable button and show loading
        $(this).prop('disabled', true).text('Deleting...');

        // Send AJAX request
        $.ajax({
            url: '/admin/banners/' + bannerIdToDelete,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide modal
                $('#deleteModal').modal('hide');

                // Remove row from table
                $('#banner-row-' + bannerIdToDelete).fadeOut(300, function() {
                    $(this).remove();

                    // Check if table is empty
                    if ($('tbody tr').length === 1) { // Only the "no banners" row
                        window.location.reload();
                    }
                });

                // Show success message
                showToast('success', 'Banner deleted successfully');
            },
            error: function(xhr, status, error) {
                console.error('Error deleting banner:', error);

                // Reset button
                $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                // Show error in modal without closing it
                const modalBody = $('#deleteModal .modal-body');
                const originalContent = modalBody.html();

                modalBody.html(
                    '<div class="alert alert-danger">' +
                    '<i class="bx bx-error"></i> ' +
                    'Error deleting banner. Please try again.' +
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
        bannerIdToDelete = null;
        bannerNameToDelete = null;

        // Reset button
        $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

        // Clear any error messages
        $('#deleteModal .alert').remove();
    });

    // Toast notification function
    function showToast(type, message) {
        // Create toast element
        const toast = $('<div>', {
            class: 'toast align-items-center text-white bg-' + (type === 'success' ? 'success' : 'danger') + ' border-0',
            role: 'alert',
            'aria-live': 'assertive',
            'aria-atomic': 'true'
        }).html(`
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bx ${type === 'success' ? 'bx-check-circle' : 'bx-error'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `);

        // Add to container
        $('.toast-container').append(toast);

        // Initialize and show
        const bsToast = new bootstrap.Toast(toast[0]);
        bsToast.show();

        // Remove after hidden
        toast.on('hidden.bs.toast', function() {
            $(this).remove();
        });
    }
});
</script>

