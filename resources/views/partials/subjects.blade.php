<style>
    .subjects{
        background: #1f1f1f;
    }
    .subjects img {
    width: 100%;
    }
    .thumbnail{
        background: white;
        box-shadow: 7px 7px 7px rgb(130 169 166);
        border: 2px solid #2c6861;
    }
    .zoom-hover {
        transition: transform 0.6s ease-in-out;
    }

    .zoom-hover:hover {
        transform: scale(1.03);
    }
</style>
<div class="container-fluid subjects mt-5">
  <div class="container py-5">
    <h3 class="text-center fw-bold text-white">Subjects We Cover</h3>
    <div class="col-lg-12 mb-4 text-center">
      <p class="text-white py-2">We have subject matter experts who specialize in a wide range of academic fields.</p>
    </div>

    <div class="row">
      <div class="col-sm-6 col-md-4 mb-4 zoom-hover">
        <a href="{{ route('write-my-thesis') }}" class="text-decoration-none text-dark">
          <div class="thumbnail text-center">
            <img src="{{asset('images/write-my-thesis2.webp')}}" alt="write-my-thesis" title="write-my-thesis" class="img-fluid mb-2" loading="lazy">
            <div class="caption">
              <h6 class="text-primary text-lg italic fw-bold py-2">Write My Thesis</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-sm-6 col-md-4 mb-4 zoom-hover">
        <a href="{{ route('buy-thesis-online') }}" class="text-decoration-none text-dark">
          <div class="thumbnail text-center">
            <img src="{{asset('images/buy-thesis-online2.webp')}}" alt="buy-thesis-online" title="buy-thesis-online" class="img-fluid mb-2" loading="lazy">
            <div class="caption">
              <h6 class="text-primary text-lg italic fw-bold py-2">Buy Thesis Online</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-sm-6 col-md-4 mb-4 zoom-hover">
        <a href="{{ route('phd-writing-service') }}" class="text-decoration-none text-dark">
          <div class="thumbnail text-center">
            <img src="{{asset('images/phd-writing-service2.webp')}}" alt="PhD-writing-service" title="PhD-writing-service" class="img-fluid mb-2" loading="lazy">
            <div class="caption">
              <h6 class="text-primary text-lg italic fw-bold py-2">PHD Writing Service</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-sm-6 col-md-4 mb-4 zoom-hover">
        <a href="{{ route('phd-thesis-proofreading') }}" class="text-decoration-none text-dark">
          <div class="thumbnail text-center">
            <img src="{{asset('images/phd-thesis-proofreading2.webp')}}" alt="PhD-thesis-proofreading" title="PhD-thesis-proofreading" class="img-fluid mb-2" loading="lazy">
            <div class="caption">
              <h6 class="text-primary text-lg italic fw-bold py-2">PHD Thesis Proofreading</h6>
            </div>
          </div>
        </a>
      </div>

      <!-- Next Row -->
      <div class="col-sm-6 col-md-4 mb-4 zoom-hover">
        <a href="{{ route('journal-paper-writing') }}" class="text-decoration-none text-dark">
          <div class="thumbnail text-center">
            <img src="{{asset('images/journal-paper-writing2.webp')}}" alt="journal-paper-writing" title="journal-paper-writing" class="img-fluid mb-2" loading="lazy">
            <div class="caption">
              <h6 class="text-primary text-lg italic fw-bold py-2">Journal Paper Writing</h6>
            </div>
          </div>
        </a>
      </div>

      <div class="col-sm-6 col-md-4 mb-4 zoom-hover">
        <a href="{{ route('journal-paper-publication') }}" class="text-decoration-none text-dark">
          <div class="thumbnail text-center">
            <img src="{{asset('images/journal-paper-publication2.webp')}}" alt="journal-paper-publication" title="journal-paper-publication" class="img-fluid mb-2" loading="lazy">
            <div class="caption">
              <h6 class="text-primary text-lg italic fw-bold py-2">Journal Paper Publication</h6>
            </div>
          </div>
        </a>
      </div>

    </div>
  </div>
</div>