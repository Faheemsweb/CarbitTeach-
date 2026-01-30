@extends('backend.layout.main')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Banner</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.banners_update', $banner->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="headline" class="form-label">Headline <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('headline') is-invalid @enderror"
                               id="headline"
                               name="headline"
                               value="{{ old('headline', $banner->headline) }}"
                               placeholder="Enter banner headline"
                               maxlength="200"
                               required>
                        @error('headline')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Max 200 characters</small>
                    </div>

                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Subtitle</label>
                        <input type="text"
                               class="form-control @error('subtitle') is-invalid @enderror"
                               id="subtitle"
                               name="subtitle"
                               value="{{ old('subtitle', $banner->subtitle) }}"
                               placeholder="Enter banner subtitle"
                               maxlength="120">
                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Max 120 characters</small>
                    </div>

                    <div class="mb-3">
                        <label for="banner_image" class="form-label">Banner Image</label>
                        <div class="mb-2">
                            @if($banner->banner_image)
                                <img src="{{ asset('storage/' . $banner->banner_image) }}"
                                     class="img-fluid rounded border"
                                     style="max-height: 150px;"
                                     alt="{{ $banner->headline }}">
                                <p class="mt-1 mb-0"><small>Current Image</small></p>
                            @else
                                <span class="text-muted">No image uploaded</span>
                            @endif
                        </div>
                        <input type="file"
                               class="form-control @error('banner_image') is-invalid @enderror"
                               id="banner_image"
                               name="banner_image"
                               accept="image/*">
                        @error('banner_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Leave empty to keep current image. Accepted formats: JPG, JPEG, PNG, GIF, WebP. Max size: 2MB</small>
                        <div id="imagePreview" class="mt-2"></div>
                    </div>

                    <div class="mb-3">
                        <label for="ends_at" class="form-label">End Date & Time</label>
                        <input type="datetime-local"
                               class="form-control @error('ends_at') is-invalid @enderror"
                               id="ends_at"
                               name="ends_at"
                               value="{{ old('ends_at', $banner->ends_at ? $banner->ends_at->format('Y-m-d\TH:i') : '') }}"
                               min="{{ date('Y-m-d\TH:i') }}">
                        @error('ends_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Optional. Select when this banner should expire.</small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description"
                                  name="description"
                                  rows="4"
                                  placeholder="Enter banner description">{{ old('description', $banner->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_active" id="active" value="1"
                                   {{ old('is_active', $banner->is_active) == 1 ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_active" id="inactive" value="0"
                                   {{ old('is_active', $banner->is_active) == 0 ? 'checked' : '' }}>
                            <label class="form-check-label" for="inactive">Inactive</label>
                        </div>
                        @error('is_active')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="icon-base bx bx-save me-2"></i>
                            Update Banner
                        </button>
                        <a href="{{ route('backend.show_banners') }}" class="btn btn-outline-secondary">
                            <i class="icon-base bx bx-arrow-back me-2"></i>
                            Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Image preview
    const imageInput = document.getElementById('banner_image');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();

            reader.addEventListener('load', function() {
                imagePreview.innerHTML = `
                    <div class="border rounded p-2">
                        <img src="${reader.result}" class="img-fluid" style="max-height: 150px;">
                        <p class="mt-2 mb-0"><small>New Image Preview</small></p>
                    </div>
                `;
            });

            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '';
        }
    });
});
</script>
@endsection
