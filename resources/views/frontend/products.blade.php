@extends('component.main')
@section('content')

<!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">Products</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Products</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


<div class="container-xxl py-5" style="background: #fff">
    <div class="container text-center">

        <p class="fs-5 fw-bold text-primary">Our Products</p>

        <h1 class="display-4 mb-4">
            Premium Sona Masoori Rice Varieties
        </h1>

        <p class="mb-4 mx-auto" style="max-width: 750px;">
            Our standard Sona Masoori blend offers the characteristic soft, silky texture at an accessible price point. Ideal for high-volume markets where consistent quality and competitive pricing are essential.
        </p>

    </div>
</div>




<div class="container-fluid py-5" style="background:#E8F5E9;">
    <div class="container">
            <!-- product 1 -->
        <div class="row align-items-center g-5 py-3 my-3">

            <!-- LEFT IMAGE -->
            <div class="col-lg-5 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="overflow-hidden rounded-4 shadow-sm">
                    <img src="{{asset('assets/images/sona-masoori.jpg')}}" 
                         class="img-fluid w-100" 
                         alt="Premium Rice">
                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.3s">

                <!-- TAG -->
                <p class="text-uppercase fw-bold text-warning mb-2" style="letter-spacing:1px;">
                    Flagship Export Grade
                </p>

                <!-- TITLE -->
                <h1 class="mb-3 fw-bold" style="font-family: serif;">
                    Premium Sona Masoori Rice
                </h1>

                <!-- DESCRIPTION -->
                <p class="text-muted mb-4" style="max-width:600px;">
                    Our signature offering — soft, silky, lightweight premium export-quality rice 
                    prized in international markets for its delicate texture and aromatic appeal.
                </p>

                <!-- DETAILS -->
                <div class="row mb-4">

                    <div class="col-md-6 mb-2">
                        <strong>Grain Type:</strong>
                        <span class="text-muted ms-2">Medium grain, slender</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Texture & Quality:</strong>
                        <span class="text-muted ms-2">Soft and silky, fluffy when cooked</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Target Markets:</strong>
                        <span class="text-muted ms-2">
                            Middle East, USA, UK, Europe, Southeast Asia
                        </span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Packaging:</strong>
                        <span class="text-muted ms-2">
                             5 kg, 10 kg, 25 kg, Bulk
                        </span>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="" class="btn px-4 py-3 text-white fw-semibold"
                   style="background:#1e3d2f; border-radius:8px;">
                    Request Quote
                </a>

            </div>

        </div>
           <!-- product 2 -->
        <div class="row align-items-center g-5 py-3 my-3">

            <!-- LEFT IMAGE -->
             <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.3s">

                <!-- TAG -->
                <p class="text-uppercase fw-bold text-warning mb-2" style="letter-spacing:1px;">
                    Premium Quality
                </p>

                <!-- TITLE -->
                <h1 class="mb-3 fw-bold" style="font-family: serif;">
                   BPT Rice
                </h1>

                <!-- DESCRIPTION -->
                <p class="text-muted mb-4" style="max-width:600px;">
                  BPT (Battam Prasad Tella) is the most sought-after Sona Masoori variety, known for its fine grain, light texture, and naturally aromatic profile. It cooks to a fluffy, non-sticky consistency — ideal for daily consumption and biryani preparations.
                </p>

                <!-- DETAILS -->
                <div class="row mb-4">

                    <div class="col-md-6 mb-2">
                        <strong>Grain Type:</strong>
                        <span class="text-muted ms-2">Fine grain, thin</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Texture & Quality:</strong>
                        <span class="text-muted ms-2">Soft, non-sticky, excellent taste</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Target Markets:</strong>
                        <span class="text-muted ms-2">
                           USA,UAE,Saudi Arabia,Nepal,Qatar,Oman
                        </span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Packaging:</strong>
                        <span class="text-muted ms-2">
                            5 kg, 10 kg, 25 kg, 50 kg, Bulk
                        </span>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="" class="btn px-4 py-3 text-white fw-semibold"
                   style="background:#1e3d2f; border-radius:8px;">
                    Request Quote
                </a>

            </div>


            <!-- RIGHT CONTENT -->
           
            <div class="col-lg-5 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="overflow-hidden rounded-4 shadow-sm">
                    <img src="{{asset('assets/images/bpt.jpg')}}" 
                         class="img-fluid w-100" 
                         alt="Premium Rice">
                </div>
            </div>
        </div>

          <!-- product 3 -->
        <div class="row align-items-center g-5 py-3 my-3">

            <!-- LEFT IMAGE -->
            <div class="col-lg-5 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="overflow-hidden rounded-4 shadow-sm">
                    <img src="{{asset('assets/images/hmt.jpg')}}" 
                         class="img-fluid w-100" 
                         alt="Premium Rice">
                </div>
            </div>

            <!-- RIGHT CONTENT -->
            <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.3s">

                <!-- TAG -->
                <p class="text-uppercase fw-bold text-warning mb-2" style="letter-spacing:1px;">
                   Classic Choice
                </p>

                <!-- TITLE -->
                <h1 class="mb-3 fw-bold" style="font-family: serif;">
                    HMT Rice
                </h1>

                <!-- DESCRIPTION -->
                <p class="text-muted mb-4" style="max-width:600px;">
                   HMT variety is known for its slightly larger grain size and superior cooking expansion. It offers excellent value for volume-focused markets while maintaining the characteristic Sona Masoori softness and taste.
                </p>

                <!-- DETAILS -->
                <div class="row mb-4">

                    <div class="col-md-6 mb-2">
                        <strong>Grain Type:</strong>
                        <span class="text-muted ms-2">Medium grain</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Texture & Quality:</strong>
                        <span class="text-muted ms-2">Smooth, easy to cook</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Target Markets:</strong>
                        <span class="text-muted ms-2">
                           Domestic, Africa, Southeast Asia
                        </span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Packaging:</strong>
                        <span class="text-muted ms-2">
                           5 kg, 10 kg, 25 kg, 50 kg, Bulk
                        </span>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="" class="btn px-4 py-3 text-white fw-semibold"
                   style="background:#1e3d2f; border-radius:8px;">
                    Request Quote
                </a>

            </div>

        </div>

            <!-- product 4 -->
        <div class="row align-items-center g-5 py-3 my-3">

            <!-- LEFT IMAGE -->
             <div class="col-lg-7 wow fadeInRight" data-wow-delay="0.3s">

                <!-- TAG -->
                <p class="text-uppercase fw-bold text-warning mb-2" style="letter-spacing:1px;">
                   Market Friendly
                </p>

                <!-- TITLE -->
                <h1 class="mb-3 fw-bold" style="font-family: serif;">
                  JSR Rice
                </h1>

                <!-- DESCRIPTION -->
                <p class="text-muted mb-4" style="max-width:600px;">
                 JSR (Jayashankar) is a premium variety cultivated in select regions of Telangana. It features an elongated grain with superior whiteness and excellent cooking properties, making it a preferred choice for premium retail markets.
                </p>

                <!-- DETAILS -->
                <div class="row mb-4">

                    <div class="col-md-6 mb-2">
                        <strong>Grain Type:</strong>
                        <span class="text-muted ms-2">Medium grain, uniform</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Texture & Quality:</strong>
                        <span class="text-muted ms-2">Firm, good absorption</span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Target Markets:</strong>
                        <span class="text-muted ms-2">
                           USA,UAE,Saudi Arabia,Nepal,Qatar,Oman
                        </span>
                    </div>

                    <div class="col-md-6 mb-2">
                        <strong>Packaging:</strong>
                        <span class="text-muted ms-2">
                            10 kg, 25 kg, 50 kg, Bulk
                        </span>
                    </div>

                </div>

                <!-- BUTTON -->
                <a href="" class="btn px-4 py-3 text-white fw-semibold"
                   style="background:#1e3d2f; border-radius:8px;">
                    Request Quote
                </a>

            </div>


            <!-- RIGHT CONTENT -->
           
            <div class="col-lg-5 wow fadeInLeft" data-wow-delay="0.1s">
                <div class="overflow-hidden rounded-4 shadow-sm">
                    <img src="{{asset('assets/images/jsr.jpg')}}" 
                         class="img-fluid w-100" 
                         alt="Premium Rice">
                </div>
            </div>
        </div>

    </div>
</div>
        

















@endsection