@extends('layouts.web')
@section('title', 'About Thesis Writing Services UAE – Quality You Can Trust')
@section('description', 'Learn more about Thesis Writing Services, your trusted partner in academic writing. Discover our professional services and vision for your academic success!')
@section('canonical', config('app.url') . Request::path())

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
    .lg\:px-5 {
        padding-left: 1.25rem !important;
        padding-right: 1.25rem !important;
    }
}
</style>

<section>
    <div class="container-fluid py-5 px-3 lg:px-5">
        <div class="content-wrapper">
            <h1 style="color: var(--color-primary);" class="text-3xl font-bold mb-4 text-center">
                About Us
            </h1>
            <p class="mb-4 fw-normal">
                Thesiswritingservices.ae always feel great working on your tiring and complicated assignments. We aim to provide quality assignments that will create a win-win situation for our customers. We cover almost all the subjects required in your thesis.
           </p>

            <p class="mb-4 fw-normal">We have a team of expert writers who ensure quality work with 0% plagiarism. You might be dealing with a hard thesis topic or might have a short deadline; we will assist you in any case. Therefore, your university assignments will no more be a burden on you, as we can manage it well.
            </p>
            <p class="mb-4 fw-normal">
               Our customer service helps you even after submitting your assignments. We ensure that all your revisions or any other requirements are dealt with responsibly even after submission. Moreover, we guarantee the best customer service team for you. Hence, no matter whatever the reason is, you have to contact us for your thesis and journal papers.
                        </p>
           
        </div><!--.content-wrapper-->
    </div>
</section>


@endsection