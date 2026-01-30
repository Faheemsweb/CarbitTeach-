@extends('backend.layout.main')

@section('content')
<hr class="my-12">
<div class="card overflow-hidden">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Deals</h5>
        <a href="{{ route('backend.show_add_deals') }}" class="btn btn-primary">
            <i class="icon-base bx bx-plus me-2"></i>
            Add Deal
        </a>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-dark">
            <thead>
                <tr>
                    <th width="5%">S.No</th>
                    <th>Product</th>
                    <th>Brand</th>
                    <th>Processor</th>
                    <th>Deal Date</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @foreach($deals as $index => $deal)
                <tr id="deal-row-{{ $deal->id }}">
                    <td>{{ ($deals->currentPage() - 1) * $deals->perPage() + $index + 1 }}</td>

                    <td>
                        <div class="d-flex align-items-center">
                            @if($deal->product->front_image)
                                <img src="{{ asset('storage/' . $deal->product->front_image) }}"
                                     alt="{{ $deal->product->name }}"
                                     class="rounded-circle me-3"
                                     width="40"
                                     height="40">
                            @else
                                <div class="avatar me-3">
                                    <span class="avatar-initial rounded-circle bg-label-primary">
                                        {{ substr($deal->product->name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <strong>{{ $deal->product->name }}</strong>
                                <div class="text-muted small">SKU: {{ $deal->product->sku ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </td>

                    <td>{{ $deal->product->brand->name ?? '-' }}</td>

                    <td>
                        @if($deal->product->processor)
                            <span class="badge bg-info">{{ $deal->product->processor }}</span>
                            @if($deal->product->processor_generation)
                                <div class="text-muted small">{{ $deal->product->processor_generation }}</div>
                            @endif
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex flex-column">
                            @if($deal->deal_date)
                                <strong>{{ $deal->formatted_date }}</strong>
                                @php
                                    $today = now()->format('Y-m-d');
                                    $dealDate = $deal->deal_date->format('Y-m-d');

                                    if($dealDate === $today) {
                                        $badgeClass = 'bg-success';
                                        $badgeText = 'Today';
                                    } elseif($dealDate > $today) {
                                        $badgeClass = 'bg-warning';
                                        $badgeText = 'Upcoming';
                                    } else {
                                        $badgeClass = 'bg-secondary';
                                        $badgeText = 'Past';
                                    }
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                            @else
                                <span class="text-muted">No date set</span>
                            @endif
                        </div>
                    </td>

                    <td>
                        <div class="form-check form-switch">
                            <input class="form-check-input status-toggle"
                                   type="checkbox"
                                   data-id="{{ $deal->id }}"
                                   {{ $deal->is_active ? 'checked' : '' }}>
                        </div>
                        <span class="badge
                            @if($deal->status == 'Active Today') bg-success
                            @elseif($deal->status == 'Upcoming') bg-warning
                            @elseif($deal->status == 'Expired') bg-secondary
                            @elseif($deal->status == 'Inactive') bg-danger
                            @else bg-info
                            @endif">
                            {{ $deal->status }}
                        </span>
                    </td>

                    <td>{{ $deal->created_at->format('Y-m-d H:i') }}</td>

                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="icon-base bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('backend.deals_edit', $deal->id) }}">
                                    <i class="icon-base bx bx-edit-alt me-1"></i> Edit
                                </a>
                                <button type="button"
                                        class="dropdown-item delete-deal-btn"
                                        data-id="{{ $deal->id }}"
                                        data-name="{{ $deal->product->name }}">
                                    <i class="icon-base bx bx-trash me-1"></i> Delete
                                </button>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if($deals->isEmpty())
                <tr>
                    <td colspan="8" class="text-center py-4">
                        No deals found. <a href="{{ route('backend.show_add_deals') }}">Add your first deal</a>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="card-footer">
            {{ $deals->links() }}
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
                <p>Are you sure you want to delete this deal for product "<span id="productName"></span>"?</p>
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
    let dealIdToDelete = null;
    let productNameToDelete = null;

    // Status toggle
    $(document).on('change', '.status-toggle', function() {
        const dealId = $(this).data('id');
        const isActive = $(this).is(':checked');

        $.ajax({
            url: '/admin/deals/' + dealId + '/status',
            type: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                status: isActive ? 'active' : 'inactive'
            },
            success: function(response) {
                toastr.success('Deal status updated successfully');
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
    $(document).on('click', '.delete-deal-btn', function(e) {
        e.preventDefault();
        e.stopPropagation();

        dealIdToDelete = $(this).data('id');
        productNameToDelete = $(this).data('name');

        $('#productName').text(productNameToDelete);

        // Show Bootstrap modal
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    });

    // Confirm delete button click
    $('#confirmDeleteBtn').click(function() {
        if (!dealIdToDelete) {
            return;
        }

        // Disable button and show loading
        $(this).prop('disabled', true).text('Deleting...');

        // Send AJAX request
        $.ajax({
            url: '/admin/deals/' + dealIdToDelete,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                // Hide modal
                $('#deleteModal').modal('hide');

                // Remove row from table
                $('#deal-row-' + dealIdToDelete).remove();

                // Show success message
                toastr.success(response.message || 'Deal deleted successfully');
            },
            error: function(xhr, status, error) {
                console.error('Error deleting deal:', error);

                // Reset button
                $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

                // Show error in modal without closing it
                const modalBody = $('#deleteModal .modal-body');
                const originalContent = modalBody.html();

                modalBody.html(
                    '<div class="alert alert-danger">' +
                    '<i class="bx bx-error"></i> ' +
                    'Error deleting deal. Please try again.' +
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
        dealIdToDelete = null;
        productNameToDelete = null;

        // Reset button
        $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');

        // Clear any error messages
        $('#deleteModal .alert').remove();
    });
});
</script>

