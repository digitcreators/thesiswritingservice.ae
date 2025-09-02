@extends('layouts.web')
@section('title', 'Thesis Writing Services Reviews - See Our Clients Feedback')
@section('description', "Check out our clients' reviews to understand why Thesis Writing Services is trusted by UAE's Students. See how we have helped students to achieve success.")
@section('canonical', config('app.url') . Request::path())
@section('content')

<style>
    @media (min-width: 1024px) {
    .lg\:px-10 {
        padding-left: 2.5rem !important;
        padding-right: 2.5rem !important;
    }
}
</style>

<div class="my-10 aa">
    <div class="row lg:px-10 px-3 py-5">
    <h1 style="color: #182E47;" class="text-3xl font-bold mb-4 text-center">Reviews</h1>
        @php
    $reviews = [
        [
            'name' => '~ Hassan',
            'stars' => 5,
            'message' => 'I was stuck on my literature review, and it was really stressing me out. But the team nailed it. They conducted thorough research and structured it effectively. Amazing services!',
        ],
        [
            'name' => '~ Dania',
            'stars' => 5,
            'message' => 'I never knew writing a thesis would be so time-consuming and hectic. Luckily, I came across Thesis Writing Services UAE, which guided me very well on the topic. Kudos to the team!',
        ],
        [
            'name' => '~ Zain',
            'stars' => 5,
            'message' => 'I was initially hesitant to seek professional help, as I was unsure if they were reliable. However, the team proved to be very professional, responsive, and efficient. Couldn\'t have asked for better support.',
        ],
        [
            'name' => '~ Rida',
            'stars' => 5,
            'message' => 'I was concerned about plagiarism while ordering from here. But they handled it perfectly with solid writing and 100% original work. I am truly impressed by their hard work and dedication.',
        ],
        [
            'name' => '~ Adeel',
            'stars' => 5,
            'message' => 'There was only a week left to submit my thesis. The team did a great job and handled the pressure well. They also helped me refine my research questions. It was a great experience!',
        ],
        [
            'name' => '~ Rabia',
            'stars' => 5,
            'message' => 'My research topic was quite complex and required extensive research, but I did not have enough time to work on it. The writer worked with me one-on-one and helped me understand my topic.',
        ],
        [
            'name' => '~ Usman',
            'stars' => 5,
            'message' => 'They don’t just write for you but genuinely support you in the whole writing process. The writer made sure everything flowed smoothly and checked if it was in line with the academic guidelines.',
        ],
        [
            'name' => '~ Mehak',
            'stars' => 5,
            'message' => 'They are affordable, quick, and very professional. They wrote a well-structured and engaging thesis and also revised my work before the deadline. I am really satisfied with the results.',
        ],
    ];
@endphp

        @foreach ($reviews as $review)
            <div class="review-1 col-lg-4 py-3">
                <div class="review-styling" data-wow-delay=".1s" >
                    <div class=" min-h-[13rem]">
                        <div class="">
                            <ul class="flex text-center ps-0">
                                @for ($i = 0; $i < 5; $i++)
                                    <li class="d-inline">
                                        <img class="mx-auto h-5" src="{{ asset('images/star.png') }}" alt="Rating star">
                                    </li>
                                @endfor
                            </ul>
                        </div>
                        <p class="fw-normal ">
                            {{ $review['message'] }}
                        </p>
                    </div>
                    <div class="d-flex text-center">
                        <div class="">
                            <img class="mx-auto my-1" src="{{ asset('images/user.png') }}" style="width: 60px;" class="rounded-circle" alt="image">
                        </div>
                        <div class="review-name">
                            <h5 class="py-3 px-2">
                                {{ $review['name'] }}
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>



@endsection