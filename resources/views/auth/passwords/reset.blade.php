@extends('layouts.web')
@section('content')
    <div class="container mx-auto lg:px-4 py-6">
        <div class="flex flex-col space-y-4 my-2 md:my-0 lg:flex-row lg:mx-4">
            
            <div class="panel w-full sm:w-[70%] lg:w-[40%] xl:w-[35%] mx-auto ">
                <form action="{{ route('password.update') }}" method="POST"
                    class="form-styling border-4 border-color-secondry shadow-md rounded-lg px-4 pt-2 pb-6 flex flex-col md:ml-auto w-full space-y-2 ">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="py-2 bg-[#192e49] rounded">
                        <p class="text-2xl text-center text-white font-semibold">
                            Reset Password 
                        </p>
                    </div>

                    <div class="mb-2 pt-2">
                        <input id="email" type="email" placeholder="{{ trans('Email') }}"
                            class="border-secondary form-control  @error('email') is-invalid @enderror" name="email"
                            value="{{ $email ?? old('email') }}" required autocomplete="email" readonly autofocus>
                        @error('email')
                            <span class="text-red-500" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <input id="password" type="password" placeholder="{{ trans('Password') }}"
                            class="border-secondary form-control @error('password') is-invalid @enderror" name="password" required
                            autocomplete="new-password">
                        @error('password')
                            <span class="text-red-500" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-2">
                        <input id="password-confirm" type="password" placeholder="{{ trans('Confirm Password') }}"
                            class="border-secondary form-control" name="password_confirmation" required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn-primary btn-block btn-flat w-full">
                        {{ __('Reset Password') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection