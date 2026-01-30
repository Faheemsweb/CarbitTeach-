
            <!--====== Section 6 ======-->
            <div class="u-s-p-y-60">

                <!--====== Section Intro ======-->
                <div class="section__intro u-s-m-b-46">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="section__text-wrap">
                                    <h1 class="section__heading u-c-secondary u-s-m-b-12">FEATURED PRODUCTS</h1>

                                    <span class="section__span u-c-silver">FIND NEW FEATURED PRODUCTS</span>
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
                            @if($featured)
                            @foreach ($featured as $featureds)

                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 u-s-m-b-30">
                                <div class="product-o product-o--hover-on u-h-100">
                                    <div class="product-o__wrap">
                                        <a class="aspect aspect--bg-grey aspect--square u-d-block" href="{{ url('product-detail') }}">
                                            <!-- Front image -->
                                            <img class="front-image" src="{{ asset('frontend/products_image/' . $featureds->image) }}" alt="{{ $featureds->model }}">

                                            <!-- Back image, only if exists -->
                                            @if($featureds->back_image)
                                                <img class="back-image" src="{{ asset('frontend/products_image/' . $featureds->back_image) }}" alt="{{ $featureds->model }}">
                                            @endif
                                        </a>
                                    </div>

                                    <span class="product-o__category">

                                        <a href=""{{ url('/shop-side-version-2') }}"">{{ $featureds->product_type }}</a></span>

                                    <span class="product-o__name">

                                        <a href="{{ url('product-detail')}}">{{ $featureds->brand }} {{ $featureds->product_type }} {{ $featureds->model }} {{ $featureds->processor }}</a></span>
                                        <div class="product-o__rating gl-rating-style">
                                            @for($i=0; $i<5; $i++)
                                                <i class="fas fa-star"></i>
                                            @endfor
                                            <span class="product-o__review">(23)</span>
                                        </div>

                                        <span class="product-o__price">{{ $featureds->selling_price }}
                                            @if($featureds->compare_price)
                                            <span class="product-o__discount">${{ $featureds->compare_price }}</span>
                                        @endif
                                        </span>
                                      <button
    class="btn add-to-cart-btn u-d-block u-m-t-10"
    data-product-id="{{ $featureds->id }}">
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
            <!--====== End - Section 6 ======-->

