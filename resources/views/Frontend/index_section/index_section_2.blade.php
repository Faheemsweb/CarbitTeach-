<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<div class="u-s-p-b-60">

    <!-- SECTION INTRO -->
    <div class="section__intro u-s-m-b-16">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="section__heading u-c-secondary u-s-m-b-12">TOP TRENDING</h1>
                    <span class="section__span u-c-silver">CHOOSE CATEGORY</span>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION CONTENT -->
    <div class="section__content">
        <div class="container">

            <!-- 🔹 CATEGORY SLIDER (DYNAMIC) -->
            <div class="filter-category-container">
                <div class="swiper filterSwiper">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <button class="btn filter__btn filter__btn--style-1 js-checked" data-filter="*">
                                ALL
                            </button>
                        </div>

                        @foreach ($categories as $category)
                            <div class="swiper-slide">
                                <button class="btn filter__btn filter__btn--style-1"
                                    data-filter=".cat-{{ $category->id }}">
                                    {{ $category->name }}
                                </button>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- 🔥 PRODUCT ROW 1 -->
            <div class="swiper productSwiperTop">
                <div class="swiper-wrapper">
                    @foreach ($products as $index => $product)
                        @if ($index % 2 == 0)
                            <div class="swiper-slide">
                                @include('Frontend.index_section.product-card', ['product' => $product])
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- 🔥 PRODUCT ROW 2 -->
            <div class="swiper productSwiperBottom">
                <div class="swiper-wrapper">
                    @foreach ($products as $index => $product)
                        @if ($index % 2 != 0)
                            <div class="swiper-slide">
                                @include('Frontend.index_section.product-card', ['product' => $product])
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        /* CATEGORY AUTO SCROLL */
        new Swiper(".filterSwiper", {
            slidesPerView: "auto",
            spaceBetween: 12,
            loop: true,
            freeMode: true,
            speed: 6000,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
            }
        });

        /* PRODUCT ROW 1 */
        new Swiper(".productSwiperTop", {
            slidesPerView: 4,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            breakpoints: {
                320: {
                    slidesPerView: 1
                },
                576: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                },
                1200: {
                    slidesPerView: 4
                },
            }
        });

        /* PRODUCT ROW 2 */
        new Swiper(".productSwiperBottom", {
            slidesPerView: 4,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 3000,
                reverseDirection: true,
                disableOnInteraction: false,
            },
            breakpoints: {
                320: {
                    slidesPerView: 1
                },
                576: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                },
                1200: {
                    slidesPerView: 4
                },
            }
        });

        /* 🔥 CATEGORY FILTER LOGIC */
        const filterButtons = document.querySelectorAll('.filter__btn');
        const slides = document.querySelectorAll(
            '.productSwiperTop .swiper-slide, .productSwiperBottom .swiper-slide'
        );

        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {

                filterButtons.forEach(b => b.classList.remove('js-checked'));
                this.classList.add('js-checked');

                const filter = this.getAttribute('data-filter');

                slides.forEach(slide => {
                    const product = slide.querySelector('.product-o');

                    if (filter === '*' || product.classList.contains(filter.substring(
                            1))) {
                        slide.style.display = '';
                    } else {
                        slide.style.display = 'none';
                    }
                });
            });
        });

    });
</script>
