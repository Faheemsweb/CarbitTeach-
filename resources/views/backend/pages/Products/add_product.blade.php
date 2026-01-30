@extends('backend.layout.main')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <h5 class="card-header">Add Product</h5>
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

                    <form action="{{ route('backend.store_products') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>Basic Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="name" class="form-label">Product Name <span class="text-danger">*</span></label>
                                                <input type="text"
                                                       class="form-control @error('name') is-invalid @enderror"
                                                       id="name"
                                                       name="name"
                                                       value="{{ old('name') }}"
                                                       placeholder="Enter product name"
                                                       required>
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="slug" class="form-label">Slug</label>
                                                <input type="text"
                                                       class="form-control @error('slug') is-invalid @enderror"
                                                       id="slug"
                                                       name="slug"
                                                       value="{{ old('slug') }}"
                                                       placeholder="auto-generated">
                                                @error('slug')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="sku" class="form-label">SKU</label>
                                                <input type="text"
                                                       class="form-control @error('sku') is-invalid @enderror"
                                                       id="sku"
                                                       name="sku"
                                                       value="{{ old('sku') }}"
                                                       placeholder="Enter SKU">
                                                @error('sku')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="brand_id" class="form-label">Brand <span class="text-danger">*</span></label>
                                                <select class="form-select @error('brand_id') is-invalid @enderror"
                                                        id="brand_id"
                                                        name="brand_id"
                                                        required>
                                                    <option value="">Select Brand</option>
                                                    @foreach($brands as $brand)
                                                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                            {{ $brand->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('brand_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="category_id" class="form-label">Category <span class="text-danger">*</span></label>
                                                <select class="form-select @error('category_id') is-invalid @enderror"
                                                        id="category_id"
                                                        name="category_id"
                                                        required>
                                                    <option value="">Select Category</option>
                                                    @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                            {{ $category->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('category_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="color" class="form-label">Color</label>
                                                <input type="text"
                                                       class="form-control @error('color') is-invalid @enderror"
                                                       id="color"
                                                       name="color"
                                                       value="{{ old('color') }}"
                                                       placeholder="Enter color">
                                                @error('color')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-12 mb-3">
                                                <label for="short_description" class="form-label">Short Description</label>
                                                <textarea class="form-control @error('short_description') is-invalid @enderror"
                                                          id="short_description"
                                                          name="short_description"
                                                          rows="3"
                                                          placeholder="Enter short description">{{ old('short_description') }}</textarea>
                                                @error('short_description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-12 mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror"
                                                          id="description"
                                                          name="description"
                                                          rows="5"
                                                          placeholder="Enter detailed description">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Specifications -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>Specifications</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="processor" class="form-label">Processor</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="processor"
                                                       name="processor"
                                                       value="{{ old('processor') }}"
                                                       placeholder="e.g., Intel Core i7">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="processor_generation" class="form-label">Processor Generation</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="processor_generation"
                                                       name="processor_generation"
                                                       value="{{ old('processor_generation') }}"
                                                       placeholder="e.g., 11th Gen">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="ram_size" class="form-label">RAM Size</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="ram_size"
                                                       name="ram_size"
                                                       value="{{ old('ram_size') }}"
                                                       placeholder="e.g., 16GB">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="ram_type" class="form-label">RAM Type</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="ram_type"
                                                       name="ram_type"
                                                       value="{{ old('ram_type') }}"
                                                       placeholder="e.g., DDR4">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="storage_type" class="form-label">Storage Type</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="storage_type"
                                                       name="storage_type"
                                                       value="{{ old('storage_type') }}"
                                                       placeholder="e.g., SSD">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="storage_capacity" class="form-label">Storage Capacity</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="storage_capacity"
                                                       name="storage_capacity"
                                                       value="{{ old('storage_capacity') }}"
                                                       placeholder="e.g., 512GB">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="graphics_card" class="form-label">Graphics Card</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="graphics_card"
                                                       name="graphics_card"
                                                       value="{{ old('graphics_card') }}"
                                                       placeholder="e.g., NVIDIA RTX 3060">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="screen_size" class="form-label">Screen Size</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="screen_size"
                                                       name="screen_size"
                                                       value="{{ old('screen_size') }}"
                                                       placeholder="e.g., 15.6 inch">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="screen_resolution" class="form-label">Screen Resolution</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="screen_resolution"
                                                       name="screen_resolution"
                                                       value="{{ old('screen_resolution') }}"
                                                       placeholder="e.g., 1920x1080">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="operating_system" class="form-label">Operating System</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="operating_system"
                                                       name="operating_system"
                                                       value="{{ old('operating_system') }}"
                                                       placeholder="e.g., Windows 11">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="battery_life" class="form-label">Battery Life</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="battery_life"
                                                       name="battery_life"
                                                       value="{{ old('battery_life') }}"
                                                       placeholder="e.g., 8 hours">
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="weight" class="form-label">Weight</label>
                                                <input type="text"
                                                       class="form-control"
                                                       id="weight"
                                                       name="weight"
                                                       value="{{ old('weight') }}"
                                                       placeholder="e.g., 2.5 kg">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-4">
                                <!-- Pricing -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>Pricing</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="base_price" class="form-label">Base Price <span class="text-danger">*</span></label>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   class="form-control @error('base_price') is-invalid @enderror"
                                                   id="base_price"
                                                   name="base_price"
                                                   value="{{ old('base_price') }}"
                                                   placeholder="0.00"
                                                   required>
                                            @error('base_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="selling_price" class="form-label">Selling Price <span class="text-danger">*</span></label>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   class="form-control @error('selling_price') is-invalid @enderror"
                                                   id="selling_price"
                                                   name="selling_price"
                                                   value="{{ old('selling_price') }}"
                                                   placeholder="0.00"
                                                   required>
                                            @error('selling_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="compare_price" class="form-label">Compare Price</label>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0"
                                                   class="form-control @error('compare_price') is-invalid @enderror"
                                                   id="compare_price"
                                                   name="compare_price"
                                                   value="{{ old('compare_price') }}"
                                                   placeholder="0.00">
                                            @error('compare_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Inventory -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>Inventory</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="stock_quantity" class="form-label">Stock Quantity</label>
                                            <input type="number"
                                                   min="0"
                                                   class="form-control @error('stock_quantity') is-invalid @enderror"
                                                   id="stock_quantity"
                                                   name="stock_quantity"
                                                   value="{{ old('stock_quantity', 0) }}">
                                            @error('stock_quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="low_stock_threshold" class="form-label">Low Stock Threshold</label>
                                            <input type="number"
                                                   min="0"
                                                   class="form-control @error('low_stock_threshold') is-invalid @enderror"
                                                   id="low_stock_threshold"
                                                   name="low_stock_threshold"
                                                   value="{{ old('low_stock_threshold', 5) }}">
                                            @error('low_stock_threshold')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Status & Flags -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>Status & Flags</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       id="is_active"
                                                       name="is_active"
                                                       value="1"
                                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_active">Active</label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       id="is_featured"
                                                       name="is_featured"
                                                       value="1"
                                                       {{ old('is_featured') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_featured">Featured</label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       id="is_special"
                                                       name="is_special"
                                                       value="1"
                                                       {{ old('is_special') ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_special">Special Offer</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Images -->
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <h5>Images</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="front_image" class="form-label">Front Image</label>
                                            <input type="file"
                                                   class="form-control @error('front_image') is-invalid @enderror"
                                                   id="front_image"
                                                   name="front_image"
                                                   accept="image/*">
                                            @error('front_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="back_image" class="form-label">Back Image</label>
                                            <input type="file"
                                                   class="form-control @error('back_image') is-invalid @enderror"
                                                   id="back_image"
                                                   name="back_image"
                                                   accept="image/*">
                                            @error('back_image')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="gallery_images" class="form-label">Gallery Images</label>
                                            <input type="file"
                                                   class="form-control @error('gallery_images.*') is-invalid @enderror"
                                                   id="gallery_images"
                                                   name="gallery_images[]"
                                                   multiple
                                                   accept="image/*">
                                            @error('gallery_images.*')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- JSON Configuration Fields -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Advanced Configuration</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="storage_upgrade_options" class="form-label">Storage Upgrade Options (JSON)</label>
                                        <textarea class="form-control"
                                                  id="storage_upgrade_options"
                                                  name="storage_upgrade_options"
                                                  rows="3"
                                                  placeholder='[{"size": "256GB", "price": 50}, {"size": "1TB", "price": 150}]'>{{ old('storage_upgrade_options') }}</textarea>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="ram_upgrade_options" class="form-label">RAM Upgrade Options (JSON)</label>
                                        <textarea class="form-control"
                                                  id="ram_upgrade_options"
                                                  name="ram_upgrade_options"
                                                  rows="3"
                                                  placeholder='[{"size": "32GB", "price": 100}, {"size": "64GB", "price": 250}]'>{{ old('ram_upgrade_options') }}</textarea>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="configurable_attributes" class="form-label">Configurable Attributes (JSON)</label>
                                        <textarea class="form-control"
                                                  id="configurable_attributes"
                                                  name="configurable_attributes"
                                                  rows="3"
                                                  placeholder='{"color": ["Red", "Blue", "Black"], "processor": ["i5", "i7"]}'>{{ old('configurable_attributes') }}</textarea>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="base_configuration" class="form-label">Base Configuration (JSON)</label>
                                        <textarea class="form-control"
                                                  id="base_configuration"
                                                  name="base_configuration"
                                                  rows="3"
                                                  placeholder='{"ram": "16GB", "storage": "512GB", "graphics": "Integrated"}'>{{ old('base_configuration') }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="icon-base bx bx-save me-2"></i>
                                    Save Product
                                </button>
                                <a href="{{ route('backend.show_products') }}" class="btn btn-secondary">
                                    <i class="icon-base bx bx-arrow-back me-2"></i>
                                    View All Products
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        if (nameInput && slugInput) {
            console.log('Name and slug inputs found');

            // Auto-generate slug from product name when name field loses focus
            nameInput.addEventListener('blur', function() {
                console.log('Name field blur event triggered');
                generateSlug();
            });

            // Also generate slug when slug field is focused and empty
            slugInput.addEventListener('focus', function() {
                console.log('Slug field focus event triggered');
                console.log('Slug current value:', slugInput.value);
                console.log('Name value:', nameInput.value);

                // Only generate if slug is empty and name has value
                if (!slugInput.value.trim() && nameInput.value.trim()) {
                    console.log('Generating slug from name...');
                    generateSlug();
                } else {
                    console.log('Not generating slug. Reasons:');
                    if (slugInput.value.trim()) console.log('- Slug already has value');
                    if (!nameInput.value.trim()) console.log('- Name is empty');
                }
            });

            // Add change event for manual slug editing
            slugInput.addEventListener('change', function() {
                console.log('Slug manually changed to:', slugInput.value);
            });
        } else {
            console.error('Name or slug input not found!');
        }

        function generateSlug() {
            const name = nameInput.value.trim();
            const currentSlug = slugInput.value.trim();

            console.log('generateSlug called');
            console.log('Name:', name);
            console.log('Current slug:', currentSlug);

            // Only generate slug if name exists and slug is empty
            if (name && !currentSlug) {
                console.log('Conditions met, calling API...');

                fetch('/admin/generate-slug?text=' + encodeURIComponent(name))
                    .then(response => {
                        console.log('API response status:', response.status);
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('API response data:', data);
                        if (data.slug) {
                            console.log('Setting slug to:', data.slug);
                            slugInput.value = data.slug;
                        } else {
                            console.log('No slug in response');
                            generateFallbackSlug(name);
                        }
                    })
                    .catch(error => {
                        console.error('Error generating slug:', error);
                        generateFallbackSlug(name);
                    });
            } else {
                console.log('Not generating slug. Conditions:');
                if (!name) console.log('- Name is empty');
                if (currentSlug) console.log('- Slug already exists');
            }
        }

        function generateFallbackSlug(name) {
            console.log('Using fallback slug generation');
            const fallbackSlug = name.toLowerCase()
                .replace(/[^\w\s-]/g, '') // Remove special characters except hyphens
                .replace(/\s+/g, '-')     // Replace spaces with hyphens
                .replace(/-+/g, '-')      // Replace multiple hyphens with single hyphen
                .trim();

            console.log('Fallback slug:', fallbackSlug);
            slugInput.value = fallbackSlug;
        }
    });
</script>
