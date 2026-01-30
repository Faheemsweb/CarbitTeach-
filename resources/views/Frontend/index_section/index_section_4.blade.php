

            <!--====== Section 4 ======-->
            <div class="u-s-p-b-60">

                <!--====== Section Intro ======-->
                <div class="section__intro u-s-m-b-46">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section__text-wrap">
                                    <h1 class="section__heading u-c-secondary u-s-m-b-12">NEW ARRIVALS</h1>

                                    <span class="section__span u-c-silver">GET UP FOR NEW ARRIVALS</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Intro ======-->


                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="container">
                        <div class="slider-fouc">
                            <div class="owl-carousel product-slider" data-item="4">
                                @if($newArrivals)
                                @foreach ($newArrivals as $newArrival)


                                <div class="u-s-m-b-30">
                                    <div class="product-o product-o--hover-on">
                                        <div class="product-o__wrap">
                                            <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ url('product-detail') }}">
                                                <!-- Front image -->
                                                <img class="front-image" src="{{ asset('frontend/products_image/' . $newArrival->image) }}" alt="{{ $newArrival->model }}">

                                                <!-- Back image, only if exists -->
                                                @if($newArrival->back_image)
                                                    <img class="back-image" src="{{ asset('frontend/products_image/' . $newArrival->back_image) }}" alt="{{ $newArrival->model }}">
                                                @endif
                                            </a>
                                        </div>

                                        <span class="product-o__category">

                                            <a href=""{{ url('/shop-side-version-2') }}"">{{ $newArrival->product_type }}</a></span>

                                        <span class="product-o__name">

                                            <a href="{{ url('product-detail')}}">{{ $newArrival->brand }} {{ $newArrival->product_type }} {{ $newArrival->model }} {{ $newArrival->processor }}</a></span>
                                            <div class="product-o__rating gl-rating-style">
                                                @for($i=0; $i<5; $i++)
                                                    <i class="fas fa-star"></i>
                                                @endfor
                                                <span class="product-o__review">(23)</span>
                                            </div>

                                        <span class="product-o__price">{{ $newArrival->selling_price }}
                                            @if($newArrival->compare_price)
                                            <span class="product-o__discount">${{ $newArrival->compare_price }}</span>
                                        @endif
                                        </span>
                                       <button
    class="btn add-to-cart-btn u-d-block u-m-t-10"
    data-product-id="{{ $newArrival->id }}">
    Add To Cart
</button>
                                    </div>
                                </div>
                                @endforeach
                                @endif

                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Content ======-->
            </div>
            <!--====== End - Section 4 ======-->

