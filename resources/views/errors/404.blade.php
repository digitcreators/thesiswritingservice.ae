@extends('layouts.web')

@section('title', 'Woops! 404 Not Found')
@section('description', '')

@section('canonical', config('app.url'))

@section('content')

    <section class="container mx-auto mt-20 mb-10 px-4 py-20">
        <div class="my-10">
            <h1 class="text-[#8f0739] text-7xl md:text-9xl text-center font-black">
                4 <span class="text-primary ">0</span> 4
            </h1>
            <p class="text-[#8f0739] text-xl text-center font-black">
                Page <span class="text-primary">Not</span> Found
            </p>
        </div>

        <div class="text-center mt-4">
            <a href="{{route('home')}}" class="btn bg-darkblue px-3 mobile-width max-w-xs md:w-auto">
                Back to Home
            </a>
        </div>
    </section>

@endsection
