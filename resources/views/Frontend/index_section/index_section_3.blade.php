
            <!--====== Section 3 ======-->
            <div class="u-s-p-b-60">

                <!--====== Section Intro ======-->
                <div class="section__intro u-s-m-b-46">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section__text-wrap">
                                    <h1 class="section__heading u-c-secondary u-s-m-b-12">DEAL OF THE DAY</h1>

                                    <span class="section__span u-c-silver">BUY DEAL OF THE DAY, HURRY UP! THESE NEW PRODUCTS WILL EXPIRE SOON.</span>

                                    <span class="section__span u-c-silver">ADD THESE ON YOUR CART.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Intro ======-->


                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="container">
                        <div class="row">
                            @if($dealsOfTheDay)
                            @foreach ($dealsOfTheDay as $dealsOfThedays)


                            <div class="col-lg-6 col-md-6 u-s-m-b-30">
                                <div class="product-o product-o--radius product-o--hover-off u-h-100">
                                    <div class="product-o__wrap">
                                        <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ url('product-detail') }}">
                                            <!-- Front image -->
                                            <img class="front-image" src="{{ asset('storage/' . $dealsOfThedays->image) }}" alt="{{ $dealsOfThedays->model }}">

                                            <!-- Back image, only if exists -->
                                            @if($dealsOfThedays->back_image)
                                                <img class="back-image" src="{{ asset('storage/' . $dealsOfThedays->back_image) }}" alt="{{ $dealsOfThedays->model }}">
                                            @endif
                                        </a>
                                        <div class="product-o__special-count-wrap" style="position: relative; z-index: 9999;">
    <div id="countdown-timer" class="countdown countdown--style-special"
         data-countdown="2026/02/01"
         style="position: relative; z-index: 9999; font-size: 18px; color: #ff0000;">
    </div>
</div>
                                    </div>

                                        <span class="product-o__category">

                                        <a href=""{{ url('/shop-side-version-2') }}"">{{ $dealsOfThedays->product_type }}</a></span>

                                    <span class="product-o__name">

                                        <a href="{{ url('product-detail')}}">{{ $dealsOfThedays->brand }} {{ $dealsOfThedays->product_type }} {{ $dealsOfThedays->model }} {{ $dealsOfThedays->processor }}</a></span>
                                        <div class="product-o__rating gl-rating-style">
                                            @for($i=0; $i<5; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                            <span class="product-o__review">(23)</span>
                                        </div>

                                    <span class="product-o__price">${{ $dealsOfThedays->selling_price }}
                                        @if($dealsOfThedays->compare_price)
                                            <span class="product-o__discount">${{ $dealsOfThedays->compare_price }}</span>
                                        @endif
                                    </span>
                                    <button
    class="btn add-to-cart-btn u-d-block u-m-t-10"
    data-product-id="{{ $dealsOfThedays->id }}">
    Add To Cart
</button>
                                </div>
                            </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>
                <!--====== End - Section Content ======-->
            </div>
            <!--====== End - Section 3 ======-->
