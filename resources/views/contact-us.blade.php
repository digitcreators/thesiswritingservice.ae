@extends('layouts.web')
@section('title', 'Thesis Writing Services - Contact Us for Professional Help')
@section('description', 'Have questions or need assistance? Contact Thesis Writing Services UAE now! Our friendly team is ready to provide expert support for all your thesis needs.')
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
        .social-icons a:hover svg {
            fill: white !important;
        }
        .social-icons a:hover {
        -radius: 5px;
            background-color: #2c6861;
            padding: 10px 9px;
        }
        .btn:focus-visible {
            color: #ffffff;
        -color: #2c6861;
        }
           button:disabled {
            background-color: #2c6861 !important;
            cursor: not-allowed !important;
            pointer-events: auto !important;
             opacity: 1.6 !important; 
             box-shadow: 2px 3px 5px 1px #1f1f1f;
        }
        .form-control{
            border: 2px solid var(--color-primary);
            box-shadow: 3px 3px 2px -1px var(--color-primary);
        }
        .form-control:focus{
            background: none !important;
            border: 2px solid var(--color-secondary);
            box-shadow: none !important;
        }

    </style>
    <section>
        <div class="container-fluid py-5">
            <div class="container lg:px-5">
                @if(session('error'))
                   <div class="mx-auto lg:mx-8 ">
                       <p class="text-red-500 text-base font-semibold">{{ session('error') }}</p>
                    </div>
                @elseif(session('success'))
                    <div id="success-alert" class="alert alert-success mx-28 text-center text-green-800 bg-green-100 py-2 px-2 font-bold">
                        {{ session('success') }}
                    </div>
                @endif
            
                <h1 class="text-3xl fw-bold flat-heading">Contact Us</h1>
                <p class="">Fill up the form, and get in touch with the support team, within moments.</p>
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="panel">
                            <div class="flat-body">
                                <form id="contact-form" class="w-100 mb-4" method="post"
                                    action="{{ route('contact.store') }}">
                                    @csrf
                                    <div id="error-bag"></div>
                                    <div class="row">
                                        <div class="col-md-6 py-2">
                                            <div class="form-group">
                                                <input type="text" name="name"
                                                    class="form-control submit-control @error('name') is-invalid @enderror"
                                                    id="" value="{{ old('name') }}" placeholder="Full Name"
                                                    pattern="^[A-Za-z -]+$" />
                                            </div>
                                            @error('name')
                                                <div class="text-red-500">{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 py-2">
                                            <div class="form-group">
                                                <input type="email" name="email"
                                                    class="form-control submit-control @error('email') is-invalid @enderror"
                                                    id="" value="{{ old('email') }}" placeholder="Email">
                                            </div>
                                            @error('email')
                                                <div class="text-red-500">{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                        <div class="col-md-6 py-2">
                                            <div class="form-group">
                                                <input id="phone" name="phone"
                                                    class="form-control @error('phone') is-invalid @enderror" type="tel"
                                                    value="{{ old('phone') }}" placeholder="Enter phone number"
                                                    oninput="this.value=this.value.replace(/[^0-9\+]/g,'');" />
                                                    <input type="hidden" name="phone" id="phone2" />
                                            </div>
                                            <p id="error-msg" class="hidden text-red-500"></p>
                                            @error('phone')
                                                <span class="text-red-500">{{ $message }}</span>
                                            @enderror
                                            <div id="valid-msg" class="hidden font-bold text-black items-center">
                                                <span class="text-primary-one text-xl pt-2 ">
                                                    <svg class="h-6" xmlns="http://www.w3.org/2000/svg"
                                                        viewBox="0 0 48 48" width="48px" height="48px">
                                                        <path fill="#C8E6C9"
                                                            d="M44,24c0,11.045-8.955,20-20,20S4,35.045,4,24S12.955,4,24,4S44,12.955,44,24z" />
                                                        <path fill="#4CAF50"
                                                            d="M34.586,14.586l-13.57,13.586l-5.602-5.586l-2.828,2.828l8.434,8.414l16.395-16.414L34.586,14.586z" />
                                                    </svg>
                                                </span>
                                                <span class="pt-2">
                                                    Valid Number
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6 py-2">
                                            <div class="form-group">
                                                <select
                                                    class="get-fare form-control mine-control @error('country') is-invalid @enderror"
                                                    data-value="{{ $data ?? '' ? $data->value : old('country') }}"
                                                    name="country">
                                                    <option selected disabled hidden>Select Country</option>
                                                    @foreach ($countries as $country)
                                                        <option value="{{ $country->code }}">{{ $country->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @error('country')
                                                <div class="text-red-500">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 py-2">
                                            <div class="form-group">
                                                <input type="text" name="subject"
                                                    class="form-control submit-control @error('subject') is-invalid @enderror"
                                                    value="{{ old('subject') }}" placeholder="Subject">
                                            </div>
                                            @error('subject')
                                                <div class="text-red-500">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 py-2">
                                            <div class="form-group clearfix">
                                                <textarea name="details" rows="4" placeholder="Type Details here..."
                                                    class="text-input detail form-control " maxlength="1000">{{ old('detail', '') }}</textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <!-- Google Recaptcha -->
                                            <div class="g-recaptcha mt-4" data-sitekey={{config('services.recaptcha.key')}}></div>
                                        </div>
                                        <div class="col-md-12 mb-4 mb-md-0 pt-2 pt-md-4 text-center .btn-new">
                                            <button role="button" id="submit" type="submit" disabled="disabled"
                                                class="cusrsor-not-allowed btn bg-darkblue case-upper mb-2 mb-lg-0 text-white px-5 py-2 ">
                                                Submit
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4 col-lg-4 col-xl-4 ">
                        <div class="row g-0 py-2 md:text-left lg:text-left text-center">
                            <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3">
                                <svg fill="none" height="50px" width="50px" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <path
                                            d="M15 5V9M15 9L19 9M15 9L21 3M18.5 21C9.93959 21 3 14.0604 3 5.5C3 5.11378 3.01413 4.73086 3.04189 4.35173C3.07375 3.91662 3.08968 3.69907 3.2037 3.50103C3.29814 3.33701 3.4655 3.18146 3.63598 3.09925C3.84181 3 4.08188 3 4.56201 3H7.37932C7.78308 3 7.98496 3 8.15802 3.06645C8.31089 3.12515 8.44701 3.22049 8.55442 3.3441C8.67601 3.48403 8.745 3.67376 8.88299 4.05321L10.0491 7.26005C10.2096 7.70153 10.2899 7.92227 10.2763 8.1317C10.2643 8.31637 10.2012 8.49408 10.0942 8.64506C9.97286 8.81628 9.77145 8.93713 9.36863 9.17882L8 10C9.2019 12.6489 11.3501 14.7999 14 16L14.8212 14.6314C15.0629 14.2285 15.1837 14.0271 15.3549 13.9058C15.5059 13.7988 15.6836 13.7357 15.8683 13.7237C16.0777 13.7101 16.2985 13.7904 16.74 13.9509L19.9468 15.117C20.3262 15.255 20.516 15.324 20.6559 15.4456C20.7795 15.553 20.8749 15.6891 20.9335 15.842C21 16.015 21 16.2169 21 16.6207V19.438C21 19.9181 21 20.1582 20.9007 20.364C20.8185 20.5345 20.663 20.7019 20.499 20.7963C20.3009 20.9103 20.0834 20.9262 19.6483 20.9581C19.2691 20.9859 18.8862 21 18.5 21Z"
                                            stroke="#2c6861" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                        </path>
                                    </g>
                                </svg>
                            </div>
                            <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8">
                                <span class="h5 d-block fw-bold mb-0">LET'S TALK</span>
                                <span class="c-text d-block">+971522505702</span>
                            </div>
                        </div>
                        <div class="row g-0 m-t-20 py-2 md:text-left lg:text-left text-center">
                            <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3">
                                <svg fill="#2c6861" height="50px" width="50px" version="1.1" id="Capa_1"
                                    xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    viewBox="0 0 75.294 75.294" xml:space="preserve">
                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                    <g id="SVGRepo_iconCarrier">
                                        <g>
                                            <path
                                                d="M66.097,12.089h-56.9C4.126,12.089,0,16.215,0,21.286v32.722c0,5.071,4.126,9.197,9.197,9.197h56.9 c5.071,0,9.197-4.126,9.197-9.197V21.287C75.295,16.215,71.169,12.089,66.097,12.089z M61.603,18.089L37.647,33.523L13.691,18.089 H61.603z M66.097,57.206h-56.9C7.434,57.206,6,55.771,6,54.009V21.457l29.796,19.16c0.04,0.025,0.083,0.042,0.124,0.065 c0.043,0.024,0.087,0.047,0.131,0.069c0.231,0.119,0.469,0.215,0.712,0.278c0.025,0.007,0.05,0.01,0.075,0.016 c0.267,0.063,0.537,0.102,0.807,0.102c0.001,0,0.002,0,0.002,0c0.002,0,0.003,0,0.004,0c0.27,0,0.54-0.038,0.807-0.102 c0.025-0.006,0.05-0.009,0.075-0.016c0.243-0.063,0.48-0.159,0.712-0.278c0.044-0.022,0.088-0.045,0.131-0.069 c0.041-0.023,0.084-0.04,0.124-0.065l29.796-19.16v32.551C69.295,55.771,67.86,57.206,66.097,57.206z">
                                            </path>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                            <div class="col-12 col-sm-12 col-md-8 col-lg-8 col-xl-8">
                                <span class="h5 d-block fw-bold mb-0">SEND US EMAIL</span>
                                <span class="c-text  d-block">info@thesiswritingservices.ae</span>
                            </div>
                        </div>
                        <hr>
                      
                        <div class="social-media text-center m-t-10"><span class="h5 font-bold">FIND US ON SOCIAL MEDIA</span>
                            <div class="social-icons text-center mt-3 space-x-3">
                                <a href="https://www.facebook.com/thesiswritingservices.ae/">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                        fill="#2c6861" viewBox="0 0 16 16">
                                        <path
                                            d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                    </svg>
                                </a>
                                
                                <a href="https://www.instagram.com/thesiswritingservices.ae/">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                        fill="#2c6861" viewBox="0 0 16 16">
                                        <path
                                            d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
             const phone = document.querySelector("#phone");
             var errorMsg = document.querySelector("#error-msg"),
                 validMsg = document.querySelector("#valid-msg");
             // here, the index maps to the error code returned from getValidationError - see readme
             var errorMap = [
                 "Invalid number",
                 "Invalid country code",
                 "Too short",
                 "Too long",
                 "Invalid number",
             ];
             // initialise plugin
             const phoneInput = window.intlTelInput(phone, {
                 preferredCountries: ["ae"],
                 separateDialCode: true,
                 dropdownContainer: document.body,
                 customPlaceholder: function(
                     selectedCountryPlaceholder,
                     selectedCountryData
                 ) {
                     return "e.g. " + selectedCountryPlaceholder;
                 },
                 initialCountry: "ae",
                 geoIpLookup: function(callback) {
                     $.get(
                         "https://ipinfo.io/103.244.175.33?token=1fb4fdd88d0fa0",
                         function() {},
                         "jsonp"
                     ).always(function(resp) {
                         var countryCode =
                             resp && resp.country ? resp.country : "ae";
                         // success(countryCode);
                         callback(countryCode);
                     });
                 },
                 utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
             });
            var submit = $("#contact-form").find(":submit");
            var reset = function() {
                 phone.classList.remove("error");
                 phone.classList.remove("error-field");
                 errorMsg.innerHTML = "";
                 errorMsg.classList.add("hidden");
                 validMsg.classList.add("hidden");
                 submit.attr("disabled", true);
                 submit.addClass("cusrsor-not-allowed");
            };
             // on blur: validate
            phone.addEventListener("blur", function() {
                reset();
                if (phone.value.trim()) {
                     if (phoneInput.isValidNumber()) {
                         validMsg.classList.remove("hidden");
                         submit.attr("disabled", false);
                     } else {
                         submit.attr("disabled", true);
                         phone.classList.add("error");
                         phone.classList.add("error-field");
                         var errorCode = phoneInput.getValidationError();
                         errorMsg.innerHTML = errorMap[errorCode];
                         errorMsg.classList.remove("hidden");
                     }
                }
            });
             // on keyup / change flag: reset
            phone.addEventListener("change", reset);
            phone.addEventListener("keyup", reset);
            $("#contact-form").submit(function() {
                 $("#contact-form").find(":submit").attr("disabled", true);
                 $("#submit").html("Submiting...");
                 const phoneNumber = phoneInput.getNumber();
                 $("#phone2").val(phoneNumber);
                 return true;
            });
        });
    </script>
@endsection