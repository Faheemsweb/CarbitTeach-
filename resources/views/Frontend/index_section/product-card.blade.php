<div class="product-o product-o--hover-on product-o--radius cat-{{ $product->category_id ?? 'none' }}">

    <div class="product-o__wrap">
        <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ url('product-detail/' . $product->id) }}">

            <img class="front-image" src="{{ asset('storage/' . $product->front_image) }}">

            @if ($product->back_image)
                <img class="back-image" src="{{ asset('storage/' . $product->back_image) }}">
            @endif
        </a>
    </div>

    <!-- CATEGORY (SAFE) -->
    <span class="product-o__category" style="color:white;">
        {{ optional($product->category)->name ?? 'Uncategorized' }}
    </span>

    <!-- PRODUCT NAME (SAFE) -->
    <span class="product-o__name" style="color:white;">
        {{ optional($product->brand)->name ?? '' }}
        {{ $product->name }}
        {{ $product->processor }}
    </span>

    <span class="product-o__price">
        ${{ $product->selling_price }}

        @if ($product->compare_price)
            <span class="product-o__discount" style="color:white;">
                ${{ $product->compare_price }}
            </span>
        @endif
    </span>

    <button class="btn add-to-cart-btn u-m-t-10">Add To Cart</button>
</div>
