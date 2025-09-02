<style>
    .active-step h4{
        color: white;
    }
    .procedure-sec img{
        border: 2px solid #2c6861;
        box-shadow: 2px 4px 6px #2c6861;
        padding: 0.6rem;
    }
</style>
   <section class="procedure-sec py-5 px-3">
    <div class="container">

        <div class="text-center mb-5">
            <h3 class="h2 fw-semibold">
                Order Your  <span class="text-primary">Thesis in the UAE in 3 Simple Steps
            </h3>
        </div>

       <div class="row">
    <!-- Left Column: Steps -->
    <div class="col-lg-6">
        <div class="mb-4">
            <a class="text-decoration-none d-block mb-3 step-link" data-step="1" href="#">
                <div class="p-3 border rounded bg-steps active-step">
                    <span class=" badge bg-primary rounded-pill me-2">1</span>
                    <h4 class="d-inline text-lg fw-bold">Fill Out the Order Form</h4>
                    <p class="mt-2 mb-0 text-sm">Share your project requirements, including the topic, word count, deadline, and any other academic guidelines you would like us to follow. We will review your requirements and assign an expert who is the best fit for your task.</p>
                </div>
            </a>
            <a class="text-decoration-none d-block mb-3 step-link" data-step="2" href="#">
                <div class="p-3 border rounded bg-steps">
                    <span class="badge bg-primary rounded-pill me-2">2</span>
                    <h4 class="d-inline text-lg fw-bold">Track Your Progress</h4>
                    <p class="mt-2 mb-0 text-sm">A certified thesis writer from our team will start working on your paper. They stay in contact with you throughout the entire process to address your questions, alleviate your confusion, and listen to your feedback.</p>
                </div>
            </a>
            <a class="text-decoration-none d-block step-link" data-step="3" href="#">
                <div class="p-3 border rounded bg-steps">
                    <span class="badge bg-primary rounded-pill me-2">3</span>
                    <h4 class="d-inline text-lg fw-bold">Receive Your Work</h4>
                    <p class="mt-2 mb-0 text-sm">Your thesis will be delivered in the specified timeframe. You can ask for unlimited amendments if something doesn’t feel right. Our team will work on it immediately and deliver the final draft in no time.</p>
                </div>
            </a>
        </div>
        <div class="pt-3 pl-3">
        <a href="{{ route('order') }}" class="live-btn d-flex d-lg-inline-block justify-content-center justify-content-md-start">
            Place Order Now
        </a>

        </div>
    </div>
    <div class="col-lg-6 mt-4 mt-lg-0">
        <a data-step="1" href="{{route('order')}}" aria-label="Step 1">
            <img id="image-1" class="img-fluid rounded d-block mx-auto step-image" src="{{asset('images/order.webp')}}" alt="Place your order" title="Place your order" loading="lazy">
        </a>
        <a data-step="2" href="{{route('order')}}" aria-label="Step 2" style="display:none;">
            <img id="image-2" class="img-fluid rounded d-block mx-auto step-image" src="{{asset('images/admin.webp')}}" alt="Track Your Order’s" title="Track Your Order’s" loading="lazy">
        </a>
        <a data-step="3" href="{{route('order')}}" aria-label="Step 3" style="display:none;"> 
            <img id="image-3" class="img-fluid rounded d-block mx-auto step-image" src="{{asset('images/whatsapp-img.webp')}}" alt="Receive Your Essay" title="Receive Your Essay" loading="lazy">
        </a>
    </div>
</div>
    </div>
</section>