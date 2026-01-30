<!--====== Main Footer ======-->
<footer>
    <div class="outer-footer">
        <div class="container">

            <div class="row">
                 <a class="main-logo" style="display: block; margin-bottom: 30px; margin-right: 122px;" href="{{ route('frontend.home') }}">
                <img src="{{ asset('frontend/images/logo/logo.png') }}" alt="logo">
            </a>

                <div class="col-lg-4 col-md-6">

                    <div class="outer-footer__content u-s-m-b-40">

                        <span class="outer-footer__content-title">Contact Us</span>
                        <div class="outer-footer__text-wrap"><i class="fas fa-home"></i>
                            <span>905 , 9th floor United Centre Saddar KArachi</span></div>
                        <div class="outer-footer__text-wrap"><i class="fas fa-phone-volume"></i>
                            <span>021-32250023</span></div>
                        <div class="outer-footer__text-wrap"><i class="far fa-envelope"></i>
                            <span>info@corbittech.com</span></div>
                        <div class="outer-footer__social">
                            <ul>
                                <li><a class="s-fb--color-hover" target="_blank" href="https://www.facebook.com/profile.php?id=61583144744912"><i class="fab fa-facebook-f"></i></a></li>
                                <li><a class="s-insta--color-hover"  target="_blank" href="https://www.instagram.com/corbit_tech/"><i class="fab fa-instagram"></i></a></li>
                               <li>
  <a class="s-gplus--color-hover" target="_blank" href="mailto:corbitssolutions@gmail.com">
    <i class="fab fa-google-plus-g"></i>
  </a>
</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="outer-footer__content u-s-m-b-40">

                                <span class="outer-footer__content-title">Information</span>
                                <div class="outer-footer__list-wrap">
                                    <ul>
                                        <li><a href="{{ route('frontend.cart') }}">Cart</a></li>
                                        <li><a href="{{ route('frontend.dashboard') }}">Account</a></li>
                                        <li><a href="{{ url('/shop-side-version-2') }}">Manufacturer</a></li>
                                        <li><a href="{{ route('frontend.dash-payment-option') }}">Finance</a></li>
                                        <li><a href="{{ url('/shop-side-version-2') }}">Shop</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="outer-footer__content u-s-m-b-40">
                                <div class="outer-footer__list-wrap">

                                    <span class="outer-footer__content-title">Our Company</span>
                                    <ul>
                                        <li><a href="{{ route('frontend.about') }}">About us</a></li>
                                        <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                                        <li><a href="{{ route('frontend.home') }}">Sitemap</a></li>
                                        <li><a href="{{ route('frontend.dash-my-order') }}">Delivery</a></li>
                                        <li><a href="{{ url('/shop-side-version-2') }}">Store</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                     <!-- <div class="outer-footer__content">

                        <span class="outer-footer__content-title">Join our Newsletter</span>
                        <form class="newsletter">
                            <div class="u-s-m-b-15">
                                <div class="radio-box newsletter__radio">
                                    <input type="radio" id="male" name="gender">
                                    <div class="radio-box__state radio-box__state--primary">
                                        <label class="radio-box__label" for="male">Male</label>
                                    </div>
                                </div>
                                <div class="radio-box newsletter__radio">
                                    <input type="radio" id="female" name="gender">
                                    <div class="radio-box__state radio-box__state--primary">
                                        <label class="radio-box__label" for="female">Female</label>
                                    </div>
                                </div>
                            </div>
                            <div class="newsletter__group">
                                <label for="newsletter"></label>
                                <input class="input-text input-text--only-white" type="text" id="newsletter" placeholder="Enter your Email">
                                <button class="btn btn--e-brand newsletter__btn" type="submit">SUBSCRIBE</button>
                            </div>

                            <span class="newsletter__text">Subscribe to the mailing list to receive updates on promotions, new arrivals, discount and coupons.</span>
                        </form>
                    </div>  -->
                </div>
            </div>
        </div>
    </div>
    <div class="lower-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="lower-footer__content">
                        <div class="lower-footer__copyright">
                            <span>Copyright © {{ date('Y') }}</span>
                        <a href="{{ route('frontend.home') }}">Corbits Tech</a>
                            <span>All Right Reserved</span>
                        </div>
                        <div class="lower-footer__payment">
                            <ul>
                                
                                <li><i class="fab fa-cc-mastercard"></i></li>
                                <li><i class="fab fa-cc-visa"></i></li>
                            
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!--====== Modal Section ======-->

<!--====== Quick Look Modal ======-->
<div class="modal fade" id="quick-look">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal--shadow">

            <button class="btn dismiss-button fas fa-times" type="button" data-dismiss="modal"></button>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-5">

                        <!--====== Product Breadcrumb ======-->
                        <div class="pd-breadcrumb u-s-m-b-30">
                            <ul class="pd-breadcrumb__list">
                                <li class="has-separator">
                                    <a href="{{ route('frontend.home') }}">Home</a></li>
                                <li class="has-separator">
                                    <a href="{{ url('/shop-side-version-2') }}">Electronics</a></li>
                                <li class="has-separator">
                                    <a href="{{ url('/shop-side-version-2') }}">DSLR Cameras</a></li>
                                <li class="is-marked">
                                    <a href="{{ url('/shop-side-version-2') }}">Nikon Cameras</a></li>
                            </ul>
                        </div>
                        <!--====== End - Product Breadcrumb ======-->

                        <!--====== Product Detail ======-->
                        <div class="pd u-s-m-b-30">
                            <div class="pd-wrap">
                                <div id="js-product-detail-modal">
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-1.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-2.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-3.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-4.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-5.jpg') }}" alt=""></div>
                                </div>
                            </div>
                            <div class="u-s-m-t-15">
                                <div id="js-product-detail-modal-thumbnail">
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-1.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-2.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-3.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-4.jpg') }}" alt=""></div>
                                    <div><img class="u-img-fluid" src="{{ asset('frontend/images/product/product-d-5.jpg') }}" alt=""></div>
                                </div>
                            </div>
                        </div>
                        <!--====== End - Product Detail ======-->
                    </div>

                    <div class="col-lg-7">
                        <!--====== Product Right Side Details ======-->
                        <div class="pd-detail">
                            <!-- ... rest of product details remain the same ... -->
                            <div class="u-s-m-b-15">
                                <div class="pd-detail__inline">
                                    <span class="pd-detail__click-wrap"><i class="far fa-heart u-s-m-r-6"></i>
                                        <a href="{{ route('frontend.signin') }}">Add to Wishlist</a>
                                        <span class="pd-detail__click-count">(222)</span></span>
                                </div>
                            </div>
                            <div class="u-s-m-b-15">
                                <div class="pd-detail__inline">
                                    <span class="pd-detail__click-wrap"><i class="far fa-envelope u-s-m-r-6"></i>
                                        <a href="{{ route('frontend.signin') }}">Email me When the price drops</a>
                                        <span class="pd-detail__click-count">(20)</span></span>
                                </div>
                            </div>
                            <!-- ... rest remains unchanged ... -->
                        </div>
                        <!--====== End - Product Right Side Details ======-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--====== End - Quick Look Modal ======-->

<!--====== Newsletter Subscription Modal ======-->
<!-- {{-- <div class="modal fade" id="dash-newsletter">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal--shadow">
            <div class="modal-body">
                <form class="d-modal__form">
                    <div class="u-s-m-b-15">
                        <h1 class="gl-modal-h1">Newsletter Subscription</h1>
                        <span class="gl-modal-text">I have read and understood</span>
                        <a class="d_modal__link" href="{{ route('frontend.dash-edit-profile') }}">Ludus Privacy Policy</a>
                    </div>
                    <div class="gl-modal-btn-group">
                        <button class="btn btn--e-brand-b-2" type="submit">SUBSCRIBE</button>
                        <button class="btn btn--e-grey-b-2" type="button" data-dismiss="modal">CANCEL</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}} -->
<!--====== End - Newsletter Subscription Modal ======-->

<!--====== Add to Cart Modal ======-->
<div class="modal fade" id="add-to-cart">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-radius modal-shadow">

            <button class="btn dismiss-button fas fa-times" type="button" data-dismiss="modal"></button>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-6 col-md-12">
                        <div class="success u-s-m-b-30">
                            <div class="success__text-wrap"><i class="fas fa-check"></i>
                                <span>Item is added successfully!</span></div>
                            <div class="success__img-wrap">
                                <img class="u-img-fluid" src="{{ asset('frontend/images/product/electronic/product1.jpg') }}" alt="">
                            </div>
                            <div class="success__info-wrap">
                                <span class="success__name">Beats Bomb Wireless Headphone</span>
                                <span class="success__quantity">Quantity: 1</span>
                                <span class="success__price">$170.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="s-option">
                            <span class="s-option__text">1 item (s) in your cart</span>
                            <div class="s-option__link-box">
                                <a class="s-option__link btn--e-white-brand-shadow" data-dismiss="modal">CONTINUE SHOPPING</a>
                                <a class="s-option__link btn--e-white-brand-shadow" href="{{ route('frontend.cart') }}">VIEW CART</a>
                                <a class="s-option__link btn--e-brand-shadow" href="{{ route('frontend.checkout') }}">PROCEED TO CHECKOUT</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--====== End - Add to Cart Modal ======-->

<!--====== Newsletter Subscribe Modal ======-->
<!-- <div class="modal fade new-l" id="newsletter-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal--shadow">

            <button class="btn new-l__dismiss fas fa-times" type="button" data-dismiss="modal"></button>
            <div class="modal-body">
                <div class="row u-s-m-x-0">
                    <div class="col-lg-6 new-l__col-1 u-s-p-x-0">
                        <a class="new-l__img-wrap u-d-block" href="{{ url('/shop-side-version-2') }}">
                            <img class="u-img-fluid u-d-block" src="{{ asset('frontend/images/newsletter/new.jpg') }}" alt="">
                        </a>
                    </div>
                    <div class="col-lg-6 new-l__col-2">
                        <div class="new-l__section u-s-m-t-30">
                            <div class="u-s-m-b-8 new-l--center">
                                <h3 class="new-l__h3">Newsletter</h3>
                            </div>
                            <div class="u-s-m-b-30 new-l--center">
                                <p class="new-l__p1">Sign up for emails to get the scoop on new arrivals, special sales and more.</p>
                            </div>
                            <form class="new-l__form">
                                <div class="u-s-m-b-15">
                                    <input class="news-l__input" type="text" placeholder="E-mail Address">
                                </div>
                                <div class="u-s-m-b-15">
                                    <button class="btn btn--e-brand-b-2" type="submit">Sign up!</button>
                                </div>
                            </form>
                            <div class="u-s-m-b-15 new-l--center">
                                <p class="new-l__p2">By Signing up, you agree to receive Reshop offers,<br>promotions and other commercial messages. You may unsubscribe at any time.</p>
                            </div>
                            <div class="u-s-m-b-15 new-l--center">
                                <a class="new-l__link" data-dismiss="modal">No Thanks</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!--====== End - Newsletter Subscribe Modal ======-->
<!--====== End - Modal Section ======-->
</div>
<!--====== End - Main App ======-->

<!--====== Google Analytics ======-->
<script>
window.ga = function(){ga.q.push(arguments)};ga.q=[];ga.l=+new Date;
ga('create','UA-XXXXX-Y','auto');ga('send','pageview');
</script>
<script src="https://www.google-analytics.com/analytics.js" async defer></script>
<script>
    var cartAddUrl = "{{ url('/cart/add') }}";
    var cartupdateUrl = "{{ url('/cart/add') }}";
    var cartremoveUrl = "{{ url('/cart/add') }}";
    var cartgetUrl = "{{ url('/cart/add') }}";
    var csrfToken = "{{ csrf_token() }}";
    let cartItems = @json(session('cartItems', []));
     const PRODUCT_IMAGE_BASE = "{{ asset('frontend/products_image') }}/";
</script>
<script src="{{ asset('frontend/js/cart.js') }}"></script>
<!--====== Vendor Js ======-->
<script src="{{ asset('frontend/js/vendor.js') }}"></script>

<!--====== jQuery Shopnav plugin ======-->
<script src="{{ asset('frontend/js/jquery.shopnav.js') }}"></script>

<!--====== App ======-->
<script src="{{ asset('frontend/js/app.js') }}"></script>

<!--====== Noscript ======-->
<noscript>

</noscript>
</body>
</html>
