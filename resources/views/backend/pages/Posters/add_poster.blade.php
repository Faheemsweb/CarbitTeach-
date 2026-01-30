@extends('backend.layout.main')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card mb-4">
                <h5 class="card-header">Add New Poster</h5>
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

                    <form action="{{ route('backend.store_posters') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Image Upload -->
                            <div class="col-md-6 mb-4">
                                <label for="image" class="form-label">Poster Image</label>
                                <input type="file"
                                       class="form-control @error('image') is-invalid @enderror"
                                       id="image"
                                       name="image"
                                       accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Recommended size: 1200x600px, Max size: 2MB</div>

                                <div class="mt-3">
                                    <div id="imagePreview" class="border rounded p-3 text-center" style="display: none;">
                                        <img id="previewImage" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                                    </div>
                                    <div id="noImagePreview" class="border rounded p-5 text-center">
                                        <i class="bx bx-image text-muted" style="font-size: 48px;"></i>
                                        <p class="mt-2 text-muted">No image selected</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Text Fields -->
                            <div class="col-md-6 mb-4">
                                <div class="mb-3">
                                    <label for="text" class="form-label">Main Text</label>
                                    <input type="text"
                                           class="form-control @error('text') is-invalid @enderror"
                                           id="text"
                                           name="text"
                                           value="{{ old('text') }}"
                                           placeholder="Enter main text (e.g., Summer Sale)">
                                    @error('text')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Main headline text for the poster</div>
                                </div>

                                <div class="mb-3">
                                    <label for="subtext" class="form-label">Subtext</label>
                                    <input type="text"
                                           class="form-control @error('subtext') is-invalid @enderror"
                                           id="subtext"
                                           name="subtext"
                                           value="{{ old('subtext') }}"
                                           placeholder="Enter subtext (e.g., Up to 50% off)">
                                    @error('subtext')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-text">Supporting text or tagline</div>
                                </div>

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="icon-base bx bx-save me-2"></i>
                                        Save Poster
                                    </button>
                                    <a href="{{ route('backend.show_posters') }}" class="btn btn-secondary">
                                        <i class="icon-base bx bx-arrow-back me-2"></i>
                                        View All Posters
                                    </a>
                                </div>
                            </div>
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
