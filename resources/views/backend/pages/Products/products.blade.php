@extends('backend.layout.main')

@section('content')
    <hr class="my-12">
    <div class="card overflow-hidden">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Products</h5>
            <a href="{{ route('backend.show_add_products') }}" class="btn btn-primary">
                <i class="icon-base bx bx-plus me-2"></i>
                Add Product
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-dark">
                <thead>
                    <tr>
                        <th width="5%">S.No</th>
                        <th>Product</th>
                        <th>Brand</th>
                        <th>Category</th>

                        <th>Price</th>

                        <th>Status</th>
                        <th>Featured</th>

                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach ($products as $index => $product)
                        <tr id="product-row-{{ $product->id }}">
                            <td>{{ ($products->currentPage() - 1) * $products->perPage() + $index + 1 }}</td>

                            <td>
                                <div class="d-flex align-items-center">
                                    @if ($product->front_image)
                                        <img src="{{ asset('storage/' . $product->front_image) }}"
                                            alt="{{ $product->name }}" class="rounded-circle me-3" width="40"
                                            height="40">
                                    @else
                                        <div class="avatar me-3">
                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                {{ substr($product->name, 0, 1) }}
                                            </span>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $product->name }}</strong>
                                        <div class="text-muted small">{{ $product->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $product->brand->name ?? '-' }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td>
                                <strong>{{ number_format($product->selling_price, 2) }}</strong>
                                @if ($product->compare_price)
                                    <div class="text-muted small text-decoration-line-through">
                                        {{ number_format($product->compare_price, 2) }}
                                    </div>
                                @endif
                            </td>



                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input status-toggle" type="checkbox"
                                        data-id="{{ $product->id }}" {{ $product->is_active ? 'checked' : '' }}>
                                </div>
                            </td>

                            <td>
                                @if ($product->is_featured)
                                    <span class="badge bg-success">Yes</span>
                                @else
                                    <span class="badge bg-secondary">No</span>
                                @endif
                            </td>



                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown">
                                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('backend.products_edit', $product->id) }}">
                                            <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                        </a>
                                        <a class="dropdown-item" href="#" target="_blank">
                                            <i class="icon-base bx bx-show me-1"></i> View
                                        </a>
                                        <button type="button" class="dropdown-item delete-product-btn"
                                            data-id="{{ $product->id }}" data-name="{{ $product->name }}">
                                            <i class="icon-base bx bx-trash me-1"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    @if ($products->isEmpty())
                        <tr>
                            <td colspan="11" class="text-center py-4">
                                No products found. <a href="{{ route('backend.show_add_products') }}">Add your first
                                    product</a>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
            <div class="card-footer">
                {{ $products->links() }}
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
                    <p>Are you sure you want to delete product "<span id="productName"></span>"?</p>
                    <p class="text-danger">This action cannot be undone and will delete all associated images.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Yes, Delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            let productIdToDelete = null;
            let productNameToDelete = null;

            // Status toggle
            $(document).on('change', '.status-toggle', function() {
                const productId = $(this).data('id');
                const isActive = $(this).is(':checked');

                $.ajax({
                    url: '/admin/products/' + productId + '/status',
                    type: 'PUT',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: isActive ? 'active' : 'inactive'
                    },
                    success: function(response) {
                        toastr.success('Status updated successfully');
                    },
                    error: function(xhr) {
                        toastr.error('Error updating status');
                        // Revert toggle
                        $(this).prop('checked', !isActive);
                    }
                });
            });

            // Delete button handler
            $(document).on('click', '.delete-product-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();

                productIdToDelete = $(this).data('id');
                productNameToDelete = $(this).data('name');

                $('#productName').text(productNameToDelete);

                // Show Bootstrap modal
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
                deleteModal.show();
            });

            // Confirm delete button click
            $('#confirmDeleteBtn').click(function() {
                if (!productIdToDelete) {
                    return;
                }

                // Disable button and show loading
                $(this).prop('disabled', true).text('Deleting...');

                // Send AJAX request
                $.ajax({
                    url: '/admin/products/' + productIdToDelete,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Hide modal
                        $('#deleteModal').modal('hide');

                        // Remove row from table
                        $('#product-row-' + productIdToDelete).remove();

                        // Show success message
                        toastr.success(response.message || 'Product deleted successfully');
                    },
                    error: function(xhr, status, error) {
                        console.error('Error deleting product:', error);

                        // Reset button
                        $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                        // Show error in modal without closing it
                        const modalBody = $('#deleteModal .modal-body');
                        const originalContent = modalBody.html();

                        modalBody.html(
                            '<div class="alert alert-danger">' +
                            '<i class="bx bx-error"></i> ' +
                            'Error deleting product. Please try again.' +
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
                productIdToDelete = null;
                productNameToDelete = null;

                // Reset button
                $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                // Clear any error messages
                $('#deleteModal .alert').remove();
            });
        });
    </script>
@endpush
