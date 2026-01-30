<!--====== Nav 1 ======-->
<div class="slider">
  <div class="slider-track">
    <span>✨ Shop confidently — 7-Day Return & Exchange + 30-Days Checking Warranty. ✨</span>
    <span>✨ Shop confidently — 7-Day Return & Exchange + 30-Days Checking Warranty. ✨</span>
    <span>✨ Shop confidently — 7-Day Return & Exchange + 30-Days Checking Warranty. ✨</span>
    <span>✨ Shop confidently — 7-Day Return & Exchange + 30-Days Checking Warranty. ✨</span>
    <span>✨ Shop confidently — 7-Day Return & Exchange + 30-Days Checking Warranty. ✨</span>
  </div>
</div>

<nav class="primary-nav primary-nav-wrapper--border">
  <div class="container">
    <!--====== Primary Nav ======-->
    <div class="primary-nav">
      
      <!-- Mobile Menu Toggle Button -->
     

      <!--====== Main Logo ======-->
      <a class="main-logo" href="{{ route('frontend.home') }}">
        <img src="{{ asset('frontend/images/logo/logo.png') }}" alt="logo">
      </a>
      <!--====== End - Main Logo ======-->

      <!--====== Search Form (Visible on all devices) ======-->
    
      <!--====== End - Search Form ======-->

      <!--====== Desktop Navigation (Hidden on mobile) ======-->
      <div class="desktop-nav">
        <div class="menu-init" id="navigation2">
          <button class="btn btn--icon toggle-button toggle-button--secondary fas fa-cog" type="button"></button>
          <div class="ah-lg-mode">
            <span class="ah-close">✕ Close</span>
            <ul class="ah-list ah-list--design2 ah-list--link-color-secondary">
              <li><a href="{{ url('/shop-side-version-2') }}">NEW ARRIVALS</a></li>
              <li class="has-dropdown">
                <a>PAGES<i class="fas fa-angle-down u-s-m-l-6"></i></a>
                <span class="js-menu-toggle"></span>
                <ul style="width:170px">
                  <li class="has-dropdown has-dropdown--ul-left-100">
                    <a>Home<i class="fas fa-angle-down i-state-right u-s-m-l-6"></i></a>
                    <span class="js-menu-toggle"></span>
                    <ul style="width:118px">
                      <li><a href="{{ route('frontend.home') }}">Home 1</a></li>
                      <li><a href="{{ route('frontend.index-2') }}">Home 2</a></li>
                      <li><a href="{{ route('frontend.index-3') }}">Home 3</a></li>
                    </ul>
                  </li>
                  <li><a href="{{ route('frontend.signin') }}">Signin</a></li>
                  <li><a href="{{ route('frontend.signup') }}">Signup</a></li>
                  <li><a href="{{ route('frontend.lost-password') }}">Lost Password</a></li>
                  <li><a href="{{ route('frontend.dashboard') }}">Dashboard</a></li>
                  <li><a href="{{ route('frontend.dash-edit-profile') }}">Edit Profile</a></li>
                  <li><a href="{{ route('frontend.dash-address-book') }}">Address Book</a></li>
                  <li><a href="{{ route('frontend.dash-my-order') }}">My Orders</a></li>
                  <li><a href="{{ route('frontend.dash-payment-option') }}">Payment Options</a></li>
                  <li><a href="{{ route('frontend.dash-track-order') }}">Track Order</a></li>
                  <li><a href="{{ route('frontend.empty-search') }}">Empty Search</a></li>
                  <li><a href="{{ route('frontend.empty-card') }}">Empty Cart</a></li>
                  <li><a href="{{ route('frontend.empty-wishlist') }}">Empty Wishlist</a></li>
                  <li><a href="{{ route('frontend.product.show', ['id' => 1]) }}">Product Detail (example)</a></li>
                  <li><a href="{{ route('frontend.shop-grid-left') }}">Shop Grid Left</a></li>
                  <li><a href="{{ route('frontend.shop-grid-right') }}">Shop Grid Right</a></li>
                  <li><a href="{{ route('frontend.shop-grid-full') }}">Shop Grid Full</a></li>
                  <li><a href="{{ route('frontend.shop-list-left') }}">Shop List Left</a></li>
                  <li><a href="{{ route('frontend.cart') }}">Cart</a></li>
                  <li><a href="{{ route('frontend.wishlist') }}">Wishlist</a></li>
                  <li><a href="{{ route('frontend.checkout') }}">Checkout</a></li>
                  <li><a href="{{ route('frontend.faq') }}">FAQ</a></li>
                  <li><a href="{{ route('frontend.about') }}">About us</a></li>
                  <li><a href="{{ route('frontend.contact') }}">Contact</a></li>
                </ul>
              </li>
              <li><a href="{{ url('/shop-side-version-2') }}">VALUE OF THE DAY</a></li>
              <li><a href="{{ url('/shop-side-version-2') }}">GIFT CARDS</a></li>
              <li>
                  <form class="main-form search-form">
        <label for="main-search" class="sr-only">Search</label>
        <input class="input-text input-text--border-radius input-text--style-1"
          type="text"
          id="main-search"
          placeholder="Search">
        <button class="btn btn--icon fas fa-search main-search-button" type="submit" aria-label="Search"></button>
                   </form>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!--====== Cart and User Icons (Visible on all devices) ======-->
      <div class="nav-icons">
        <div class="menu-init" id="navigation3">
          <button class="btn btn--icon toggle-button toggle-button--secondary fas fa-shopping-bag toggle-button-shop" type="button"></button>
          <span class="total-item-round">2</span>
          <div class="ah-lg-mode">
            <span class="ah-close">✕ Close</span>
            <ul class="ah-list ah-list--design1 ah-list--link-color-secondary">
              <li><a href="{{ route('frontend.home') }}"><i class="fas fa-home u-c-brand"></i></a></li>
              <li><a href="{{ route('frontend.wishlist') }}"><i class="far fa-heart"></i></a></li>
              <li>
                <a class="mini-cart-shop-link"><i class="fas fa-shopping-bag"></i>
                  <span class="total-item-round" id="cart-count">0</span></a>
                <span class="js-menu-toggle"></span>
                <div class="rc-cart">
                  <div class="rc-cart-header">
                    <h4>Shopping Cart</h4>
                    <span class="rc-cart-close">×</span>
                  </div>
                  <div class="rc-cart-body">
                    <div class="rc-cart-item">
                      <div class="rc-cart-info">
                        <p class="rc-cart-title"></p>
                        <span class="rc-cart-price"></span>
                        <div class="rc-cart-row">
                          <div class="rc-qty">
                            <button></button>
                            <span></span>
                            <button></button>
                          </div>
                          <i class="fas fa-trash rc-remove"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="rc-cart-footer">
                    <div class="rc-subtotal">
                      <span>SubTotal</span>
                      <strong id="subtotal"></strong>
                    </div>
                    <div class="rc-cart-actions">
                      <a href="{{ route('frontend.cart') }}" class="rc-view">View Cart</a>
                      <a href="{{ route('frontend.checkout') }}" class="rc-checkout">Checkout</a>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <div class="menu-init" id="navigation">
          <button class="btn btn--icon toggle-button toggle-button--secondary fas fa-cogs" type="button"></button>
          <div class="ah-lg-mode">
            <span class="ah-close">✕ Close</span>
            <ul class="ah-list ah-list--design1 ah-list--link-color-secondary">
              <li class="has-dropdown" data-tooltip="tooltip" data-placement="left" title="Account">
                <a><i class="far fa-user-circle"></i></a>
                <span class="js-menu-toggle"></span>
                <ul style="width:120px">
                  <li><a href="{{ route('frontend.dashboard') }}"><i class="fas fa-user-circle u-s-m-r-6"></i><span>Account</span></a></li>
                  <li><a href="{{ route('frontend.signup') }}"><i class="fas fa-user-plus u-s-m-r-6"></i><span>Signup</span></a></li>
                  <li><a href="{{ route('frontend.signin') }}"><i class="fas fa-lock u-s-m-r-6"></i><span>Signin</span></a></li>
                  <li><a href="{{ route('frontend.signin') }}"><i class="fas fa-lock-open u-s-m-r-6"></i><span>Signout</span></a></li>
                </ul>
              </li>
              <li class="has-dropdown" data-tooltip="tooltip" data-placement="left" title="Settings">
                <a><i class="fas fa-user-cog"></i></a>
                <span class="js-menu-toggle"></span>
                <ul style="width:120px">
                  <li class="has-dropdown has-dropdown--ul-right-100">
                    <a>Language<i class="fas fa-angle-down u-s-m-l-6"></i></a>
                    <span class="js-menu-toggle"></span>
                    <ul style="width:120px">
                      <li><a class="u-c-brand">ENGLISH</a></li>
                      <li><a>ARABIC</a></li>
                      <li><a>FRANCAIS</a></li>
                      <li><a>ESPANOL</a></li>
                    </ul>
                  </li>
                  <li class="has-dropdown has-dropdown--ul-right-100">
                    <a>Currency<i class="fas fa-angle-down u-s-m-l-6"></i></a>
                    <span class="js-menu-toggle"></span>
                    <ul style="width:225px">
                      <li><a class="u-c-brand">$ - US DOLLAR</a></li>
                      <li><a>£ - BRITISH POUND STERLING</a></li>
                      <li><a>€ - EURO</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
              <li data-tooltip="tooltip" data-placement="left" title="Contact">
                <a href="{{ route('frontend.contact') }}"><i class="fas fa-phone-volume"></i></a>
              </li>
              <li data-tooltip="tooltip" data-placement="left" title="Mail">
                <a href="mailto:contact@domain.com"><i class="far fa-envelope"></i></a>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <!--====== End - Nav Icons ======-->

      <!--====== Mobile Menu Overlay ======-->
      <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
      
      <!--====== Mobile Menu Panel ======-->
      <div class="mobile-menu-panel" id="mobileMenuPanel">
        <div class="mobile-menu-header">
          <button class="mobile-menu-close" id="mobileMenuClose" aria-label="Close menu">
            <span class="close-icon">✕</span>
          </button>
        </div>
        
        <div class="mobile-menu-content">
          <!-- Mobile Navigation Links -->
          <ul class="mobile-nav-list">
            <li> <form class="main-form search-form">
        <label for="main-search" class="sr-only">Search</label>
        <input class="input-text input-text--border-radius input-text--style-1"
          type="text"
          id="main-search"
          placeholder="Search">
        <button class="btn btn--icon fas fa-search main-search-button" type="submit" aria-label="Search"></button>
                   </form></li>
            <li><a href="{{ url('/shop-side-version-2') }}">NEW ARRIVALS</a></li>
            
            <li class="mobile-dropdown">
              <a class="mobile-dropdown-toggle">PAGES <i class="fas fa-angle-down"></i></a>
              <ul class="mobile-submenu">
                <li class="mobile-dropdown">
                  <a class="mobile-dropdown-toggle">Home <i class="fas fa-angle-down"></i></a>
                  <ul class="mobile-submenu">
                    <li><a href="{{ route('frontend.home') }}">Home 1</a></li>
                    <li><a href="{{ route('frontend.index-2') }}">Home 2</a></li>
                    <li><a href="{{ route('frontend.index-3') }}">Home 3</a></li>
                  </ul>
                </li>
                <li><a href="{{ route('frontend.signin') }}">Signin</a></li>
                <li><a href="{{ route('frontend.signup') }}">Signup</a></li>
                <li><a href="{{ route('frontend.lost-password') }}">Lost Password</a></li>
                <li><a href="{{ route('frontend.dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('frontend.dash-edit-profile') }}">Edit Profile</a></li>
                <li><a href="{{ route('frontend.dash-address-book') }}">Address Book</a></li>
                <li><a href="{{ route('frontend.dash-my-order') }}">My Orders</a></li>
                <li><a href="{{ route('frontend.dash-payment-option') }}">Payment Options</a></li>
                <li><a href="{{ route('frontend.dash-track-order') }}">Track Order</a></li>
                <li><a href="{{ route('frontend.product.show', ['id' => 1]) }}">Product Detail</a></li>
                <li><a href="{{ route('frontend.cart') }}">Cart</a></li>
                <li><a href="{{ route('frontend.wishlist') }}">Wishlist</a></li>
                <li><a href="{{ route('frontend.checkout') }}">Checkout</a></li>
                <li><a href="{{ route('frontend.faq') }}">FAQ</a></li>
                <li><a href="{{ route('frontend.about') }}">About us</a></li>
                <li><a href="{{ route('frontend.contact') }}">Contact</a></li>
              </ul>
            </li>
            <li><a href="{{ url('/shop-side-version-2') }}">VALUE OF THE DAY</a></li>
            <li><a href="{{ url('/shop-side-version-2') }}">GIFT CARDS</a></li>
          </ul>
          
          <!-- Mobile User Menu -->
          <div class="mobile-user-menu">
            <a href="{{ route('frontend.dashboard') }}" class="mobile-user-item">
              <i class="fas fa-user-circle"></i> Account
            </a>
            <a href="{{ route('frontend.signin') }}" class="mobile-user-item">
              <i class="fas fa-lock"></i> Signin
            </a>
            <a href="{{ route('frontend.signup') }}" class="mobile-user-item">
              <i class="fas fa-user-plus"></i> Signup
            </a>
          </div>
        </div>
      </div>
      <!--====== End - Mobile Menu Panel ======-->
       <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle navigation menu">
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
        <span class="hamburger-line"></span>
      </button>
    </div>
    <!--====== End - Primary Nav ======-->
  </div>
</nav>
<!--====== End - Nav 1 ======-->

<style>
/* Responsive Navigation Styles */


/* Mobile Menu Toggle Button */
.mobile-menu-toggle {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  padding: 10px;
  z-index: 1002;
}

.hamburger-line {
  display: block;
  width: 25px;
  height: 3px;
  background-color: #333;
  margin: 4px 0;
  transition: 0.3s;
  border-radius: 2px;
}

/* Logo */
.main-logo {
  flex-shrink: 0;
  margin-right: 20px;
}

.main-logo img {
  max-height: 40px;
  width: auto;
}

/* Search Form */
.search-form {
  flex: 1;
  max-width: 600px;
  margin: 0 20px;
}

/* Desktop Navigation */
.desktop-nav {
  display: flex;
  align-items: center;
}

/* Navigation Icons */
.nav-icons {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-left: auto;
}

/* Mobile Menu Panel */
.mobile-menu-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  z-index: 999;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.mobile-menu-panel {
  position: fixed;
  top: 0;
  left: -100%;
  width: 300px;
  height: 100%;
  background: white;
  z-index: 1000;
  overflow-y: auto;
  transition: left 0.3s ease;
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
}

.mobile-menu-header {
  padding: 20px;
  border-bottom: 1px solid #eee;
  display: flex;
  justify-content: flex-end;
}

.mobile-menu-close {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: #333;
  padding: 5px;
}

.mobile-menu-content {
  padding: 20px;
}

.mobile-nav-list {
  list-style: none;
  margin: 0;
  padding: 0;
}

.mobile-nav-list > li {
  border-bottom: 1px solid #eee;
}

.mobile-nav-list > li:last-child {
  border-bottom: none;
}

.mobile-nav-list a {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px 0;
  color: #333;
  text-decoration: none;
  font-weight: 500;
}

.mobile-dropdown-toggle i {
  transition: transform 0.3s ease;
}

.mobile-dropdown.active .mobile-dropdown-toggle i {
  transform: rotate(180deg);
}

.mobile-submenu {
  display: none;
  list-style: none;
  margin: 0;
  padding-left: 15px;
  border-top: 1px solid #eee;
}

.mobile-submenu a {
  padding: 12px 0;
  font-size: 14px;
}

.mobile-submenu .mobile-submenu {
  padding-left: 15px;
}

.mobile-user-menu {
  margin-top: 30px;
  border-top: 1px solid #eee;
  padding-top: 20px;
}

.mobile-user-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 12px 0;
  color: #333;
  text-decoration: none;
}

.mobile-user-item i {
  width: 20px;
  text-align: center;
}

/* Responsive Breakpoints */
@media (max-width: 1024px) {
  .nav-icons, .desktop-nav {
    display: none;
  }
  .nav-icons {
    display: none;
  }
  .main-form{
    width: 207px;
    padding: 28px 0;
    color: #333;
    text-decoration: none;
    font-weight: 500;
        width: 243px;
  }
  .input-text--style-1{
        color: black;
        

  }
  .mobile-menu-toggle {
    position: absolute;
    right: 10px;
    display: block;
    order: 1;
  }
  
  .main-logo {
    order: 2;
    margin-right: 10px;
  }
  
  .search-form {
    order: 3;
    margin: 0 10px;
    flex: 1;
  }
  
  .nav-icons {
    order: 4;
    margin-left: 0;
  }
}

@media (max-width: 768px) {
  .primary-nav {
    flex-wrap: wrap;
    padding: 10px 0;
  }
  
  .search-form {
    order: 4;
    flex: 0 0 100%;
    margin: 15px 0 0 0;
    max-width: 100%;
  }
  
  .main-logo {
    margin-right: auto;
  }
  
  .mobile-menu-toggle {
    margin-right: 10px;
  }
  
  .nav-icons {
    gap: 10px;
  }
}

@media (max-width: 480px) {
  .main-logo img {
    max-height: 30px;
  }
  
  .mobile-menu-panel {
    width: 85%;
  }
  
  .search-form input {
    font-size: 14px;
  }
}

/* Active States */
.mobile-menu-overlay.active {
  display: block;
  opacity: 1;
}

.mobile-menu-panel.active {
  left: 0;
}

/* Accessibility */
.sr-only {
  position: absolute;
  width: 1px;
  height: 1px;
  padding: 0;
  margin: -1px;
  overflow: hidden;
  clip: rect(0, 0, 0, 0);
  white-space: nowrap;
  border: 0;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Mobile menu toggle
  const mobileMenuToggle = document.getElementById('mobileMenuToggle');
  const mobileMenuClose = document.getElementById('mobileMenuClose');
  const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
  const mobileMenuPanel = document.getElementById('mobileMenuPanel');
  
  // Toggle mobile menu
  function toggleMobileMenu() {
    mobileMenuOverlay.classList.toggle('active');
    mobileMenuPanel.classList.toggle('active');
    document.body.style.overflow = mobileMenuPanel.classList.contains('active') ? 'hidden' : '';
  }
  
  // Open mobile menu
  if (mobileMenuToggle) {
    mobileMenuToggle.addEventListener('click', toggleMobileMenu);
  }
  
  // Close mobile menu
  if (mobileMenuClose) {
    mobileMenuClose.addEventListener('click', toggleMobileMenu);
  }
  
  // Close menu when clicking overlay
  if (mobileMenuOverlay) {
    mobileMenuOverlay.addEventListener('click', toggleMobileMenu);
  }
  
  // Mobile dropdown functionality
  const mobileDropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
  
  mobileDropdownToggles.forEach(toggle => {
    toggle.addEventListener('click', function(e) {
      e.preventDefault();
      const parent = this.parentElement;
      parent.classList.toggle('active');
      
      const submenu = this.nextElementSibling;
      if (submenu && submenu.classList.contains('mobile-submenu')) {
        if (parent.classList.contains('active')) {
          submenu.style.display = 'block';
        } else {
          submenu.style.display = 'none';
        }
      }
    });
  });
  
  // Close mobile menu when clicking a link
  const mobileLinks = document.querySelectorAll('.mobile-nav-list a[href], .mobile-user-item');
  mobileLinks.forEach(link => {
    link.addEventListener('click', function() {
      if (this.getAttribute('href') && !this.classList.contains('mobile-dropdown-toggle')) {
        toggleMobileMenu();
      }
    });
  });
  
  // Close menu on escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && mobileMenuPanel.classList.contains('active')) {
      toggleMobileMenu();
    }
  });
});
</script>