@extends('layouts.web')
@section('title', 'Expert Thesis Writing Service in Dubai for MBA & PhD Students')
@section('description', 'Need a thesis writing service in Dubai? Our real academic experts deliver custom-written, AI-free content on time. Get reliable, original help for success.')
@section('meta_keywords', 'Thesis Writing Service in Dubai')
@section('canonical', config('app.url'))
@section('heroImage', 'https://thesiswritingservices.ae/public/images/home-img-banner.webp')

@section('schema-script')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "@yield('title')",
  "url": "@yield('canonical')",
  "logo": "https://thesiswritingservices.ae/public/images/logo-2.webp",
  "sameAs": [
    "https://www.facebook.com/thesiswritingservices.ae/",
    "https://www.instagram.com/thesiswritingservices.ae/"
  ]
}
</script>

@endsection

@section('content')

<style>
    @media (min-width: 1024px) {
    .lg\:order-first {
        order: -9999 !important;
    }
}
.order-last {
    order: 9999;
}

</style>
<div class="home-page">
    <section class="home-banner text-center text-lg-start py-5">
    <div class="container px-0">
        <div class="row align-items-center g-4"> <!-- Added g-4 for spacing -->
            <!-- Left Column (Text Content) -->
            <div class="col-lg-6 col-12 px-4">
                <h1 class="text-4xl fw-semibold text-light mb-2">
                    <span class="text-black">Get Moving with Our Expert</span>
                    <span style="color:#336d67;text-shadow: 3px 2px 5px #f8f9fa;"> Thesis Writing Service in Dubai</span>
                </h1>
                <p class="font-weight-bold mb-2 main-para fw-normal">
                    ThesisWritingServices.ae has been in the business for 15 years, supporting research students across the UAE. As a leading thesis writing service in Dubai, we have written over 100,000 papers that are carefully researched and properly formatted. Our writers are subject specialists with advanced degrees and years of academic writing experience.
                </p>
                <div class="mt-4 d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-lg-start gap-3">
                    <a href="{{ route('order') }}" class="button2">
                        Hire Thesis Helpers in UAE!
                    </a>
                    <a href="javascript:void(Tawk_API.toggle())" class="live-btn">
                        Live Chat
                    </a>
                </div>
            </div>

            <!-- Right Column (Image) -->
            <div class="col-lg-6 col-12 px-4 text-center">
                <div class="image-wrapper">
                    <img src="{{ asset('images/home-img-banner.webp') }}" class="img-fluid d-none d-md-inline-block d-lg-inline-block d-xl-inline-block"
                        alt="Thesis Writing Service" title="Thesis Writing Service" loading="eager" width="285" height="338">
                </div>
            </div>
        </div>
    </div>
</section>


@include('partials.stats')

<section id="about" class="about py-5 bg-light text-dark">
  <div class="container" data-aos="fade-up">
    <div class="row align-items-center">
      
      <!-- Image Column -->
      <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-left" data-aos-delay="100">
        <img src="{{asset('images/2sec-thesis.webp')}}" class="img-fluid rounded shadow mt-3 lg:mt-0" alt="Thesis Writing Help" title="Thesis Writing Help" loading="lazy">
      </div>

      <!-- Content Column -->
      <div class="col-lg-6 pt-4 pt-lg-0 order-1 order-lg-2">
        <div class="mb-3">
          <h2 class="h4 fw-bold text-3xl text-black">Clear the Confusion with Our Trusted <br><span style="color:#336d67;">Thesis Writing Help in Dubai</h2>
        </div>
        <p>
          You may be researching for months and feel unsure about how to begin writing your thesis. Many students face this problem. So, TWS UAE is here to ease things out for them. We have a highly qualified writing team that is equipped with extensive knowledge, expertise, and experience to work on your papers. They boast the highest qualifications, including MS, MPhil, and PhD degrees in various fields from top institutes. 
        </p>
        <p class="pt-3">
          Moreover, your thesis will be assigned to a subject matter expert who has deep knowledge in your area and consistently delivers informative and impactful papers that reflect a thorough understanding of the topic. It does not matter what academic level you are at, whether you are an undergraduate, a Master’s student or a PhD candidate, because our thesis writing help in Dubai is designed to handle all types of thesis. Our writers are skilled in working across a wide range of subjects and topics and always follow academic guidelines to meet your specific requirements. Multiple revisions are also available in case you are not fully satisfied with the work.

        </p>
        <a href="{{route('order')}}" class="btn btn-outline-primary mt-3">Get Thesis Writing Service</a>
      </div>

    </div>
  </div>
</section>

@include('partials.why-choose')  

@include('partials.reviews')  

@include('partials.steps')  

<!-- Hero Section -->
<section class="banner-sec position-relative text-white pt-4" style="margin-bottom: 8rem;">
  <div class="container">
    <div class="row align-items-center">
      <!-- Text content -->
      <div class="col-lg-8 mt-4">
        <h2 class="fw-bold mb-3 text-white">Lost in Thesis Stress?</h2>
        <p class="lead text-white">Let the experts take over and help you move forward with care and academic precision.</p>
      </div>
      <!-- Button -->
      <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
        <a href="{{route('order')}}" class="button2">Get Started</a>
      </div>
    </div>
  </div>
  
@include('partials.cta-sec')

</section>

<!-- Section 1 -->
<section class="sec-bg overflow-hidden mb-4">
  <div class="container px-3 px-lg-3">
    <div class="row align-items-center gx-lg-5">
      <!-- Left Column: Text -->
      <div class="col-12 col-lg-6">
        <h2 class="text-primary mb-4 fw-bold fs-4">
          No. 1 Thesis Writing Help in UAE That Makes Research Writing Easier
        </h2>
        <p class="text-black">
          Student life is not easy. There is constant stress from assignments, exams, presentations, and other academic responsibilities. Balancing all this with personal life is quite challenging. But no need to worry anymore. Our thesis writing help in UAE will help you manage things more effectively. We understand how hectic it can be for students to deal with fast-approaching deadlines throughout the entire semester. However, you won't have to worry about it at all now. Our writers are highly educated, speedy, and experienced. They always deliver well-researched papers way before the deadline, so that you can check and request changes.
        </p>
        <p class="text-black mt-3">
          Furthermore, it doesn't matter how complex your topic is; they have been handling all types of theses for years and know well how to approach it. They know how to structure arguments well and produce custom-written work to help you meet your academic goals. Plus, our thesis writing services are fully confidential, and students have been using our platform for years. They do not reveal any kind of information to anyone. Your personal information and details about your project are safe with us. Your privacy matters, and we take it seriously at all times.
        </p>
      </div>

      <!-- Right Column: Image -->
      <div class="col-12 col-lg-6 text-center mt-4 mt-lg-0">
        <img src="{{asset('images/home-sec1.webp')}}" 
             alt="No. 1 Thesis Writing Help in UAE" 
             title="No. 1 Thesis Writing Help in UAE" 
             loading="lazy"
             class="img-fluid">
      </div>
    </div>
  </div>
</section>

<!-- Section 2 -->
<section class="sec-bg overflow-hidden mb-4 pt-4">
  <div class="container px-3 px-lg-3">
    <div class="row align-items-center gx-lg-5">
      <!-- Left Column: Image -->
      <div class="col-12 col-lg-6 text-center mt-4 mt-lg-0 order-2 order-lg-1">
        <img src="{{asset('images/home-sec2.webp')}}" 
             alt="Affordable Thesis Writing Agency" 
             title="Affordable Thesis Writing Agency"
             loading="lazy"
             class="img-fluid">
      </div>

      <!-- Right Column: Text -->
      <div class="col-12 col-lg-6 order-1 order-lg-2">
        <h2 class="text-primary mb-4 fw-bold fs-4">
          Study Smart with an Affordable Thesis Writing Agency in UAE
        </h2>
        <p class="text-black">
          Are you seeking a thesis writing service that combines quality with affordability? Well, then you don't need to look any further. ThesisWritingServices is your go-to platform that delivers top-quality work at budget-friendly prices. Most of our writers have a background in research and have a deep understanding of academic guidelines. They always stick to your university's criteria and never compromise on the quality of work. If you are stuck in any section, like methodology, literature review, or analysis, they will guide you through it. You are the center of our service. Our writers pay full attention to what you have to say and how you want your work to be.
        </p>
        <p class="text-black mt-3">
          In addition to that, our skilful writers bring subject-specific knowledge to your papers. They can cater to a wide variety of subjects such as engineering, business, psychology, and social sciences. As a trusted thesis writing agency in UAE, we are committed to delivering high-quality academic support across all levels. We have no surprise charges—our pricing is transparent, and we offer affordable packages to suit your needs and budget. Whether you need help with one chapter or an entire thesis, you can rely on us for professional assistance at a price you can easily afford.
        </p>
      </div>
    </div>
  </div>
</section>


@include('partials.subjects')  

@include('partials.writers')  

<section class="section30 bg-light" id="ire-accordion-section">
  <div class="container">
    <div class="row align-items-end">

      <div class="faq-image col-lg-5 col-md-12 mb-3 mb-lg-0 lg:px-0 px-5">
        <h3 class="py-3 fw-bold pb-3 text-primary">Frequently Asked Questions</h3>
        <p class="text-black  text-sm">Do you have any questions on your mind? Check out our FAQs for quick, clear answers to help you understand everything about our thesis help in UAE in just a few seconds.</p>
        <img src="{{asset('images/Faq-3.webp')}}" alt="FAQ Image" title="FAQ Image" class="d-none d-md-block d-lg-block img-fluid" width="526" height="598" loading="lazy">
      </div>

      <!-- FAQ Column (Right on Desktop) -->
      <div class="faq col-lg-7 col-md-12">
        <div id="accordion" style="padding: 30px;" class="faqs assignment">
         <div class="card mb-0 border-0">
              <div class="accortion-list">
                  <div class="card-header mt-0 collapsed align-items-center" data-toggle="collapse" data-target="#collapseOne"
                      aria-expanded="false" aria-controls="collapseOne" role="button" tabindex="0">
                      <a class="card-title mb-0">What is included in your thesis writing service?</a>
                  </div>
                  <div id="collapseOne" class="card-body collapse" data-parent="#accordion"
                      style="">
                      <p class="faq-styling"> We offer comprehensive thesis writing services, including topic selection, literature review, methodology, analysis, findings, etc.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo" role="button" tabindex="0"> 
                      <a class="card-title mb-0">How much does your thesis writing service cost?</a></div>
                  <div id="collapseTwo" class="card-body collapse" data-parent="#accordion">
                      <p class="faq-styling">It depends on factors like deadline, academic level, and word count. However, we provide affordable pricing to suit your needs and budget.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Will my thesis be 100% original and plagiarism-free?</a></div>
                  <div id="collapseThree" class="card-body collapse" data-parent="#accordion">
                      <p class="faq-styling">Yes, our writers are subject experts and write everything from scratch after doing thorough research. They do not copy content and always deliver 100% plagiarism-free work.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Do you provide a plagiarism report with the completed thesis?</a></div>
                  <div id="collapseFour" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we provide a plagiarism report with the completed thesis to ensure its originality, giving you peace of mind.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive" role="button" tabindex="0"> 
                      <a class="card-title mb-0">How qualified are your thesis writers?</a></div>
                  <div id="collapseFive" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Our thesis writers have studied at the leading educational institutions and hold the highest qualifications, such as Master's and PhDs in various fields.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix" role="button" tabindex="0"> 
                        <a class="card-title mb-0">Can you write a thesis from scratch based on my topic and guidelines?</a></div>
                  <div id="collapseSix" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we can write a thesis from scratch based on your topic and guidelines. Our expert writers produce thoroughly researched and original work.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven" role="button" tabindex="0"> 
                      <a class="card-title mb-0">How long does it take to complete a full thesis through your thesis writing service?</a></div>
                  <div id="collapseSeven" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Well, it depends on the length, topic, and complexity of your thesis. However, we always deliver in the specified timeframe. If you need it early, we also accommodate urgent requests.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Do you help with topic selection and research proposal development?</a></div>
                  <div id="collapseEight" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we can guide you on topic selection by helping you choose a suitable topic as well as create a research proposal that follows your academic criteria.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Can I communicate with the writer during the writing process?</a></div>
                  <div id="collapseNine" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, you can communicate with the assigned writer during the writing process. Our team is available around the clock via chat for any kind of assistance.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Can you meet tight deadlines for urgent thesis writing requests?</a></div>
                  <div id="collapseTen" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we can meet tight deadlines, as our writers are fast-paced and never compromise on the quality of their work.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Do you offer free revisions after delivery?</a></div>
                  <div id="collapseEleven" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we offer unlimited free revisions after delivery until you are completely satisfied
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      data-target="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve" role="button" tabindex="0"> 
                      <a class="card-title mb-0">Is my personal information and research data kept confidential?</a></div>
                  <div id="collapseTwelve" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we have a stringent privacy policy that ensures that your personal information and research data are kept confidential and never shared with any third party.
                          </p>
                      </div>
                  </div>
              </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  function currentSlideTwo(index) {
    const slides = document.querySelectorAll('.testimonial-slide');
    slides.forEach((slide, i) => {
      if (i === index - 1) {
        slide.classList.remove('d-none');
        slide.classList.add('d-block');
      } else {
        slide.classList.remove('d-block');
        slide.classList.add('d-none');
      }
    });
  }
</script>
@endsection
