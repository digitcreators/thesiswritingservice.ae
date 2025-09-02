<!Doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
  <title>@yield('title')</title>
  <meta name="description" content="@yield('description')"/>
    @if(View::hasSection('noindex'))
        <meta name="robots" content="noindex, nofollow">
    @else
        <meta name="robots" content="index, follow">
    @endif
  <link rel="shortcut icon" href="{{ asset('favicon.webp')}}" type="image/x-icon">
  <meta name="keywords" content="@yield('meta_keywords', '')">
  {{-- Canonical --}}
  <link rel="canonical" href="@yield('canonical', '')"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  
    {{-- preload --}}
    <link rel="preload" as="image" href="https://thesiswritingservices.ae/public/images/home-img-banner.webp" type="image/webp">
    <link rel="preload" as="image" href="https://thesiswritingservices.ae/public/images/reviews-rating.webp" type="image/webp">
    <link rel="preload" as="image" href="https://thesiswritingservices.ae/public/images/reviewsBank.webp" type="image/webp">
    <link rel="preload" as="image" href="https://thesiswritingservices.ae/public/images/logo-2.webp" type="image/webp">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-PNGR4Q26');</script>
    <!-- End Google Tag Manager -->

    <meta name="DC.title" content="@yield('title', '')" />
    <meta name="geo.region" content="AE" />
    <meta name="geo.position" content="24.000249;53.999483" />
    <meta name="ICBM" content="24.000249, 53.999483" />
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "WebSite",
      "name": "@yield('title', '')",
      "url": "@yield('canonical')",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "{search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    
    @yield('schema-script')
    
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/", 
      "@type": "Product", 
      "name": "@yield('title', '')",
      "image": "@yield('heroImage')",
      "description": "@yield('description')",
      "brand": {
        "@type": "Brand",
        "name": "Thesis Writing Services UAE"
      },
      "offers": {
        "@type": "Offer",
        "url": "@yield('canonical')",
        "priceCurrency": "AED",
        "price": "25",
        "availability": "https://schema.org/InStock",
        "itemCondition": "https://schema.org/NewCondition"
      },
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "ratingCount": "99741"
      }
    }
    </script>

  <!-- Bootstrap CSS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  
  <script>
    // Asynchronously load Bootstrap CSS
    var fontAwesomeLink = document.createElement('link');
    fontAwesomeLink.rel = 'stylesheet';
    fontAwesomeLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css';
    document.head.appendChild(fontAwesomeLink);
    
    var fontLink = document.createElement('link'); 
    fontLink.rel = 'stylesheet'; 
    fontLink.href = 'https://fonts.googleapis.com/css?family=Open+Sans:300,400,700'; 
    document.head.appendChild(fontLink);

    var intlTelInputLink = document.createElement('link');
    intlTelInputLink.rel = 'stylesheet';
    intlTelInputLink.href = 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css';
    document.head.appendChild(intlTelInputLink);
    
    var bootstrapLink = document.createElement('link');
    bootstrapLink.rel = 'stylesheet';
    bootstrapLink.href = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    document.head.appendChild(bootstrapLink);


    </script>
  
  <!-- Style -->
  <link rel="stylesheet" href="{{ asset('fonts/icomoon/style.css')}}">
  <script async src="https://www.google.com/recaptcha/api.js"></script>

  <link rel="stylesheet" href="{{ asset('css/styles9.css') }}">
  <link rel="stylesheet" href="{{ asset('css/app5.css') }}">
    <style>
        
       /* Portrait orientation */
        @media  only screen and (min-width: 744px) and (max-width: 834px) and (orientation: portrait) {
            .home-banner {
                padding-top: 40px;
                padding-bottom: 20px !important;
            }
            
        }
        @media only screen and (min-width: 600px) and (max-width: 1024px) {
            .professional-box .team-box ul {
                justify-content: center;
                display: flex;
                text-align: center;
            }
            .free-feature .feature-box {
                height: 150px;
            }
            .form1 {
                width: 300px;
            }
            .home-banner {
                padding-top: 40px;
                padding-bottom: 10px;
            }
            .image-wrapper-services {
                transform: scale(1.4) translate(60px, 16px);
            }
        }
    /*.sec-bg{*/
    /*    background: var(--color-primary);*/
    /*}*/
    
        .btn-shine {
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        white-space: nowrap;
        }
        .btn-shine:hover {
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: linear-gradient(to right, #2c6861 0%, #88bddf 10% 10%, #2c6861 20%);
        background-size: 200%;
        background-position: 0;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: 3s infinite linear;
        animation-fill-mode: forwards;
        font-weight: 600;
        font-size: 16px;
        text-decoration: none;
        white-space: nowrap;
        animation: shine 1.9s linear infinite;
        }
        @keyframes shine{
        0% {
        background-position: 0;
        }
        
        60% {
        background-position: 180px;
        }
        
        100% {
        background-position: 180px;
        }
        }
@media (max-width: 767.98px) {
  .image-wrapper {
    transform: scale(1.3) translate(0px, 36px);
  }
  .banner-sec{
      margin-bottom: 5rem !important;
  }
}
.banner-sec{
    background:linear-gradient(309deg, rgb(237 131 47 / 0%), rgb(44 104 97)), url(public/images/banner-sec.webp) ;
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center;;
}
@media (min-width: 1024px) {
    .lg\:px-0 {
        padding-left: 0px !important;
        padding-right: 0px !important;
    }
}
    </style>
</head>
<body>
   
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PNGR4Q26"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <a href="#main-wrapper" id="backto-top" class="back-to-top" aria-label="Back to top" style="display: flex;">
    <i class="fa fa-arrow-up fa-3x" aria-hidden="true"></i>
    </a>

    @include('partials.header')
    @yield('content')
    @include('partials.footer')
    @yield('scripts')
    <script>
        // slide 1
        let slideIndex = 1;
        showSlides(slideIndex);

        function currentSlide(n) {
        showSlides(slideIndex = n);
        }

        function showSlides(n) {
            let i;
            let slides = document.getElementsByClassName("mySlides");
            let dots = document.getElementsByClassName("dot");
            if (n > slides.length) {
                slideIndex = 1
            }
            if (n < 1) {
                slideIndex = slides.length
            }
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" activeOne", "");
            }
            slides[slideIndex - 1].style.display = "block";
            dots[slideIndex - 1].className += " activeOne";
        }

        // slide 2
        slideIndex = 1;
        showSlidesTwo(slideIndex);

        function currentSlideTwo(n) {
        showSlidesTwo(slideIndex = n);
        }

        function showSlidesTwo(n) {
            let i;
            let slides = document.getElementsByClassName("mySlidesTwo");
            let dots = document.getElementsByClassName("dotTwo");
            if (n > slides.length) {
                slideIndex = 1
            }
            if (n < 1) {
                slideIndex = slides.length
            }
            for (i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }
            for (i = 0; i < dots.length; i++) {
                dots[i].className = dots[i].className.replace(" activeOne", "");
            }
            slides[slideIndex - 1].style.display = "block";
            dots[slideIndex - 1].className += " activeOne";
        }
    </script>
    <script src="{{ asset('js/jquery-3.3.1.min.js')}}"></script>
    <script src="{{ asset('js/popper.min.js')}}"></script>
    <script src="{{ asset('js/bootstrap.min.js')}}"></script>
    <script src="{{ asset('js/jquery.sticky.js')}}"></script>
    <script src="{{ asset('js/main.js')}}"></script>
    <script>
        // for Scroller
        document.addEventListener("DOMContentLoaded", function() {
            var offset = 2000;
            var backToTop = document.getElementById('backto-top');
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > offset) {
                    backToTop.style.display = 'flex';
                } else {
                    backToTop.style.display = 'none';
                }
            });
            backToTop.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({top: 0, behavior: 'smooth'});
            });
        });
    </script>
        
    <script>
    document.querySelectorAll('.step-link').forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const step = this.getAttribute('data-step');

            // Remove active class from all
            document.querySelectorAll('.step-link').forEach(l => {
                l.querySelector('.bg-steps').classList.remove('active-step');
            });

            // Add active class to clicked one
            this.querySelector('.bg-steps').classList.add('active-step');

            // Hide all images
            document.querySelectorAll('.step-image').forEach(img => {
                img.parentElement.style.display = 'none';
            });

            // Show matching image
            const activeImage = document.querySelector(`#image-${step}`);
            if (activeImage) {
                activeImage.parentElement.style.display = 'block';
            }
        });
    });
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {
    const items = document.querySelectorAll(".testimonial-item");
    let currentIndex = 0;

    const showItem = (index) => {
      items.forEach((item, i) => {
        item.classList.toggle("active", i === index);
      });
    };

    document.getElementById("nextBtn").addEventListener("click", () => {
      currentIndex = (currentIndex + 1) % items.length;
      showItem(currentIndex);
    });

    document.getElementById("prevBtn").addEventListener("click", () => {
      currentIndex = (currentIndex - 1 + items.length) % items.length;
      showItem(currentIndex);
    });

    // Show the first testimonial
    showItem(currentIndex);
  });
</script>

     {{-- intl Tel Input JS --}}
     <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
     
        @yield('script')
        
        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
        var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
        s1.async=true;
        s1.src='https://embed.tawk.to/6894b16e171f1719311ebf29/1j22da61b';
        s1.charset='UTF-8';
        s1.setAttribute('crossorigin','*');
        s0.parentNode.insertBefore(s1,s0);
        })();
        </script>
        <!--End of Tawk.to Script-->
</body>
</html>