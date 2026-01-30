@extends('backend.layout.main')

@section('content')
<hr class="my-12">
<div class="card overflow-hidden">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Brands</h5>
        <a href="{{ route('backend.show_add_brands') }}" class="btn btn-primary">
            <i class="icon-base bx bx-plus me-2"></i>
            Add Brand
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-dark">
            <thead>
                <tr>
                    <th width="5%">S.No</th>

                    <th>Brand Name</th>

                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach($brands as $index => $brand)
                <tr id="brand-row-{{ $brand->id }}">
                    <td>{{ ($brands->currentPage() - 1) * $brands->perPage() + $index + 1 }}</td>

                    <td>
                        <strong>{{ $brand->name }}</strong>
                    </td>

                    <td>
                        <span class="badge {{ $brand->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($brand->status) }}
                        </span>
                    </td>
                    <td>{{ $brand->created_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $brand->updated_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="icon-base bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('backend.brands_edit', $brand->id) }}">
                                    <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                </a>

                                <button type="button"
                                        class="dropdown-item delete-brand-btn"
                                        data-id="{{ $brand->id }}"
                                        data-name="{{ $brand->name }}">
                                    <i class="icon-base bx bx-trash me-1"></i> Delete
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if($brands->isEmpty())
                <tr>
                    <td colspan="8" class="text-center py-4">
                        No brands found. <a href="{{ route('backend.show_add_brands') }}">Add your first brand</a>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="card-footer">
            {{ $brands->links() }}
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
                <p>Are you sure you want to delete brand "<span id="brandName"></span>"?</p>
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
    let brandIdToDelete = null;
    let brandNameToDelete = null;

    // Single event handler for delete buttons
    $(document).on('click', '.delete-brand-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();

        brandIdToDelete = $(this).data('id');
        brandNameToDelete = $(this).data('name');

        $('#brandName').text(brandNameToDelete);

        // Show Bootstrap modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });

    // Confirm delete button click
    $('#confirmDeleteBtn').click(function() {
        if (!brandIdToDelete) {
            return;
        }

        // Disable button and show loading
        $(this).prop('disabled', true).text('Deleting...');

        // Send AJAX request
        $.ajax({
            url: '/admin/brands/' + brandIdToDelete,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide modal
                $('#deleteModal').modal('hide');

                // Reload the page to reflect changes
                window.location.reload();
            },
            error: function(xhr, status, error) {
                console.error('Error deleting category:', error);

                // Reset button
                $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                // Show error in modal without closing it
                const modalBody = $('#deleteModal .modal-body');
                const originalContent = modalBody.html();

                modalBody.html(
                    '<div class="alert alert-danger">' +
                    '<i class="bx bx-error"></i> ' +
                    'Error deleting category. Please try again.' +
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
        brandIdToDelete = null;
        brandNameToDelete = null;

        // Reset button
        $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

        // Clear any error messages
        $('#deleteModal .alert').remove();
    });
});
</script>
