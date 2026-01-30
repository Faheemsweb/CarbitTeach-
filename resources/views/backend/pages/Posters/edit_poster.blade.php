@extends('backend.layout.main')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Poster</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('backend.posters_update', $poster->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Current Image & Upload -->
                            <div class="col-md-6 mb-4">
                                <label for="image" class="form-label">Poster Image</label>

                                @if ($poster->image)
                                    <div class="mb-3">
                                        <label class="form-label">Current Image:</label>
                                        <img src="{{ asset('storage/' . $poster->image) }}"
                                            alt="{{ $poster->display_text }}" class="img-fluid rounded mb-2"
                                            style="max-height: 200px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remove_image"
                                                name="remove_image" value="1">
                                            <label class="form-check-label" for="remove_image">
                                                Remove current image
                                            </label>
                                        </div>
                                    </div>
                                @endif

                                <div class="mb-3">
                                    <label for="image" class="form-label">New Image</label>
                                    <input type="file" class="form-control @error('image') is-invalid @enderror"
                                        id="image" name="image" accept="image/*">
                                    @error('image')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Leave empty to keep current image</div>
                                </div>

                                <div class="mt-3">
                                    <div id="imagePreview" class="border rounded p-3 text-center" style="display: none;">
                                        <img id="previewImage" src="#" alt="Preview" class="img-fluid rounded"
                                            style="max-height: 200px;">
                                    </div>
                                </div>
                            </div>

                            <!-- Text Fields -->
                            <div class="col-md-6 mb-4">
                                <div class="mb-3">
                                    <label for="text" class="form-label">Main Text</label>
                                    <input type="text" class="form-control @error('text') is-invalid @enderror"
                                        id="text" name="text" value="{{ old('text', $poster->text) }}"
                                        placeholder="Enter main text">
                                    @error('text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="subtext" class="form-label">Subtext</label>
                                    <input type="text" class="form-control @error('subtext') is-invalid @enderror"
                                        id="subtext" name="subtext" value="{{ old('subtext', $poster->subtext) }}"
                                        placeholder="Enter subtext">
                                    @error('subtext')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="icon-base bx bx-save me-2"></i>
                                        Update Poster
                                    </button>
                                    <a href="{{ route('backend.show_posters') }}" class="btn btn-outline-secondary">
                                        <i class="icon-base bx bx-arrow-back me-2"></i>
                                        Back to Posters
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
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
                const previewImage = document.getElementById('previewImage');

                if (file) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        preview.style.display = 'block';
                    }

                    reader.readAsDataURL(file);
                } else {
                    preview.style.display = 'none';
                }
            });
        </script>
    @endpush
@endsection
