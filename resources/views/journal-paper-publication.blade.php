@extends('layouts.web')
@section('title', 'Professional Journal Paper Publication Service in UAE')
@section('description', 'Get your research work accepted in high-indexed journals with our journal paper publication service. We ensure accurate formatting and submission support.')
@section('meta_keywords', 'Journal Paper Publication Service')
@section('canonical', config('app.url') . Request::path())
@section('heroImage', 'https://thesiswritingservices.ae/public/images/service-2-banner.webp')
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
    <section class="home-banner text-center text-lg-start">
        <div class="container px-0">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 col-12 px-4">
                    <h1 class="text-4xl fw-semibold text-light mb-2"><span class="text-black">Journal Paper Publication Service That Meets </span><span style="color:#336d67;text-shadow: 3px 2px 5px #f8f9fa;">Indexing Standards
                    </h1>
                    <p class="font-weight-bold mb-2 main-para fw-normal">Our journal paper publication service has helped many researchers and students get their work published in reputable academic journals. We have guided authors through the intricacies of submission for 15+ years. At ThesisWritingServices.ae, we will make sure your research makes a meaningful impact in the academic world.</p>
                         <div class="mt-4 d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-lg-start gap-3">
                        <a href="{{ route('order') }}" class="button2">
                          Publish My Journal Paper!
                        </a>
                        <a href="javascript:void(Tawk_API.toggle())" class="live-btn">
                            Live Chat
                        </a>
                    </div>
                    
                </div>
               <div class="col-lg-6 col-12 px-4 text-center">
                    <div class="image-wrapper">
                        <img src="{{ asset('images/service-2-banner.webp') }}" class="img-fluid dem lazyloaded"
                            alt="Journal Paper Publication" title="Journal Paper Publication" loading="lazy" width="285"
                            height="330">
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
        <img src="{{asset('images/2sec-jps.webp')}}" class="img-fluid rounded shadow mt-3 lg:mt-0" alt="Best Journal Publication" title="Best Journal Publication">
      </div>

      <!-- Content Column -->
      <div class="col-lg-6 pt-4 pt-lg-0 order-1 order-lg-2">
        <div class="mb-3">
          <h2 class="h4 fw-bold text-3xl text-black">Your Research Deserves the <span style="color:#336d67;">Best Journal Publication Support</h2>
        </div>
        <p>
         Getting a journal article accepted and published is not a piece of cake. If you are struggling with the same problem, you should go for our Journal Paper Publishing Services in UAE. Every publication has a distinct approach and rigorous submission guidelines, which we are aware of. You don't have to waste time understanding those requirements. We jump in and take care of all the specifics. We guarantee that your paper conveys your ideas, adheres to the proper scholarly tone, and is perfectly aligned with the publication's requirements.
        </p>
        <p class="pt-3">
        Moreover, our team will assist you in addressing reviewer feedback and communicating with the editors on your behalf. They will assist you in revising and formatting your article and help you select the journal and submit it. Working with us, you will see your work accepted and published in top ISI paper publications. So, hire our journal publishing experts if you want your research to be read and recognized worldwide.
        </p>
        <a href="{{route('order')}}" class="btn btn-outline-primary mt-3">Get Journal Paper Publication Service</a>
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
        <h2 class="fw-bold mb-3 text-white">Need Journal Paper Publication Support? We’re Here to Make It Easy</h2>
        <p class="lead text-white">We take care of the details and ensure your work satisfies the standards of top-indexed journals.</p>
      </div>
      <!-- Button -->
      <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
        <a href="{{route('order')}}" class="button2">Get Started</a>
      </div>
    </div>
  </div>
  
@include('partials.cta-sec')

</section>

<section class="sec-bg overflow-hidden mb-4">
  <div class="lg:px-20">
    <div class="mx-3 mx-lg-5 px-3">
      <div class="row align-items-center gx-lg-5">
        
        <!-- Left Column: Text -->
        <div class="col-12 col-lg-6">
          <h2 class="text-primary mb-4 fw-bold fs-4">
            Work with Trusted Journal Publication Experts Today
          </h2>
          <p class="text-black">
           Our Journal Publication Service in UAE will help your research work be approved for publication in globally recognized journals. Our team is here to guide you at every stage of the process. We appreciate the dedication you have put into your paper. That is why we approach your paper with utmost respect and professionalism. Our team will assist you in fulfilling all the particular criteria. We manage everything, from formatting and referencing to contacting journal editors. We'll help you select a journal that suits your objectives, scope, and topic. If you need assistance in responding to reviewer feedback, we're here to help.
          </p>
          <p class="text-black mt-3">
            We aim to expedite the publishing process so you may concentrate on your work without additional strain. We have helped professionals, researchers, and students across various industries, including medical, engineering, computer science, and other domains. We offer consultation where you can speak to our experts. They will help you choose a suitable journal for your research, help you review the draft, and make sure it follows all technical requirements such as formatting and citation styles. Apart from that, you can also reach out to us if you need help with <a href="{{route('journal-paper-writing')}}" class="btn-shine text-black" target="_blank">journal paper writing</a> and <a href="{{route('phd-thesis-proofreading')}}" class="btn-shine text-black" target="_blank">PhD thesis proofreading</a>.
          </p>
        </div>

        <!-- Right Column: Image -->
        <div class="col-12 col-lg-6 text-center mt-4 mt-lg-0">
          <img src="{{asset('images/jp-sec1.webp')}}" 
               alt="Journal Publication Experts" 
               title="Journal Publication Experts" 
               class="img-fluid">
        </div>

      </div>
    </div>
  </div>
</section>

<section class="sec-bg overflow-hidden mb-4">
  <div class="lg:px-16">
    <div class="mx-3 mx-lg-5 px-3">
      <div class="row align-items-center gx-lg-5">
          
        <div class="order-last lg:order-first col-12 col-lg-6 text-center mt-4 mt-lg-0">
          <img src="{{asset('images/jp-sec2.webp')}}" 
               alt="Smart Journal Publication" 
               title="Smart Journal Publication" 
               class="img-fluid">
        </div>
        
        <div class="col-12 col-lg-6">
          <h2 class="text-primary mb-4 fw-bold fs-4">
            Smart Journal Publication Assistance for Faster Acceptance
          </h2>
          <p class="text-black">
            Publishing your journal paper might seem daunting. But no worries. Our Journal Paper Publication Service is designed to lead you through the whole process. We help you publish your paper in a journal that really matches your research goals and field. Whether it's Scopus, SCI, IEEE, or any other leading journal, we match your paper with the expected standards and guidelines. We manage everything: formatting, addressing responses to reviewer feedback, and contacting editors. We will also guide you carefully through any resubmissions or revisions your paper needs.
          </p>
          <p class="text-black mt-3">
            What distinguishes us? We keep you in control and provide you with updates throughout the process. Our straightforward, expert assistance will get you published in the journal you desire. If you need to publish your paper quickly, our team will assist you in getting it done promptly. In addition, you receive all of this without costing you a fortune, and there are no hidden charges whatsoever. We are here to make the process smooth and easy, and help you successfully overcome the challenges of publication. Plus, we are just a message away if you need <a href="{{route('phd-writing-service')}}" class="btn-shine text-black" target="_blank">PhD writing service</a> and <a href="{{route('buy-thesis-online')}}" class="btn-shine text-black" target="_blank">‘buy thesis online’</a> service.
          </p>
        </div>

      </div>
    </div>
  </div>
</section>


@include('partials.writers')  


   <section class="section30 bg-light" id="ire-accordion-section">
  <div class="container">
    <div class="row align-items-end">

      <div class="faq-image col-lg-5 col-md-12 mb-3 mb-lg-0 lg:px-0 px-5">
        <h3 class="py-3 fw-bold pb-3 text-primary">Frequently Asked Questions</h3>
        <p class="text-black  text-sm">Do you have any questions on your mind? Check out our FAQs for quick and clear answers to help you understand everything about our journal publication process.</p>
        <img src="{{asset('images/Faq-3.webp')}}" alt="FAQ Image" title="FAQ Image" class="d-none d-md-block d-lg-block img-fluid" width="526" height="598">
      </div>

      <!-- FAQ Column (Right on Desktop) -->
      <div class="faq col-lg-7 col-md-12">
        <div id="accordion" style="padding: 30px;" class="faqs assignment">
         <div class="card mb-0 border-0">
              <div class="accortion-list">
                  <div class="card-header mt-0 collapsed align-items-center" data-toggle="collapse" href="#collapseOne"
                      aria-expanded="false">
                      <a class="card-title mb-0">How much does your journal paper publication service cost?</a>
                  </div>
                  <div id="collapseOne" class="card-body collapse" data-parent="#accordion"
                      style="">
                      <p class="faq-styling">It depends on the requirements, deadline, and the type of journal. However, we offer affordable packages to suit your budget and needs.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseTwo" aria-expanded="false"> 
                      <a class="card-title mb-0"> What is included in your journal paper publication service?</a></div>
                  <div id="collapseTwo" class="card-body collapse" data-parent="#accordion">
                      <p class="faq-styling">Our journal paper publication service includes formatting, journal selection, submission assistance, handling of reviewer feedback, and full publication support.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseThree" aria-expanded="false"> 
                      <a class="card-title mb-0">Do you guarantee publication in indexed journals like SCI, Scopus, or IEEE?</a></div>
                  <div id="collapseThree" class="card-body collapse" data-parent="#accordion">
                      <p class="faq-styling">We aim to submit your paper to indexed journals such as SCI, Scopus, or IEEE. However, the final publication depends on the journal’s review process.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseFour" aria-expanded="false"> 
                      <a class="card-title mb-0">Can you help me identify the right journal to publish my paper?</a></div>
                  <div id="collapseFour" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we will analyze your research and help you identify the most suitable journal for publishing your paper.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseFive" aria-expanded="false"> 
                      <a class="card-title mb-0"> Do you handle communication with journal editors and reviewers?</a></div>
                  <div id="collapseFive" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we handle professional communication with journal editors and reviewers by responding to reviewer feedback and coordinating with them.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseSix" aria-expanded="false">
                        <a class="card-title mb-0">Do you provide support for both national and international journal publications?</a></div>
                  <div id="collapseSix" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we provide support for both national and international journal publications, ensuring your paper adheres to the requirements and standards of your selected journal.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseSeven" aria-expanded="false"> 
                      <a class="card-title mb-0">Will you format the paper according to the journal's submission guidelines?</a></div>
                  <div id="collapseSeven" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we will format the paper according to the journal’s submission guidelines, including word count, layout structure, and referencing style.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseEight" aria-expanded="false"> 
                      <a class="card-title mb-0">Do you help with pre-submission peer review or quality checks?</a></div>
                  <div id="collapseEight" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we help with pre-submission peer review and quality checks so that your paper fulfills academic criteria and submission requirements.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseNine" aria-expanded="false"> 
                      <a class="card-title mb-0">What are the different types of journal publications?</a></div>
                  <div id="collapseNine" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">The different types of journal publications include review articles, case studies, original research, opinion pieces, etc.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseTen" aria-expanded="false"> 
                      <a class="card-title mb-0">How long does it take to publish a journal paper through your service?</a></div>
                  <div id="collapseTen" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">The timeframe depends on the journal and its review process, but we typically complete submission support in around 1-3 weeks.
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
