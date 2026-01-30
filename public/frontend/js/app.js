/**
 * This is main script file that contains JS code.
 */
(function ($) {
    // Main Object
    var RESHOP = {};

    // Predefined variables
    var
        $filterGridWrapper = $('.filter__grid-wrapper'),
        $collectionOfFilterBtn = $('.filter__btn'),
        $primarySlider = $('#hero-slider'),
        $testimonialSlider = $('#testimonial-slider'),
        $collectionaClickScroll = $('[data-click-scroll]'),
        $collectionProductSlider = $('.product-slider'),
        $collectionTabSlider = $('.tab-slider'),
        $collectionInputCounter = $('.input-counter'),
        $collectionCountDown = $('[data-countdown]'),
        $collectionCartModalLink = $('[data-modal="modal"]'),
        $defaultAddressCheckbox = $('#get-address'),
        $collectionFormBill = $('[data-bill]'),
        $collectionPostGallery = $('.post-gallery'),
        $blogMasonry = $('.blog-m'),
        $collectionPostVideo = $('.post-video-block'),
        // $("iframe[src*="youtube"], iframe[src*="vimeo"]") jQuery Multiple Selector
        $collectionEmbedVideo = $('iframe[src*="youtube"]'),
        $productDetailElement = $('#pd-o-initiate'),
        $productDetailElementThumbnail = $('#pd-o-thumbnail'),
        $modalProductDetailElement = $('#js-product-detail-modal'),
        $modalProductDetailElementThumbnail = $('#js-product-detail-modal-thumbnail'),
        $shopCategoryToggleSpan = $('.shop-w__category-list .has-list > .js-shop-category-span'),// Recursive
        $shopGridBtn = $('.js-shop-grid-target'),
        $shopListBtn = $('.js-shop-list-target'),
        $shopPerspectiveRow = $('.shop-p__collection > div'),
        $shopFilterBtn = $('.js-shop-filter-target');



    // Bind Scroll Up to all pages
    RESHOP.initScrollUp = function() {
        $.scrollUp({
            scrollName: 'topScroll',
            scrollText: '<i class="fas fa-long-arrow-alt-up"></i>',
            easingType: 'linear',
            scrollSpeed: 900,
            animation: 'fade',
            zIndex: 100
        });
    };

    RESHOP.initScrollSpy = function() {
        var $bodyScrollSpy = $('#js-scrollspy-trigger');
        if ($bodyScrollSpy.length) {
            $bodyScrollSpy.scrollspy({
                target: '#init-scrollspy'
            });
        }
    };

    RESHOP.onClickScroll = function() {
        $collectionaClickScroll.on('click', function (e) {
            // prevent default behavior means page doesn't move or show up id's on browser status-bar
            e.preventDefault();
            // Get Target
            var target = $(this).data('click-scroll');
            // check if anchor has hash
            if ($(target).length) {
                $('html').animate({
                    // .offset() is jQuery function and it returns jQuery object which
                    // has top, left, bottom property and returns total distance from the html container
                    scrollTop: $(target).offset().top
                }, 1000, function () {
                });
            }
        });
    };

    // Bind Tooltip to all pages
    RESHOP.initTooltip = function() {

        $('[data-tooltip="tooltip"]').tooltip({
            // The default value for trigger is 'hover focus',
            // thus the tooltip stay visible after a button is clicked,
            // until another button is clicked, because the button is focused.
            trigger : 'hover'
        });
    };

    // Bind Modals
    RESHOP.initModal = function() {
        // Check if these anchors are on page
        if ($collectionCartModalLink.length) {
            $collectionCartModalLink.on('click',function () {
                var getElemId = $(this).data('modal-id');
                $(getElemId).modal({
                    backdrop: 'static',
                    keyboard: false,
                    show:true
                });


            });
        }

    };

    // Default Billing Address
    RESHOP.defaultAddressCheckbox = function() {
        if ($defaultAddressCheckbox.length) {
            $defaultAddressCheckbox.change(function () {
                if (this.checked) {
                    $collectionFormBill.prop("disabled", true);
                    $('#make-default-address').prop("checked", false);
                } else {
                    $collectionFormBill.prop("disabled", false);
                }
            });

        }
    };





    RESHOP.reshopNavigation = function() {
        $('#navigation').shopNav();
        $('#navigation1').shopNav();
        $('#navigation2').shopNav();
        $('#navigation3').shopNav();
    };

    RESHOP.onTabActiveRefreshSlider = function() {
        // When showing a new tab, the events fire.
        // Specificity = 2
        $('.tab-list [data-toggle="tab"]').on('shown.bs.tab', function (e) {
            // Get the current click id of tab
            var currentID = $(e.target).attr('href');
            // Trigger refresh `event` to current active `tab`
            $(currentID + '.active').find('.tab-slider').trigger('refresh.owl.carousel');
        });
    };

    // Bind all sliders into the page
    RESHOP.primarySlider = function() {
        if ($primarySlider.length) {
            $primarySlider.owlCarousel({
                items: 1,
                autoplayTimeout: 8000,
                loop: true,
                margin: -1,
                dots: false,
                smartSpeed: 1500,
                rewind: false, // Go backwards when the boundary has reached
                nav: false,
                responsive: {
                    992: {
                        dots: true
                    }
                }
            });
        }
    };

    // Bind all sliders into the page
    RESHOP.productSlider = function() {
        // 0 is falsy value, 1 is truthy
        if ($collectionProductSlider.length) {
            $collectionProductSlider.on('initialize.owl.carousel', function () {
                $(this).closest('.slider-fouc').removeAttr('class');
            }).each(function () {
                var thisInstance = $(this);
                var itemPerLine = thisInstance.data('item');
                thisInstance.owlCarousel({
                    autoplay: false,
                    loop: false,
                    dots: false,
                    rewind: true,
                    smartSpeed: 1500,
                    nav: true,
                    navElement: 'div',
                    navClass: ['p-prev', 'p-next'],
                    navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
                    responsive: {
                        0: {
                            items: 1
                        },
                        768: {
                            items: itemPerLine - 2
                        },
                        991: {
                            items: itemPerLine - 1
                        },
                        1200: {
                            items: itemPerLine
                        }
                    }
                });
            });
        }
    };


    // Bind all sliders into the page
    RESHOP.tabSlider = function() {
        if ($collectionTabSlider.length) {
            $collectionTabSlider.on('initialize.owl.carousel', function () {
                $(this).closest('.slider-fouc').removeAttr('class');
            }).each(function () {
                var thisInstance = $(this);
                var itemPerLine = thisInstance.data('item');
                thisInstance.owlCarousel({
                    autoplay: false,
                    loop: false,
                    dots: false,
                    rewind: true,
                    smartSpeed: 1500,
                    nav: true,
                    navElement: 'div',
                    navClass: ['t-prev', 't-next'],
                    navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
                    responsive: {
                        0: {
                            items: 1
                        },
                        768: {
                            items: itemPerLine - 2
                        },
                        991: {
                            items: itemPerLine - 1
                        },
                        1200: {
                            items: itemPerLine
                        }
                    }
                });
            });
        }
    };

    // Bind Brand slider
    RESHOP.brandSlider = function() {
        var $brandSlider = $('#brand-slider');
        // Check if brand slider on the page
        if ($brandSlider.length) {
            var itemPerLine = $brandSlider.data('item');
            $brandSlider.on('initialize.owl.carousel', function () {
                $(this).closest('.slider-fouc').removeAttr('class');
            }).owlCarousel({
                autoplay: false,
                loop: false,
                dots: false,
                rewind: true,
                nav: true,
                navElement: 'div',
                navClass: ['b-prev', 'b-next'],
                navText: ['<i class="fas fa-angle-left"></i>', '<i class="fas fa-angle-right"></i>'],
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 3,
                    },
                    991: {
                        items: itemPerLine
                    },
                    1200: {
                        items: itemPerLine
                    }
                }

            });
        }
    };

    // Testimonial Slider
    RESHOP.testimonialSlider = function() {
        // Check if Testimonial-Slider on the page
        if ($testimonialSlider.length) {
            $testimonialSlider.on('initialize.owl.carousel', function () {
                $(this).closest('.slider-fouc').removeAttr('class');
            }).owlCarousel({
                items:1,
                autoplay: false,
                loop: false,
                dots: true,
                rewind: false,
                smartSpeed: 1500,
                nav: false
            });
        }
    };
    // Remove Class from body element
    RESHOP.appConfiguration = function() {
        $('body').removeAttr('class');
        $('.preloader').removeClass('is-active');
    };

    // Bind isotope filter plugin
    RESHOP.isotopeFilter = function() {

        // Check if filter grid wrapper on the page
        if ($filterGridWrapper.length) {

            $filterGridWrapper.isotope({
                itemSelector:'.filter__item',
                filter: '*'
            });
        }

        // Check if filter buttons are on page then attach click
        if ($collectionOfFilterBtn.length) {
            // Attack click event to these filter buttons
            $collectionOfFilterBtn.on('click',function(){
               // Get Value of the attribute data-filter
               var selectorValue = $(this).attr('data-filter');
               // Now initialize isotope plugin
                $filterGridWrapper.isotope({
                    filter:selectorValue
                });
               $(this).closest('.filter-category-container').find('.js-checked').removeClass('js-checked');
               $(this).addClass('js-checked');
            });
        }
    };

    // Bind countdown plugin
    RESHOP.timerCountDown = function() {
        // Check if Count Down on the page
        if ($collectionCountDown.length) {
            $collectionCountDown.each(function () {
                var $this = $(this),
                    finalDate = $(this).data('countdown');
                $this.countdown(finalDate, function (event) {
                      $this.html(event.strftime('<div class="countdown__content"><div><span class="countdown__value">%D</span><span class="countdown__key">Days</span></div></div><div class="countdown__content"><div><span class="countdown__value">%H</span><span class="countdown__key">Hours</span></div></div><div class="countdown__content"><div><span class="countdown__value">%M</span><span class="countdown__key">Mins</span></div></div><div class="countdown__content"><div><span class="countdown__value">%S</span><span class="countdown__key">Secs</span></div></div>'));
                });
            });
        }

    };

    // Input Counter
    RESHOP.initInputCounter = function() {
        // Check if Input Counters on the page
        if ($collectionInputCounter.length) {
            // Attach Click event to plus button
            $collectionInputCounter.find('.input-counter__plus').on('click',function () {
                var $input = $(this).parent().find('input');
                var count = parseInt($input.val()) + 1; // Number + Number
                $input.val(count).change();
            });
            // Attach Click event to minus button
            $collectionInputCounter.find('.input-counter__minus').on('click',function () {
                var $input = $(this).parent().find('input');
                var count = parseInt($input.val()) - 1; // Number - Number
                $input.val(count).change();
            });
            // Fires when the value of the element is changed
            $collectionInputCounter.find('input').change(function () {
                var $this = $(this);
                var min = $this.data('min');
                var max = $this.data('max');
                var val = parseInt($this.val());// Current value
                // Restrictions check
                if (!val) {
                   val = 1;
                }
                // The min() method returns the number with the lowest value
                val = Math.min(val,max);
                // The max() method returns the number with the highest value
                val = Math.max(val,min);
                // Sets the Value
                $this.val(val);
            });
        }
    };


    // Blog Post Gallery
    RESHOP.blogPostGallery = function() {
        if ($collectionPostGallery.length) {
            $collectionPostGallery.on('initialize.owl.carousel', function () {
                $(this).closest('.slider-fouc').removeAttr('class');
            }).each(function () {
                $(this).owlCarousel({
                    items:1,
                    autoplay: false,
                    loop: false,
                    dots: false,
                    rewind: true,
                    smartSpeed: 1500,
                    nav: true,
                    navElement: 'div',
                    navClass: ['post-prev', 'post-next'],
                    navText: ['<i class="fas fa-long-arrow-alt-left"></i>', '<i class="fas fa-long-arrow-alt-right"></i>'],
                });
            });
        }
    };

    // Blog Post Masonry
    RESHOP.blogPostMasonry = function() {
        if ($blogMasonry.length) {
            $blogMasonry.find('.blog-m-init').isotope({
                itemSelector: '.blog-m__element',
                layoutMode: 'masonry'
            });
        }
    };

    // Blog Post Video
    RESHOP.blogPostVideo = function() {
        if ($collectionPostVideo.length) {
            $collectionPostVideo.on('click',function (e) {
                e.preventDefault();
                var $this = $(this);
                // Find immediate child that has .bp__video class
                var myVideo = $this.find('.post-video')[0];
                // Add ended event
                $(myVideo).on('ended',function () {
                    $this.removeClass('process');// Add play icon
                });
                // By default it is paused
                if (myVideo.paused) {
                    // Play Video
                    myVideo.play();
                    $(this).addClass('process');
                    if ($(this).hasClass('pause')) {
                        $(this).removeClass('pause');
                    }
                } // if user again click that block just pause the video and add icon
                else {
                    myVideo.pause();
                    $(this).addClass('pause');
                }
            });
        }
    };

    // Blog Post Embed Video
    RESHOP.blogPostEmbedVideo = function() {
        if ($collectionEmbedVideo.length) {
            $collectionEmbedVideo.parent().fitVids();
        }
    };




    // Product Detail Init
    RESHOP.productDetailInit = function() {
      if ($productDetailElement.length && $productDetailElementThumbnail.length) {

          var ELEVATE_ZOOM_OBJ = {
              borderSize: 1,
              autoWidth:true,
              zoomWindowWidth: 540,
              zoomWindowHeight: 540,
              zoomWindowOffetx: 10,
              borderColour: '#e9e9e9',
              cursor: 'pointer'
          };
            // Fires after first initialization
          $productDetailElement.on('init', function () {
              $(this).closest('.slider-fouc').removeClass('slider-fouc');
          });

          $productDetailElement.slick({
              slidesToShow: 1,
              slidesToScroll: 1,
              infinite:false,
              arrows: false,
              dots: false,
              fade: true,
              asNavFor: $productDetailElementThumbnail
          });
          // Init elevate zoom plugin to the first image
          $('#pd-o-initiate .slick-current img').elevateZoom(ELEVATE_ZOOM_OBJ);

          // Fires before slide change
          $productDetailElement.on('beforeChange', function(event, slick, currentSlide, nextSlide){
              // Get the next slide image
              var $img = $(slick.$slides[nextSlide]).find('img');
              // Remove old zoom elements
              $('.zoomWindowContainer,.zoomContainer').remove();
              // Reinit elevate zoom plugin to the next slide image
              $($img).elevateZoom(ELEVATE_ZOOM_OBJ);
          });

          // Init Lightgallery plugin
          $productDetailElement.lightGallery({
              selector: '.pd-o-img-wrap',// lightgallery-core
              download: false,// lightgallery-core
              thumbnail: false,// Thumbnails
              autoplayControls: false,// Autoplay-plugin
              actualSize: false,// Zoom-plugin: Enable actual pixel icon
              hash: false, // Hash-plugin
              share: false// share-plugin
          });
          // Thumbnail images
          // Fires after first initialization
          $productDetailElementThumbnail.on('init', function () {
              $(this).closest('.slider-fouc').removeAttr('class');
          });

          $productDetailElementThumbnail.slick({
              slidesToShow: 4,
              slidesToScroll: 1,
              infinite:false,
              arrows: true,
              dots: false,
              focusOnSelect: true,
              asNavFor: $productDetailElement,
              prevArrow:'<div class="pt-prev"><i class="fas fa-angle-left"></i>',
              nextArrow:'<div class="pt-next"><i class="fas fa-angle-right"></i>',
              responsive: [
                  {
                      breakpoint: 1200,
                      settings: {
                          slidesToShow: 4
                      }
                  },
                  {
                      breakpoint: 992,
                      settings: {
                          slidesToShow: 3
                      }
                  },
                  {
                      breakpoint: 576,
                      settings: {
                          slidesToShow: 2
                      }
                  }
              ]
          });
      }
    };

    // Modal Product Detail Init
    RESHOP.modalProductDetailInit = function() {
        if ($modalProductDetailElement.length && $modalProductDetailElementThumbnail.length) {
            $modalProductDetailElement.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                infinite:false,
                arrows: false,
                dots: false,
                fade: true,
                asNavFor: $modalProductDetailElementThumbnail
            });

            $modalProductDetailElementThumbnail.slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                infinite:false,
                arrows: true,
                dots: false,
                focusOnSelect: true,
                asNavFor: $modalProductDetailElement,
                prevArrow:'<div class="pt-prev"><i class="fas fa-angle-left"></i>',
                nextArrow:'<div class="pt-next"><i class="fas fa-angle-right"></i>',
                responsive: [
                    {
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 4
                        }
                    },
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            slidesToShow: 2
                        }
                    }
                ]
            });
            // Hook into Bootstrap shown event and manually trigger 'resize' event
            // so that Slick recalculates the widths
            $('#quick-look').on('shown.bs.modal', function () {
                $modalProductDetailElement.resize();
            });
        }
    };
    // Shop Category Toggle Functionality
    RESHOP.shopCategoryToggle = function() {
        if ($shopCategoryToggleSpan.length) {
            $shopCategoryToggleSpan.on('click', function () {
                $(this).toggleClass('is-expanded');
                $(this).next('ul').stop(true, true).slideToggle();
            });
        }
    };



    // Shop Perspective Change
    RESHOP.shopPerspectiveChange = function() {
          if ($shopGridBtn.length && $shopListBtn.length)   {
              $shopGridBtn.on('click',function () {
                  $(this).addClass('is-active');
                  $shopListBtn.removeClass('is-active');
                  $shopPerspectiveRow.removeClass('is-list-active');
                  $shopPerspectiveRow.addClass('is-grid-active');
              });
              $shopListBtn.on('click',function () {
                  $(this).addClass('is-active');
                  $shopGridBtn.removeClass('is-active');
                  $shopPerspectiveRow.removeClass('is-grid-active');
                  $shopPerspectiveRow.addClass('is-list-active');
              });
          }
    };
    // Shop Side Filter Settings
    RESHOP.shopSideFilter = function() {
        if ($shopFilterBtn.length) {
            $shopFilterBtn.on('click',function () {
                // Add Class Active
                $(this).toggleClass('is-active');
                // Get Value of the attribute data-side
                var target = $(this).attr('data-side');
                // Open Side
                $(target).toggleClass('is-open');
            });
        }
    };

    // Show Newsletter Modal
    RESHOP.showNewsletterModal = function() {
        if ($('#newsletter-modal').length) {
            setTimeout(function () {
                // Manually opens a modal
                $('#newsletter-modal').modal({
                    backdrop: 'static',
                    keyboard: false,
                    show: true
                });
            }, 5000);
        }
    };

    // Check everything including DOM elements and images loaded
    $(window).on('load',function () {
        RESHOP.showNewsletterModal();
        if ($primarySlider.length) {
            // Play slider when everything is loaded
            $primarySlider.data('owl.carousel').options.autoplay = true;
            $primarySlider.trigger('refresh.owl.carousel');
        }
    });


        RESHOP.initScrollUp();
        RESHOP.initTooltip();
        RESHOP.initModal();
        RESHOP.defaultAddressCheckbox();
        RESHOP.initScrollSpy();
        RESHOP.onClickScroll();
        RESHOP.reshopNavigation();
        RESHOP.primarySlider();
        RESHOP.productSlider();
        RESHOP.tabSlider();
        RESHOP.onTabActiveRefreshSlider();
        RESHOP.brandSlider();
        RESHOP.testimonialSlider();
        RESHOP.appConfiguration();
        RESHOP.isotopeFilter();
        RESHOP.timerCountDown();
        RESHOP.initInputCounter();
        RESHOP.blogPostGallery();
        RESHOP.blogPostVideo();
        RESHOP.blogPostEmbedVideo();
        RESHOP.blogPostMasonry();
        RESHOP.productDetailInit();
        RESHOP.modalProductDetailInit();
        RESHOP.shopCategoryToggle();
        RESHOP.shopPerspectiveChange();
        RESHOP.shopSideFilter();
})(jQuery);


const titleText = "Power Meets Performance";
const subText = "Explore next-gen laptops";

let tIndex = 0, sIndex = 0;

function typeText() {
  if (tIndex < titleText.length) {
    document.getElementById("neo-type-title").innerHTML += titleText.charAt(tIndex++);
    setTimeout(typeText, 50);
  } else if (sIndex < subText.length) {
    document.getElementById("neo-type-sub").innerHTML += subText.charAt(sIndex++);
    setTimeout(typeText, 35);
  }
}
typeText();

/* ===== SAFE MOUSE PARALLAX ===== */
const laptop = document.querySelector(".neo-laptop-wrap");

document.addEventListener("mousemove", (e) => {
  const x = (window.innerWidth / 2 - e.clientX) / 80;
  const y = (window.innerHeight / 2 - e.clientY) / 80;

  laptop.style.transform =
    `rotateY(${x}deg) rotateX(${y}deg)`;
});
/* ===== LOADER TIMING (MIN 2s) ===== */
const loader = document.getElementById('neo-site-loader');
const loaderStartTime = Date.now();
const minTime = 2000; // 2 seconds minimum

// Save current scroll position
let scrollTop = window.scrollY;
let scrollLeft = window.scrollX;

// Function to lock scroll
function lockScroll() {
  window.scrollTo(scrollLeft, scrollTop);
}

// Block scroll while loader is visible
document.body.classList.add('loader-active');
const scrollLockInterval = setInterval(lockScroll, 10);

// When page fully loads
window.addEventListener('load', function() {
  const elapsed = Date.now() - loaderStartTime;
  const remainingTime = Math.max(minTime - elapsed, 0);

  // Wait remaining time if page loaded too fast
  setTimeout(() => {
    // Fade out loader
    loader.style.opacity = '0';

    // Remove loader class
    document.body.classList.remove('loader-active');

    // Stop locking scroll
    clearInterval(scrollLockInterval);

    // Remove loader from DOM after fade transition
    setTimeout(() => {
      loader.style.display = 'none';
    }, 600); // match your CSS transition duration
  }, remainingTime);
});


document.addEventListener("DOMContentLoaded", function () {

    const nav = document.querySelector(".primary-nav-wrapper--border");
    const searchInput = document.getElementById("main-search");

    if (!nav || !searchInput) return;

    searchInput.addEventListener("focus", () => {
        nav.classList.add("search-active");
    });

    document.addEventListener("click", (e) => {
        if (!searchInput.contains(e.target)) {
            nav.classList.remove("search-active");
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") {
            nav.classList.remove("search-active");
            searchInput.blur();
        }
    });

});

  // Banner Slider Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const bannerItems = document.querySelectorAll('#updatedBannerSection .banner-item');
            const prevBtn = document.getElementById('bannerPrevBtn');
            const nextBtn = document.getElementById('bannerNextBtn');
            const dotsContainer = document.getElementById('bannerDots');
            const currentSlideEl = document.getElementById('currentBannerSlide');
            const totalSlidesEl = document.getElementById('totalBannerSlides');
            
            let currentBannerSlide = 0;
            let autoSlideInterval;
            const totalBannerSlides = bannerItems.length;
            
            // Initialize banner slider
            function initBannerSlider() {
                // Set total slides count
                totalSlidesEl.textContent = totalBannerSlides;
                
                // Create dots
                dotsContainer.innerHTML = '';
                for (let i = 0; i < totalBannerSlides; i++) {
                    const dot = document.createElement('div');
                    dot.className = `slider-dot ${i === 0 ? 'active' : ''}`;
                    dot.dataset.index = i;
                    dot.addEventListener('click', () => goToBannerSlide(i));
                    dotsContainer.appendChild(dot);
                }
                
                // Highlight current slide
                updateBannerSlide();
                
                // Start auto-slide
                startAutoSlide();
            }
            
            // Go to specific banner slide
            function goToBannerSlide(index) {
                currentBannerSlide = index;
                updateBannerSlide();
                resetAutoSlide();
            }
            
            // Update banner slide display
            function updateBannerSlide() {
                // Update current slide counter
                currentSlideEl.textContent = currentBannerSlide + 1;
                
                // Update active dot
                document.querySelectorAll('#updatedBannerSection .slider-dot').forEach((dot, index) => {
                    dot.classList.toggle('active', index === currentBannerSlide);
                });
                
                // Highlight the active banner item
                bannerItems.forEach((item, index) => {
                    if (index === currentBannerSlide) {
                        item.style.opacity = '1';
                        item.style.transform = 'translateY(0)';
                        item.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.5)';
                        item.style.border = '2px solid rgba(59, 130, 246, 0.5)'; // Add slight border to active
                    } else {
                        item.style.opacity = '0.6'; // Dim inactive items more
                        item.style.transform = 'translateY(5px)';
                        item.style.boxShadow = 'none';
                        item.style.border = 'none';
                    }
                });
            }
            
            // Next banner slide
            function nextBannerSlide() {
                currentBannerSlide = (currentBannerSlide + 1) % totalBannerSlides;
                updateBannerSlide();
            }
            
            // Previous banner slide
            function prevBannerSlide() {
                currentBannerSlide = (currentBannerSlide - 1 + totalBannerSlides) % totalBannerSlides;
                updateBannerSlide();
            }
            
            // Start auto slide
            function startAutoSlide() {
                autoSlideInterval = setInterval(nextBannerSlide, 5000);
            }
            
            // Reset auto slide timer
            function resetAutoSlide() {
                clearInterval(autoSlideInterval);
                startAutoSlide();
            }
            
            // Pause auto slide on hover
            bannerItems.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    clearInterval(autoSlideInterval);
                    // On hover, make sure opacity is full
                    item.style.opacity = '1'; 
                });
                
                item.addEventListener('mouseleave', () => {
                    startAutoSlide();
                    // If this item isn't the active one, revert opacity
                    const index = parseInt(item.getAttribute('data-slide'));
                    if (index !== currentBannerSlide) {
                        item.style.opacity = '0.6';
                    }
                });

                // Add click event to item to act as a link
                item.addEventListener('click', (e) => {
                    // Prevent if clicking the button (to avoid double firing)
                    if(e.target.classList.contains('banner-btn')) return;
                    
                    const btn = item.querySelector('.banner-btn');
                    if(btn) window.location.href = btn.getAttribute('href');
                });
            });
            
            // Event listeners
            prevBtn.addEventListener('click', () => {
                prevBannerSlide();
                resetAutoSlide();
            });
            
            nextBtn.addEventListener('click', () => {
                nextBannerSlide();
                resetAutoSlide();
            });
            
            // Keyboard navigation
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft') {
                    prevBannerSlide();
                    resetAutoSlide();
                }
                if (e.key === 'ArrowRight') {
                    nextBannerSlide();
                    resetAutoSlide();
                }
            });
            
            // Initialize the banner slider
            initBannerSlider();
            
            // Responsive adjustments for Heights
            function handleResize() {
                const bannerItems = document.querySelectorAll('#updatedBannerSection .banner-item');
                
                if (window.innerWidth < 768) {
                    bannerItems.forEach(item => {
                        // On mobile, normalize heights
                         item.style.height = '280px';
                    });
                } else {
                    bannerItems.forEach(item => {
                        if (item.classList.contains('large')) {
                            item.style.height = '400px';
                        } else if (item.classList.contains('medium')) {
                            item.style.height = '320px';
                        } else {
                            item.style.height = '280px';
                        }
                    });
                }
            }
            
            handleResize();
            window.addEventListener('resize', handleResize);
        });
        document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".filterSwiper", {
        slidesPerView: "auto",
        spaceBetween: 12,
        freeMode: true,
        grabCursor: true,
    });
});