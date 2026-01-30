


            <!--====== Section 5 ======-->
            @if($activeBanners)

            <div class="banner-bg"                  style="background-image: url('{{ asset('frontend/images/banner/'. $activeBanners[0]->banner_image)}}')">


                <!--====== Section Content ======-->
                <div class="section__content">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="banner-bg__countdown">
                                                           <div class="product-o__special-count-wrap" style="position: relative; z-index: 9999;">
    <div id="countdown-timer" class="countdown countdown--style-special"
         data-countdown="2026/02/01"
         style="position: relative; z-index: 9999; font-size: 18px; color: #ff0000;">
    </div>
</div>
                                </div>

                                <div class="banner-bg__wrap">
                                    <div class="banner-bg__text-1">

                                        <span class="u-c-white">{{ $activeBanners[0]->headline }}</span>



                                        <span class="u-c-secondary">{{ $activeBanners[0]->subtitle }}</span>



</div>

<span class="banner-bg__text-block banner-bg__text-3 u-c-secondary">{{ $activeBanners[0]->description }}</span>

                                    <a class="banner-bg__shop-now btn--e-secondary" href="{{ url('/shop-side-version-2') }}">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--====== End - Section Content ======-->
            </div>
            @endif
            <!--====== End - Section 5 ======-->

