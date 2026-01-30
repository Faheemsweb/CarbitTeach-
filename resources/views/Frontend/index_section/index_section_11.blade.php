<!--====== Section 11 ======-->
<div class="u-s-p-b-90 u-s-m-b-30">

    <!--====== Section Intro ======-->
    <div class="section__intro u-s-m-b-46">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section__text-wrap">
                        <h1 class="section__heading u-c-secondary u-s-m-b-12">CLIENTS FEEDBACK</h1>

                        <span class="section__span u-c-silver">WHAT OUR CLIENTS SAY</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--====== End - Section Intro ======-->


    <!--====== Section Content ======-->
    <div class="section__content">
        <div class="container">

            <!--====== Testimonial Slider ======-->
            <div class="slider-fouc">
                <div class="owl-carousel" id="testimonial-slider">
                    {{-- @if ($client_says)
                        @foreach ($client_says as $client_says) --}}
                    <div class="testimonial">
                        <div class="testimonial__img-wrap">

                            {{-- <img class="testimonial__img"
                                        src="{{ asset('frontend/images/client_image/' . $client_says->image) }}"
                                        alt="{{ $client_says->company_name }}"> --}}
                        </div>
                        <div class="testimonial__content-wrap">

                            <span class="testimonial__double-quote"><i class="fas fa-quote-right"></i></span>
                            {{-- <blockquote class="testimonial__block-quote">
                                        <p>"{{ $client_says->feedback }}"</p>
                                    </blockquote>

                                    <span class="testimonial__author">{{ $client_says->client_full_name }} /
                                        {{ $client_says->company_name }}.</span> --}}
                        </div>
                    </div>
                    {{-- @endforeach
                    @endif --}}
                </div>
            </div>
            <!--====== End - Testimonial Slider ======-->
        </div>
    </div>
    <!--====== End - Section Content ======-->
</div>
<!--====== End - Section 11 ======-->
