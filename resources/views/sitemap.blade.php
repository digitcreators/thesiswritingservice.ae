@extends('layouts.web')
@section('title', 'Thesis Writing Services UAE Sitemap - Navigate Our Services')
@section('description', 'Navigate Thesis Writing Service UAE with ease. Our sitemap helps you quickly find the services and pages you need for a smooth and efficient user experience.')
@section('canonical', config('app.url') . Request::path())
@section('content')

<style>
    @media (min-width: 1024px) {
    .lg\:px-20 {
        padding-left: 5rem !important;
        padding-right: 5rem !important;
    }
}
</style>
    <section class="container-fluid aa my-10 lg:px-20 px-4">
    <h1 style="color: var(--color-primary);" class="text-3xl font-bold my-4 text-center">
        Sitemap
    </h1>
        <div class="bg-primary-one-dark dark:bg-primary-one rounded">
            <h1 class="text-white text-2xl font-semibold p-3 sm:text-left">
                Our Company
            </h1>
        </div>

        <div class="row mx-2 my-4">
            <ul class="row my-6 sitemap-ul">
                <li class="col-lg-3">
                    <a href="{{ url('/') }}">
                        Home
                    </a>
                </li>
                <li class="col-lg-3">
                    <a href="{{ route('about-us') }}">
                        About Us
                    </a>
                </li>
                
                <li class="col-lg-3">
                    <a href="{{ route('contact-us') }}">
                        Contact Us
                    </a>
                </li>
                <li class="col-lg-3">
                    <a href="{{ route('reviews') }}">
                        Reviews
                    </a>
                </li>
                <li class="col-lg-3">
                    <a href="{{ route('order') }}">
                        Order Now
                    </a>
                </li>
                <li class="col-lg-3">
                    <a href="{{ route('blogs') }}">
                        Blogs
                    </a>
                </li>
            </ul>
        </div>

        <div class="bg-primary-one-dark dark:bg-primary-one rounded">
            <h1 class="text-white text-2xl font-semibold p-3  sm:text-left">
                Our Legal Policies
            </h1>
        </div>

        <div class="row mx-2 my-4">
            <ul class="row my-6 sitemap-ul">
                <li class="col-lg-3">
                    <a href="{{ route('privacy-policy') }}">
                        Privacy Policy
                    </a>
                </li>
                <li class="col-lg-3">
                    <a href="{{ route('terms-and-conditions') }}">
                        Terms & Conditions
                    </a>
                </li>
            </ul>
        </div>

        <div class="bg-primary-one-dark dark:bg-primary-one rounded">
            <h1 class="text-white text-2xl font-semibold p-3  sm:text-left">
                Our Services
            </h1>
        </div>
        <div class="row mx-2 my-4">
            <ul class="row my-6 sitemap-ul">
                <li class="col-lg-3"><a href="{{ route('write-my-thesis') }}">Write My Thesis</a></li>
                <li class="col-lg-3"><a href="{{ route('buy-thesis-online') }}">Buy Thesis Online</a></li>
                <li class="col-lg-3"><a href="{{ route('phd-writing-service') }}">PhD Writing Service</a></li>
                <li class="col-lg-3"><a href="{{ route('phd-thesis-proofreading') }}">PhD Thesis Proofreading</a></li>
                <li class="col-lg-3"><a href="{{ route('journal-paper-writing') }}">Journal Paper Writing</a></li>
                <li class="col-lg-3"><a href="{{ route('journal-paper-publication') }}">Journal Paper Publication</a></li>
            </ul>
        </div>

    </section>




@endsection