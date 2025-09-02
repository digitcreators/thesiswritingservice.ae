

@extends('layouts.web')

@section('title', 'Password Reset')
@section('description', '')
@section('canonical', config('app.url') . Request::path())
@section('noindex')
    {{-- This section is used to trigger the noindex meta tag in the layout --}}
@endsection
@section('content')
    <div class="container mx-auto lg:px-4 px-3 py-6">
        <div class="flex flex-col space-y-4   my-2 md:my-0 lg:flex-row lg:mx-4">
            <div class="panel w-full lg:w-[40%] xl:w-[35%] mx-auto ">
               <div class="reset-setting my-auto lg:mt-32">
                    @if (session('status'))
                        <div class="bg-green-500 text-white py-2 text-center my-4 font-bold rounded-lg" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                <form action="{{ route('password.email') }}" method="POST" class="form-styling border-3 border-color-secondry shadow-md rounded-lg px-4 pt-2 pb-6 flex flex-col md:ml-auto w-full space-y-2 my-auto ">
                    @csrf
                    <div class="py-2 bg-[#192e49] rounded">
                        <p class="text-2xl text-center text-white font-semibold">
                            Send Password Reset Link
                        </p>
                    </div>
                    <div class="mb-2 mt-3">
                        <input id="email" type="email"
                            class="border border-secondary form-control py-2 @error('email') error-field @enderror" required
                            autocomplete="email" autofocus placeholder="Email" name="email"
                            value="{{ old('email', null) }}">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong class="text-red-400">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                   
                    <button type="submit" class="w-full btn-primary btn-block btn-flat">
                        <i class="fa fa-refresh" ></i>
                        {{ trans('Reset Password') }}
                    </button>

                  
                </form>
               </div>
               
            </div>
        </div>
    </div>
@endsection


