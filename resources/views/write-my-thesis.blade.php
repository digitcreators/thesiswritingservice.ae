@extends('layouts.web')
@section('title', 'Write My Thesis Service in Dubai for Master’s and PhD Students ')
@section('description', 'Get complete thesis support from our reliable Write My Thesis service in Dubai. We have subject-focused academic writers who produce academically sound work.')
@section('meta_keywords', 'Write My Thesis Service in Dubai')
@section('canonical', config('app.url') . Request::path())
@section('heroImage', 'https://thesiswritingservices.ae/public/images/jp-service-img.webp')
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
                    <h1 class="text-4xl fw-semibold text-light mb-2"><span class="text-black">Write My Thesis Service in Dubai </span><span style="color:#336d67;text-shadow: 3px 2px 5px #f8f9fa;"> That Saves Time and Delivers Quality
                    </h1>
                    <p class="font-weight-bold mb-2 main-para fw-normal">Over the past 15 years, ThesisWritingServices.ae has helped research scholars achieve academic excellence. We have written 100,000+ properly formatted, thoroughly researched papers. Because our crew comprises seasoned writers with diverse academic backgrounds, your thesis is written by someone who has subject expertise in your field. </p>
                         <div class="mt-4 d-flex flex-column flex-sm-row align-items-center justify-content-center justify-content-lg-start gap-3">
                        <a href="{{ route('order') }}" class="button2">
                           Write My Thesis Paper for Me!
                        </a>
                        <a href="javascript:void(Tawk_API.toggle())" class="live-btn">
                            Live Chat
                        </a>
                    </div>
                    
                </div>
                <div class="col-lg-6 col-12 px-4 text-center">
                    <div class="image-wrapper">
                        <img src="{{ asset('images/jp-service-img.webp') }}" class="img-fluid dem lazyloaded"
                            alt="Assignmentshelp" title="Assignmentshelp" loading="lazy" width="285"
                            height="388">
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
        <img src="{{asset('images/2sec-write-my.webp')}}" class="img-fluid rounded shadow mt-3 lg:mt-0" alt="Write My Thesis for Me" title="Write My Thesis for Me">
      </div>

      <!-- Content Column -->
      <div class="col-lg-6 pt-4 pt-lg-0 order-1 order-lg-2">
        <div class="mb-3">
          <h2 class="h4 fw-bold text-3xl text-black">Dubai Students Trust Us When They Say <br><span style="color:#336d67;">“Write My Thesis for Me” </h2>
        </div>
        <p>
          Let's face it: thesis writing goes above and beyond research. Pressure is at stake here, as deadlines are looming. But no worries, since ‘write my thesis UAE’ services are here to ease things for you. Our thesis writing service is not about taking shortcuts. It's about addressing the challenges that students encounter in research and writing. We are here with proper help and practical solutions, whether you're stuck in some chapter or even if you haven't started writing.
        </p>
        <p class="pt-3">
         Moreover, students from all backgrounds approach us, whether they belong to the social sciences, engineering, humanities, sciences, or any other field. We approach every paper with patience, honesty, and expertise. Every thesis is tailored to the standards of your institution, insightful, and free of plagiarism. Our writers are well-educated, holding advanced degrees such as MS, MPhil, and PhDs from leading institutions. They always deliver exceptional work that impresses professors and helps students get top grades in their academics.

        </p>
        <a href="{{route('order')}}" class="btn btn-outline-primary mt-3">Hire Expert Thesis Writer</a>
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
        <h2 class="fw-bold mb-3 text-white">Looking for Write My Thesis Services? You Just Found It</h2>
        <p class="lead text-white">Need help now? Just say, “Write my thesis paper” and we will get it done right.</p>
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
            Write My Thesis Paper Online Quickly and Stress-Free
          </h2>
          <p class="text-black">
           Writing a thesis is not a simple task. There is a lot of hard work that needs to be put in, including researching, writing, brainstorming, formatting, and so on. This consumes a significant amount of your time, and it may become really stressful if the deadlines are approaching fast. But now you don't have to worry about it anymore since ThesisWritingServices UAE is here to take all your thesis stress away. Struggling with topic selection? Our writers will guide you on that and help you select a research-worthy and interesting topic. Stuck in the literature review? No problem. We will help you with that as well.
          </p>
          <p class="text-black mt-3">
            Moreover, our credible writers will assist you in all aspects related to your thesis, whether it's citations you are confused about or you are not able to organize your work. They are well-versed in various citation styles, including the Harvard, APA, Chicago, and MLA styles. They always stick to your instructions and the academic criteria so that you score high grades in your thesis. In addition to that, you can also order other services on our platform, such as <a href="{{route('journal-paper-writing')}}" class="btn-shine text-black" target="_blank">journal paper writing</a> and <a href="{{route('journal-paper-publication')}}" class="btn-shine text-black" target="_blank">journal paper publication</a>.
          </p>
        </div>

        <!-- Right Column: Image -->
        <div class="col-12 col-lg-6 text-center mt-4 mt-lg-0">
          <img src="{{asset('images/write-my-sec1.webp')}}" 
               alt="Write My Thesis Paper Online" 
               title="Write My Thesis Paper Online" 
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
          <img src="{{asset('images/write-sec2.webp')}}" 
               alt=" Write a Thesis in UAE Service" 
               title=" Write a Thesis in UAE Service" 
               class="img-fluid">
        </div>
        
        <div class="col-12 col-lg-6">
          <h2 class="text-primary mb-4 fw-bold fs-4">
            Write a Thesis in UAE Service That Reclaims Your Confidence and Saves Time
          </h2>
          <p class="text-black">
            Thesis Writing Services is here to help you manage your academic path better, less stressed, and more manageable. At TWS UAE, we support pupils trying to balance their studies, jobs, and personal lives. We will help you whether you are stuck somewhere in between or haven't even started your thesis. We simplify the entire procedure, mentor, and assist. Are you struggling to write your methodology, analysis, or create a strong thesis statement? We have got it all covered. Every paper we produce is 100% plagiarism-free, engaging, and written with academic integrity.
          </p>
          <p class="text-black mt-3">
            Our seasoned academic writers work in close collaboration with you throughout the writing process. They conduct thorough research on your topic, understand your goals, and follow your academic requirements. Being highly qualified with advanced degrees in various fields, they can write on a wide range of topics, whether complex or simple. Additionally, if you would like us to edit your work, we are just a message away. Our team will be available 24/7 via chat, so you can reach out to them at any time. You can contact them for <a href="{{route('phd-thesis-proofreading')}}" class="btn-shine text-black" target="_blank">PhD thesis proofreading</a> and <a href="{{route('phd-writing-service')}}" class="btn-shine text-black" target="_blank">PhD writing services</a> as well. 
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
        <h3 class="py-3 fw-bold pb-3 lg:mt-5 text-primary">Frequently Asked Questions</h3>
        <p class="text-black  text-sm">Do you have any questions on your mind? Check out our FAQs for quick, clear answers to help you understand everything about our write my thesis Dubai services in just a few seconds.</p>
        <img src="{{asset('images/Faq-3.webp')}}" alt="FAQ Image" title="FAQ Image" class="d-none d-md-block d-lg-block img-fluid" width="526" height="598">
      </div>

      <!-- FAQ Column (Right on Desktop) -->
      <div class="faq col-lg-7 col-md-12">
        <div id="accordion" style="padding: 30px;" class="faqs assignment">
         <div class="card mb-0 border-0">
              <div class="accortion-list">
                  <div class="card-header mt-0 collapsed align-items-center" data-toggle="collapse" href="#collapseOne"
                      aria-expanded="false">
                      <a class="card-title mb-0">Can I pay someone to write my thesis?</a>
                  </div>
                  <div id="collapseOne" class="card-body collapse" data-parent="#accordion"
                      style="">
                      <p class="faq-styling">Yes, you can pay someone to write your thesis. Look for a reliable service that provides professionally written and plagiarism-free theses.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseTwo" aria-expanded="false"> 
                      <a class="card-title mb-0">Can I use ChatGPT to write my thesis?</a></div>
                  <div id="collapseTwo" class="card-body collapse" data-parent="#accordion">
                      <p class="faq-styling">Yes, you can use ChatGPT to generate ideas and outlines for your thesis. However, you must ensure that the work adheres to your academic guidelines.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseThree" aria-expanded="false"> 
                      <a class="card-title mb-0">Will my thesis be 100% original and plagiarism-free?</a></div>
                  <div id="collapseThree" class="card-body collapse" data-parent="#accordion">
                      <p class="faq-styling">Yes, our writers are subject experts and write everything from scratch after doing thorough research. They do not copy content and always deliver 100% plagiarism-free work.
                      </p>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseFour" aria-expanded="false"> 
                      <a class="card-title mb-0">How much time does it take to write a perfect thesis paper for me?</a></div>
                  <div id="collapseFour" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Well, it depends on the length, topic, and complexity of your thesis. However, we always deliver in the specified timeframe. 
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseFive" aria-expanded="false"> 
                      <a class="card-title mb-0">Can you write my thesis in a week?</a></div>
                  <div id="collapseFive" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">If you need your thesis in a week, we also accommodate urgent requests. Our writers are fast-paced and do not compromise on the quality of the work.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseSix" aria-expanded="false">
                        <a class="card-title mb-0">Can I communicate with the writer during the write my thesis service?</a></div>
                  <div id="collapseSix" class="collapse" data-parent="#accordion">
                      <div class="card-body">
                          <p class="faq-styling">Yes, you can communicate with the assigned writer during the writing process. Our team is available round the clock via chat for any kind of assistance.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseSeven" aria-expanded="false"> 
                      <a class="card-title mb-0">Can you write my thesis using a LaTeX template?</a></div>
                  <div id="collapseSeven" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, we can write your thesis using a LaTeX template. Share the template or structure, and we will format the content according to it.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseEight" aria-expanded="false"> 
                      <a class="card-title mb-0">Can I dedicate my thesis to someone?</a></div>
                  <div id="collapseEight" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">Yes, you can dedicate your thesis to someone. Students often write a dedication page to thank any family member, friend, or mentor who supported them in their thesis.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseNine" aria-expanded="false"> 
                      <a class="card-title mb-0">How do I write my thesis statement?</a></div>
                  <div id="collapseNine" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">To write your thesis statement, you need to write about the main idea in one or two brief sentences.
                          </p>
                      </div>
                  </div>
              </div>
              <div class="accortion-list">
                  <div class="card-header collapsed align-items-center" data-toggle="collapse" data-parent="#accordion"
                      href="#collapseTen" aria-expanded="false"> 
                      <a class="card-title mb-0">Can I use a citation in my thesis statement?</a></div>
                  <div id="collapseTen" class="collapse" data-parent="#accordion" style="">
                      <div class="card-body">
                          <p class="faq-styling">No, you should not use a citation in your thesis statement.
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
