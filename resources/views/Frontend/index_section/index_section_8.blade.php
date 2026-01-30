
            <!--====== Section 8 ======-->
            <div class="u-s-p-b-60">

                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-6 u-s-m-b-30">
                                <div class="column-product">

                                    <span class="column-product__title u-c-secondary u-s-m-b-25">SPECIAL PRODUCTS</span>
                                    <ul class="column-product__list">
                                        @if($is_special)
                                        @foreach ($is_special as $specials)


                                        <li class="column-product__item">
                                            <div class="product-l">
                                                <div class="product-l__img-wrap">

                                                    <a class="aspect aspect--bg-grey aspect--square u-d-block product-l__link" href="{{ url('product-detail')}}">

                                                        <img class="aspect__img" src="{{ asset('frontend/products_image/' . $specials->image) }}"
                                                        alt="{{ $specials->model }}"></a></div>
                                                <div class="product-l__info-wrap">

                                                    <span class="product-l__category">

                                                        <a href="{{ url('/shop-side-version-2') }}">{{ $specials->product_type }}</a></span>

                                                    <span class="product-l__name">

                                                        <a href="{{ url('product-detail')}}">{{ $specials->brand }} {{ $specials->product_type }} {{ $specials->model }} {{ $specials->processor }}</a></span>

                                                    <span class="product-l__price">{{$specials->selling_price}}</span></div>
                                            </div>
                                        </li>
                                        @endforeach
                                        @endif
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 u-s-m-b-30">
                                <div class="column-product">

                                    <span class="column-product__title u-c-secondary u-s-m-b-25">WEEKLY PRODUCTS</span>
                                    <ul class="column-product__list">
                                       @if($weekly && count($weekly) > 0)
                                        @foreach ($weekly as $weeklys)
                                        <li class="column-product__item">
                                            <div class="product-l">
                                                <div class="product-l__img-wrap">

                                                    <a class="aspect aspect--bg-grey aspect--square u-d-block product-l__link" href="{{ url('product-detail')}}">

                                                        <img class="aspect__img" src="{{ asset('frontend/products_image/' . $weeklys->image) }}"
                                                        alt="{{ $weeklys->model }}"></a></div>
                                                <div class="product-l__info-wrap">

                                                    <span class="product-l__category">

                                                        <a href="{{ url('/shop-side-version-2') }}">{{ $weeklys->product_type }}</a></span>

                                                    <span class="product-l__name">

                                                        <a href="{{ url('product-detail')}}">{{ $weeklys->brand }} {{ $weeklys->product_type }} {{ $weeklys->model }} {{ $weeklys->processor }}</a></span>

                                                    <span class="product-l__price">{{$weeklys->selling_price}}

                                                        @if($weeklys->compare_price)
                                                        <span class="product-o__discount">${{ $weeklys->compare_price }}</span>
                                                    @endif
                                            </div>
                                        </li>
                                        @endforeach
                                      @else
    <li class="column-product__item empty-state">
        <div class="product-l">
            <div class="product-l__info-wrap text-center">
                <span style="color: #ff4500;" class="product-l__category">Weekly Picks</span>
                <span class="product-l__name">
                    <i class="fas fa-box-open" style="font-size: 48px; color: #ccc; margin-bottom: 15px;"></i><br>
                    <strong>No Featured Products This Week</strong>
                </span>
                <p class="product-l__description" style="color: #666; margin-top: 10px;">
                    Our weekly spotlight is currently being refreshed with new amazing deals!<br>
                    Check back soon for our handpicked selections, or<br>
                     <a style="background-color: #ff4500;" class="banner-bg__shop-now btn--e-secondary" href="{{ url('/shop-side-version-2') }}">Shop Now</a>
                </p>
            </div>
        </div>
    </li>
@endif

                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 u-s-m-b-30">
                                <div class="column-product">

                                    <span class="column-product__title u-c-secondary u-s-m-b-25">FLASH PRODUCTS</span>
                                    <ul class="column-product__list">
                                        {{-- @if($flash)
                                        @foreach ($flash as $flashs)
                                        <li class="column-product__item">
                                            <div class="product-l">
                                                <div class="product-l__img-wrap">

                                                    <a class="aspect aspect--bg-grey aspect--square u-d-block product-l__link" href="{{ url('product-detail')}}">

                                                        <img class="aspect__img" src="{{ asset('frontend/products_image/' . $flashs->image) }}"
                                                        alt="{{ $flashs->model }}"></a></div>
                                                        <div class="product-o__rating gl-rating-style">
                                                            @for($i=0; $i<; $i++)
                                                                <i class="fas fa-star"></i>
                                                            @endfor

                                                        </div>

                                                    <span class="product-l__category">

                                                        {{-- <a href="{{ url('/shop-side-version-2') }}">{{ $flashs->product_type }}</a></span> --}}

                                                    {{-- <span class="product-l__name">

                                                        <a href="{{ url('product-detail')}}">{{ $flashs->brand }}  {{ $flashs->model }} </a></span>

                                                    <span class="product-l__price">{{$flashs->selling_price}}</span>
                                                </div>
                                            </div>
                                        </li>
                                      //  @endforeach
                                        @endif --}}
                                          @if($flash)
                                        @foreach ($flash as $flashs)
                                        <li class="column-product__item">
                                            <div class="product-l">
                                                <div class="product-l__img-wrap">

                                                    <a class="aspect aspect--bg-grey aspect--square u-d-block product-l__link" href="product-detail.html">

                                                        <img class="aspect__img" src="{{ asset('frontend/products_image/' . $flashs->image) }}"
                                                        alt="{{ $flashs->model }}" ></a></div>
                                                <div class="product-l__info-wrap">
                                                    <div class="product-l__rating gl-rating-style"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i></div>

                                                    <span class="product-l__category">

                                                        <a href="shop-side-version-2.html">{{ $flashs->product_type }}</a></span>

                                                    <span class="product-l__name">

                                                        <a href="product-detail.html">{{ $flashs->brand }} {{ $flashs->product_type }} {{ $flashs->model }} {{ $flashs->processor }}</a></span>

                                                    <span class="product-l__price">{{$flashs->selling_price}}</span>
                                                </div>
                                            </div>
                                        </li>
                                        @endforeach
                                        @endif

                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Content ======-->
            </div>
            <!--====== End - Section 8 ======-->
