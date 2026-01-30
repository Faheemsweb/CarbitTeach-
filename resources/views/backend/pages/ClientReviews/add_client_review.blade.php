@extends('backend.layout.main')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card mb-4">
                <h5 class="card-header">Add New Client Review</h5>
                <div class="card-body">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('backend.store_client_reviews') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Image Upload -->
                            <div class="col-md-4 mb-4">
                                <label for="image" class="form-label">Client Photo</label>
                                <input type="file"
                                       class="form-control @error('image') is-invalid @enderror"
                                       id="image"
                                       name="image"
                                       accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Recommended: 200x200px, Max size: 2MB</div>

                                <div class="mt-3">
                                    <div id="imagePreview" class="border rounded p-3 text-center" style="display: none;">
                                        <img id="previewImage" src="#" alt="Preview" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                    </div>
                                    <div id="noImagePreview" class="border rounded p-5 text-center">
                                        <i class="bx bx-user text-muted" style="font-size: 48px;"></i>
                                        <p class="mt-2 text-muted">No photo selected</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Client Details -->
                            <div class="col-md-8 mb-4">
                                <div class="mb-3">
                                    <label for="client_name" class="form-label">Client Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control @error('client_name') is-invalid @enderror"
                                           id="client_name"
                                           name="client_name"
                                           value="{{ old('client_name') }}"
                                           placeholder="Enter client name"
                                           required>
                                    @error('client_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="client_position" class="form-label">Client Position/Role</label>
                                    <input type="text"
                                           class="form-control @error('client_position') is-invalid @enderror"
                                           id="client_position"
                                           name="client_position"
                                           value="{{ old('client_position') }}"
                                           placeholder="e.g., CEO, Manager, Director">
                                    @error('client_position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="company" class="form-label">Company</label>
                                    <input type="text"
                                           class="form-control @error('company') is-invalid @enderror"
                                           id="company"
                                           name="company"
                                           value="{{ old('company') }}"
                                           placeholder="e.g., ABC Corporation">
                                    @error('company')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Review Text -->
                        <div class="mb-4">
                            <label for="review" class="form-label">Review <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('review') is-invalid @enderror"
                                      id="review"
                                      name="review"
                                      rows="5"
                                      placeholder="Enter the client's review..."
                                      required>{{ old('review') }}</textarea>
                            @error('review')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Write what the client said about your service/product (10-1000 characters)</div>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label class="form-label">Status</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="active" value="1" checked>
                                <label class="form-check-label" for="active">Active</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="is_active" id="inactive" value="0" {{ old('is_active') == '0' ? 'checked' : '' }}>
                                <label class="form-check-label" for="inactive">Inactive</label>
                            </div>
                            @error('is_active')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="icon-base bx bx-save me-2"></i>
                                Save Review
                            </button>
                            <a href="{{ route('backend.show_client_reviews') }}" class="btn btn-secondary">
                                <i class="icon-base bx bx-arrow-back me-2"></i>
                                View All Reviews
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Image preview functionality
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');
        const noPreview = document.getElementById('noImagePreview');
        const previewImage = document.getElementById('previewImage');

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImage.src = e.target.result;
                preview.style.display = 'block';
                noPreview.style.display = 'none';
            }

            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
            noPreview.style.display = 'block';
        }
    });
</script>
@endpush
@endsection
