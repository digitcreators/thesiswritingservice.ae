<style>
  .hoverable {
  display: inline-block;
  backface-visibility: hidden;
  vertical-align: middle;
  position: relative;
  box-shadow: 0 0 1px rgba(0, 0, 0, 0);
  transform: translateZ(0); 
  transition-duration: 0.3s;
  transition-property: transform;
}

.hoverable:before {
  position: absolute;
  pointer-events: none;
  z-index: -1;
  content: '';
  top: 100%;
  left: 5%;
  height: 15px;
  width: 90%;
  opacity: 0;
  background: radial-gradient(ellipse at center, rgb(54 112 105) 0%, rgb(255 255 255) 80%);
  transition: transform 0.3s, opacity 0.3s;
}

.hoverable:hover,
.hoverable:focus,
.hoverable:active {
  transform: translateY(-5px);
  animation: bounce-animation 2s ease;
}

.hoverable:hover:before,
.hoverable:focus:before,
.hoverable:active:before {
  opacity: 1;
  transform: translateY(-5px);
}

/* Bounce Keyframes */
@keyframes bounce-animation {
  16.65% {
    transform: translateY(8px);
  }
  33.3% {
    transform: translateY(-6px);
  }
  49.95% {
    transform: translateY(4px);
  }
  66.6% {
    transform: translateY(-2px);
  }
  83.25% {
    transform: translateY(1px);
  }
  100% {
    transform: translateY(0);
  }
}
/* Active item styling */
.site-menu .active > a {
  color: #367069 !important;
  font-weight: 600;
  position: relative;
}

.site-menu .active > a::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 100%;
  height: 3px;
  background-color: #367069;
  border-radius: 10px;
}

/* Optional: icon spacing */
.site-menu .nav-link i {
  margin-right: 6px;
}

/* Extra: smooth transition for nav items */
.site-menu .nav-link {
  transition: color 0.3s ease;
  padding: 10px 15px;
  display: inline-block;
}

/* Hover effect for nav-link text color */
.site-menu .nav-link:hover {
  color: #367069;
}

/* Responsive improvements */
@media (max-width: 991px) {
  .site-menu .nav-link {
    display: block;
    padding: 10px 20px;
  }
}
@media (max-width: 767.98px) {
  .js-sticky-header {
    position: static !important;
  }
}
@media (max-width: 576px) { 
  .mobile-font {
    font-size: 0.875rem;
  }
}


</style>
<header class="site-navbar js-sticky-header site-navbar-target py-0" role="banner" style="width: 100% !important;">
    <div class="site-mobile-menu site-navbar-target">
        <div class="site-mobile-menu-header">
            <div class="site-mobile-menu-close mt-3">
                <span class="icon-close2 js-menu-toggle"></span>
            </div>
        </div>
        <div class="site-mobile-menu-body"></div>
    </div>

    <div class="top-bar top-navbar-styling text-white py-2 px-lg-5">
  <div class="container">
    <div class="row align-items-center justify-content-between">
      
      <!-- Left Section -->
      <div class="col-lg-auto text-center text-lg-start mb-2 mb-lg-0 mobile-font">
        <a href="https://reviewsbank.org/review/thesiswritingservices.ae" class="text-white text-decoration-none d-flex align-items-center justify-content-center justify-content-lg-start" aria-label="reviewsBank">
          <div class="d-flex align-items-center me-3">
            <span class="fw-semibold me-2">Excellent</span>
            <img src="{{asset('images/reviews-rating.webp')}}" alt="rating" title="rating" width="91" height="21" class="img-fluid px-2" loading="eager">
            <p class="mb-0 text-white small">4.9</p>
          </div>
          <div class="d-flex align-items-end">
            <img src="{{asset('images/reviewsBank.webp')}}" alt="Reviewsbank" title="Reviewsbank" height="22" width="45" loading="eager" class="me-2">
            <span class="small">Reviews Bank</span>
          </div>
        </a>
      </div>

      <!-- Right Section -->
      <div class="col-lg d-flex flex-column flex-lg-row align-items-center justify-content-center justify-content-lg-end gap-3 text-center text-lg-start">

        <!-- Contact Info -->
        <div class="d-flex flex-column gap-2 flex-lg-row align-items-center social-icons">
            <a class="d-flex gap-2" href="tel:971522505702"><span class="icon-phone pt-1"></span>+971522505702</a>
            <a class="d-flex gap-2" href="mailto:info@thesiswritingservices.ae"><span class="bi bi-envelope-fill"></span>info@thesiswritingservices.ae</a>
        </div>

        <!-- Social Icons -->
        <div class="d-flex justify-content-center justify-content-md-end mt-2 mt-lg-0">
           <a href="https://www.facebook.com/thesiswritingservices.ae/" target="_blank" aria-label="Facebook" class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary me-2" style="width: 36px; height: 36px; font-size: 18px;"><i class="bi bi-facebook"></i></a>
            <a href="https://www.instagram.com/thesiswritingservices.ae/" target="_blank" aria-label="Instagram" class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary me-2" style="width: 36px; height: 36px; font-size: 18px;"><i class="bi bi-instagram"></i></a>
        </div>

      </div>
    </div>
  </div>
</div>

    <div class="container p-2">
        <div class="row align-items-center position-relative">
            <div class="col-lg-2 ">
            <a href="{{ ('/') }}" class="d-none d-md-flex d-lg-flex d-xl-flex text-black"> <img src="{{ asset('images/logo-3.webp') }}" alt="logo" width="120" height="86" srcset="" title="logo"></a>
            <a class="d-md-none d-lg-none d-xl-none items-center px-2" href="{{ ('/') }}">
            <img src="{{ asset('imgs/Favicon.webp')}}" alt="Logo" title="Logo" class="my-auto" width="64px" height="64px" loading="eager">
         </a>
            </div>
            <div class="col-lg-10 text-end">
        <nav class="site-navigation text-right ml-auto" role="navigation">
            <ul class="site-menu main-menu js-clone-nav ml-auto d-none d-lg-block">
                <li class="hoverable {{ request()->is('/') ? 'active' : '' }}">
                    <a href="{{ ('/') }}" class="nav-link">
                        <i class="fas fa-home"></i> Home
                    </a>
                </li>
                <li class="hoverable {{ request()->is('about-us') ? 'active' : '' }}">
                    <a href="{{ route('about-us') }}" class="nav-link">
                        <i class="fas fa-info-circle"></i> About
                    </a>
                </li>
                <li class="has-children">
                    <a href="#" class="nav-link">
                        <i class="fas fa-book-open"></i> Services
                    </a>
                    <ul class="border-head-ul dropdown arrow-top w-[250px] text-sm py-2" style="top: 2.5rem;">
                        <li><a href="{{ route('write-my-thesis') }}" class="nav-link"><i class="fas fa-pencil-alt"></i> Write My Thesis</a></li>
                        <li><a href="{{ route('buy-thesis-online') }}" class="nav-link"><i class="fas fa-shopping-cart"></i> Buy Thesis Online</a></li>
                        <li><a href="{{ route('phd-writing-service') }}" class="nav-link"><i class="fas fa-lightbulb"></i> PhD Writing Service</a></li>
                        <li><a href="{{ route('phd-thesis-proofreading') }}" class="nav-link"><i class="fas fa-spell-check"></i> PhD Thesis Proofreading</a></li>
                        <li><a href="{{ route('journal-paper-writing') }}" class="nav-link"><i class="fas fa-book"></i> Journal Paper Writing</a></li>
                        <li><a href="{{ route('journal-paper-publication') }}" class="nav-link"><i class="fas fa-file-signature"></i> Journal Paper Publication</a></li>

                    </ul>
                </li>
                <li class="hoverable {{ request()->is('reviews') ? 'active' : '' }}">
                    <a href="{{ route('reviews')}}" class="nav-link">
                        <i class="fas fa-star"></i> Reviews
                    </a>
                </li>
                <li class="hoverable {{ request()->is('contact-us') ? 'active' : '' }}">
                    <a href="{{ route('contact-us')}}" class="nav-link">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
                <li class="">
                    <a class="btn bg-darkblue px-3 mobile-width" href="{{ route('order') }}">
                        <i class="fas fa-shopping-cart"></i> Order Now
                    </a>
                </li>
                <li class="hoverable {{ request()->is('login') ? 'active' : '' }}">
                    <a href="{{ route('login')}}" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </li>
            </ul>
        </nav>

            </div>

            <div class="toggle-button d-inline-block d-lg-none text-end">
                <a href="#" class="site-menu-toggle py-5 js-menu-toggle text-black" aria-label="Toggle"><span class="icon-menu h3"></span></a>
            </div>
        </div>
    </div>
</header>