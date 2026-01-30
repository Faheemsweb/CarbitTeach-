@extends('backend.layout.main')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Deal</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('backend.deals_update', $deal->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="product_id" class="form-label">Select Product <span class="text-danger">*</span></label>
                        <select class="form-select @error('product_id') is-invalid @enderror"
                                id="product_id"
                                name="product_id"
                                required>
                            <option value="">Choose a product...</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id', $deal->product_id) == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                    ({{ $product->brand->name ?? 'No Brand' }} |
                                    {{ $product->processor ?? 'N/A' }} |
                                    ₹{{ number_format($product->selling_price, 2) }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deal_date" class="form-label">Deal Date</label>
                        <input type="datetime-local"
                               class="form-control @error('deal_date') is-invalid @enderror"
                               id="deal_date"
                               name="deal_date"
                               value="{{ old('deal_date', $deal->deal_date ? $deal->deal_date->format('Y-m-d\TH:i') : '') }}">
                        @error('deal_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Leave empty for no specific date</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_active" id="active" value="1"
                                   {{ old('is_active', $deal->is_active) == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Active</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="is_active" id="inactive" value="0"
                                   {{ old('is_active', $deal->is_active) == '0' ? 'checked' : '' }}>
                            <label class="form-check-label" for="inactive">Inactive</label>
                        </div>
                        @error('is_active')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="icon-base bx bx-save me-2"></i>
                            Update Deal
                        </button>
                        <a href="{{ route('backend.show_deals') }}" class="btn btn-outline-secondary">
                            <i class="icon-base bx bx-arrow-back me-2"></i>
                            Back to Deals
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
