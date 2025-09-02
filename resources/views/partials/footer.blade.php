 <style>
.footer-top {
  width: 100%;
  position: relative;
  height: auto;
}
.footer-top .col {
  width: 190px;
  height: auto;
  float: left;
  box-sizing: border-box;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  padding: 0px 20px 20px 20px;
}
.footer-top .col h1 {
  margin: 0;
  padding: 0;
  font-size: 12px;
  line-height: 17px;
  padding: 20px 0px 5px 0px;
  color: rgba(255,255,255,0.2);
  font-weight: normal;
  text-transform: uppercase;
  letter-spacing: 0.250em;
}
.footer-top .col ul {
  list-style-type: none;
  margin: 0;
  padding: 0;
}
.footer-top .col ul li {
  color: #999999;
  font-size: 15px;
  /* font-weight: bold; */
  padding: 5px 0px 5px 0px;
  cursor: pointer;
  transition: .2s;
  -webkit-transition: .2s;
  -moz-transition: .2s;
}
.social ul li {
  display: inline-block;
  padding-right: 5px !important;
}

.footer-top .col ul li:hover {
  color: #ffffff;
  transition: .1s;
  -webkit-transition: .1s;
  -moz-transition: .1s;
}
.clearfix {
  clear: both;
}
@media only screen and (min-width: 1280px) {
  .contain {
    width: 1200px;
    margin: 0 auto;
  }
}
@media only screen and (max-width: 1139px) {
  .contain .social {
    width: 1000px;
    display: block;
  }
  .social h1 {
    margin: 0px;
  }
}
@media only screen and (max-width: 950px) {
  .footer-top .col {
    width: 33%;
  }
  .footer-top .col h1 {
    font-size: 14px;
  }
  .footer-top .col ul li {
    font-size: 13px;
  }
}
@media only screen and (max-width: 500px) {
    .footer-top .col {
      width: 50%;
    }
    .footer-top .col h1 {
      font-size: 14px;
    }
    .footer-top .col ul li {
      font-size: 13px;
    }
}
@media only screen and (max-width: 340px) {
  .footer-top .col {
    width: 100%;
  }
}
footer .text-primary{
    text-shadow: -1px 1px #ffffffbd;
    font-size: 1.5rem;
}
@media (min-width: 1024px) {
    .lg\:text-left {
        text-align: left !important;
    }
}
@media (min-width: 768px) {
    .md\:text-left {
        text-align: left !important;
    }
}
.nav-item {
    display: block;
}
 </style>
 <footer class="speedyui speedyui-footer">
    <div class="px-3 footer-top py-5">
  <div class="container">
    <div class="row g-4 lg:text-left md:text-left text-left">
      <!-- Column 1: Logo and Description -->
      <div class="col-lg-3 col-md-6 col-12 mb-4">
        <a href="{{ route('home') }}" class="d-block align-items-center mb-2">
          <img src="{{ asset('images/footer-logo-2.webp') }}" title="logo" class="img-fluid" alt="logo" width="165" height="auto" loading="lazy" />
        </a>
        <p class="mb-4 text-white text-sm">
          Established for over 15 years, ThesisWritingServices.ae is a reputable agency offering professional thesis writing help for Master's and PhD students. With deeply researched and original content, we guarantee that you will ace every exam like a pro.
        </p>
      </div>

      <!-- Column 2: Useful Links -->
    <div class="col-lg-3 col-md-6 col-12 mb-4">
      <h5 class="text-primary mb-4 fw-bold">Useful Links</h5>
      <ul class="nav flex-column ">
        <li class="nav-item"><a href="{{ route('about-us') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> About</a></li>
        <li class="nav-item"><a href="{{ route('contact-us') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Contact</a></li>
        <li class="nav-item"><a href="{{ route('reviews') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Reviews</a></li>
        <li class="nav-item"><a href="{{ route('order') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Order Now</a></li>
        <li class="nav-item"><a href="{{ route('sitemap') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Sitemap</a></li>
      </ul>
    </div>


      <!-- Column 3: Services -->
     <div class="col-lg-3 col-md-6 col-12 mb-4">
      <h5 class="text-primary mb-4 fw-bold">Our Services</h5>
      <ul class="nav flex-column">
        <li class="nav-item"><a href="{{ route('write-my-thesis') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Write My Thesis</a></li>
        <li class="nav-item"><a href="{{ route('buy-thesis-online') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Buy Thesis Online</a></li>
        <li class="nav-item"><a href="{{ route('phd-writing-service') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> PhD Writing Service</a></li>
        <li class="nav-item"><a href="{{ route('phd-thesis-proofreading') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> PhD Thesis Proofreading</a></li>
        <li class="nav-item"><a href="{{ route('journal-paper-writing') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Journal Paper Writing</a></li>
        <li class="nav-item"><a href="{{ route('journal-paper-publication') }}" class="nav-link p-0 text-white"><i class="fas fa-circle-arrow-right me-2"></i> Journal Paper Publication</a></li>

      </ul>
      </div>

      <!-- Column 4: Contact Info & Social -->
      <div class="col-lg-3 col-md-6 col-12 mb-4">
        <h5 class="text-primary mb-4 fw-bold">Connect With Us</h5>
        <ul class="nav flex-column mb-3">
          <li><a href="tel:971522505702" class="nav-link text-white p-0"><i class="fas fa-phone-alt me-2"></i>+971522505702</a></li>
          <li><a href="mailto:info@thesiswritingservices.ae" class="nav-link mt-2 text-white p-0"><i class="fas fa-envelope me-2"></i>info@thesiswritingservices.ae</a></li>
        </ul>
        <ul class="social-list list-unstyled d-flex justify-content-md-start  text-md-start">
          <li class="me-3 d-inline-block">
            <a href="https://www.facebook.com/thesiswritingservices.ae/" aria-label="Facebook" class="text-white"><i class="fab fa-facebook-f"></i></a>
          </li>
          <li class="me-3 d-inline-block">
            <a href="https://www.instagram.com/thesiswritingservices.ae/" aria-label="Instagram" class="text-white"><i class="fab fa-instagram"></i></a>
          </li>
        </ul>

      </div>
    </div>
  </div>
</div>
<!-- <hr style="color: white; width: 90%;" class="mx-auto"> -->
    <div class="footer-bottom ">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center py-3 text-center text-md-start">
            
            <!-- Left: Copyright -->
            <p class="text-white mb-2 mb-md-0">
                © 2010–{{ now()->year }} - Thesis Writing Services. All Rights Reserved.
            </p>
            
            <!-- Right: Links and Cards -->
            <div class="d-flex flex-column flex-md-row align-items-center gap-2">
                
                <!-- Policy Links -->
                <ul class="list-unstyled d-flex gap-2 mb-2 mb-md-0 text-white">
                    <li><a href="{{ route('privacy-policy') }}" class="text-white text-decoration-none">Privacy Policy</a></li>
                    <li>|</li>
                    <li><a href="{{ route('terms-and-conditions') }}" class="text-white text-decoration-none">Terms & Conditions</a></li>
                </ul>

                <!-- Payment Image -->
                <div>
                    <img src="{{ asset('images/payment-cards.png') }}" alt="payment-cards" title="payment-cards" style="max-height: 30px; width: auto;" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</div>

    <div class="fixed bottom-4 left-4 z-40 cursor-pointer ">
      <div class="h-12 w-12   rounded-full">
          <a href="https://api.whatsapp.com/send?phone=971522505702" target="_blank" aria-label="Whatsapp" class="absolute bottom-[4px] left-[4px]  rounded-full cursor-pointer">
              <svg width="40px" height="40px" viewBox="0 0 1219.547 1225.016">
                  <path fill="#E0E0E0" d="M1041.858 178.02C927.206 63.289 774.753.07 612.325 0 277.617 0 5.232 272.298 5.098 606.991c-.039 106.986 27.915 211.42 81.048 303.476L0 1225.016l321.898-84.406c88.689 48.368 188.547 73.855 290.166 73.896h.258.003c334.654 0 607.08-272.346 607.222-607.023.056-162.208-63.052-314.724-177.689-429.463zm-429.533 933.963h-.197c-90.578-.048-179.402-24.366-256.878-70.339l-18.438-10.93-191.021 50.083 51-186.176-12.013-19.087c-50.525-80.336-77.198-173.175-77.16-268.504.111-278.186 226.507-504.503 504.898-504.503 134.812.056 261.519 52.604 356.814 147.965 95.289 95.36 147.728 222.128 147.688 356.948-.118 278.195-226.522 504.543-504.693 504.543z">
                  </path>
                  <linearGradient id="htwaicona-chat" gradientUnits="userSpaceOnUse" x1="609.77" y1="1190.114" x2="609.77" y2="21.084">
                      <stop id="s3_1_offset_1" offset="0" stop-color="#25D366"></stop>
                      <stop id="s3_1_offset_2" offset="1" stop-color="#25D366"></stop>
                  </linearGradient>
                  <path fill="url(#htwaicona-chat)" d="M27.875 1190.114l82.211-300.18c-50.719-87.852-77.391-187.523-77.359-289.602.133-319.398 260.078-579.25 579.469-579.25 155.016.07 300.508 60.398 409.898 169.891 109.414 109.492 169.633 255.031 169.57 409.812-.133 319.406-260.094 579.281-579.445 579.281-.023 0 .016 0 0 0h-.258c-96.977-.031-192.266-24.375-276.898-70.5l-307.188 80.548z">
                  </path>
                  <image overflow="visible" opacity=".08" width="682" height="639" transform="translate(270.984 291.372)"></image>
                  <path fill-rule="evenodd" clip-rule="evenodd" fill="#FFF" d="M462.273 349.294c-11.234-24.977-23.062-25.477-33.75-25.914-8.742-.375-18.75-.352-28.742-.352-10 0-26.25 3.758-39.992 18.766-13.75 15.008-52.5 51.289-52.5 125.078 0 73.797 53.75 145.102 61.242 155.117 7.5 10 103.758 166.266 256.203 226.383 126.695 49.961 152.477 40.023 179.977 37.523s88.734-36.273 101.234-71.297c12.5-35.016 12.5-65.031 8.75-71.305-3.75-6.25-13.75-10-28.75-17.5s-88.734-43.789-102.484-48.789-23.75-7.5-33.75 7.516c-10 15-38.727 48.773-47.477 58.773-8.75 10.023-17.5 11.273-32.5 3.773-15-7.523-63.305-23.344-120.609-74.438-44.586-39.75-74.688-88.844-83.438-103.859-8.75-15-.938-23.125 6.586-30.602 6.734-6.719 15-17.508 22.5-26.266 7.484-8.758 9.984-15.008 14.984-25.008 5-10.016 2.5-18.773-1.25-26.273s-32.898-81.67-46.234-111.326z">
                  </path>
                  <path fill="#FFF" d="M1036.898 176.091C923.562 62.677 772.859.185 612.297.114 281.43.114 12.172 269.286 12.039 600.137 12 705.896 39.633 809.13 92.156 900.13L7 1211.067l318.203-83.438c87.672 47.812 186.383 73.008 286.836 73.047h.255.003c330.812 0 600.109-269.219 600.25-600.055.055-160.343-62.328-311.108-175.649-424.53zm-424.601 923.242h-.195c-89.539-.047-177.344-24.086-253.93-69.531l-18.227-10.805-188.828 49.508 50.414-184.039-11.875-18.867c-49.945-79.414-76.312-171.188-76.273-265.422.109-274.992 223.906-498.711 499.102-498.711 133.266.055 258.516 52 352.719 146.266 94.195 94.266 146.031 219.578 145.992 352.852-.118 274.999-223.923 498.749-498.899 498.749z">
                  </path>
              </svg>
          </a>
      </div>
    </div>

    
</footer>

  