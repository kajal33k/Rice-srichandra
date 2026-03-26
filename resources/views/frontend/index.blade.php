@extends('component.main')
@section('content')

    <!-- Carousel Start -->
    <div class="container-fluid p-0 wow fadeIn" data-wow-delay="0.1s">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                        <img class="w-100" src="{{asset('assets/images/hero-rice.jpg')}}" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                            <div class="col-lg-8 text-center text-lg-start">

                  <!-- SMALL TAGLINE -->
                    <span class="bg-white rounded-lg p-2 d-inline-block text-uppercase text-success fw-semibold mb-3" style="letter-spacing:2px; font-size:14px;">
                      Soft & Silky Sona Masoori Rice
                      </span>

                <!-- MAIN HEADING -->
                     <h1 class="display-3 display-md-2 fw-bold text-white mb-4" style="line-height:1.2;">
                         Premium Sona Masoori Rice <br class="d-none d-md-block"> 
                             for Global Markets
                    </h1>

                <!-- DESCRIPTION -->
                    <p class="text-white-50 mb-4" style="max-width:600px; font-size:16px;">
                        Delivering high-quality BPT, HMT & JSR rice to global markets with purity, consistency, and trust.
                    </p>

                <!-- BUTTON -->

                  <div class="d-flex gap-2">
                       <a href="#" class="btn btn-primary border-success px-4 py-3 fw-semibold shadow">
                   Get Quote
                    </a>

                     <a href="#" class="btn btn-transparent text-white border-white px-4 py-3 fw-semibold shadow">
                   View Products
                    </a>
                  </div>
                        </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="{{asset('assets/images/hero-rice2.jpg')}}" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8 text-center text-lg-start">

    <!-- SMALL TAGLINE -->
    <span class="bg-white rounded-lg p-2 d-inline-block text-uppercase text-success fw-semibold mb-3" style="letter-spacing:2px; font-size:14px;">
        Soft and Silky Sona Masoori Rice
    </span>

    <!-- MAIN HEADING -->
    <h1 class="display-3 display-md-2 fw-bold text-white mb-4" style="line-height:1.2;">
         Global Standards. Indian Heritage.  <br class="d-none d-md-block"> 
       Premium Sona Masoori.
    </h1>

    <!-- DESCRIPTION -->
    <p class="text-white-50 mb-4" style="max-width:600px; font-size:16px;">
       SriChandra Gold delivers soft, silky, premium-quality rice with export-grade standards and reliable supply to markets worldwide.
    </p>

    <!-- BUTTON -->
   <div class="d-flex gap-2">
                       <a href="#" class="btn btn-primary border-success px-4 py-3 fw-semibold shadow">
                   Get Quote
                    </a>

                     <a href="#" class="btn btn-transparent text-white border-white px-4 py-3 fw-semibold shadow">
                   View Products
                    </a>
                  </div>

</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- Top Feature Start -->
    <div class="container-fluid top-feature py-3 pt-lg-0">
        <div class="container py-5 pt-lg-0">
            <div class="row gx-0">
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-times text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Quality Assured Rice</h4>
                                <span>We deliver premium-grade Sona Masoori rice with strict quality checks, ensuring purity, consistency, and superior taste in every grain.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-users text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Global Export Support</h4>
                                <span>Reliable bulk supply with secure packaging and timely delivery for international buyers and distributors worldwide.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-white shadow d-flex align-items-center h-100 px-5" style="min-height: 160px;">
                        <div class="d-flex">
                            <div class="flex-shrink-0 btn-lg-square rounded-circle bg-light">
                                <i class="fa fa-phone text-primary"></i>
                            </div>
                            <div class="ps-3">
                                <h4>Trusted Partnerships</h4>
                                <span>Building long-term relationships with buyers through transparency, fair pricing, and dependable service.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Top Feature End -->

    

    <!-- About Start -->
<div class="container-xxl py-3">
    <div class="container text-center">
        
        <!-- <p class="fs-5 fw-bold text-primary">About Us</p> -->

        <h1 class="display-5 mb-4">About SriChandra Gold</h1>

        <p class="mb-4 mx-auto" style="max-width: 800px;">
            SriChandra Gold is a leading Indian rice export company dedicated to supplying premium 
            Sona Masoori rice to international buyers. With years of experience in the rice industry, 
            we understand the importance of quality, consistency, and trust in global trade.
        </p>

    </div>
</div>

  <div class="container-xxl py-4">
    <div class="container">
        <div class="row g-5 align-items-end">

            <!-- IMAGE -->
            <div class="col-lg-3 col-md-5 wow fadeInUp" data-wow-delay="0.1s">
                <img class="img-fluid rounded" src="{{asset('assets/images/about-rice.jpg')}}" alt="Rice Grains">
            </div>

            <!-- MAIN CONTENT -->
            <div class="col-lg-6 col-md-7 wow fadeInUp" data-wow-delay="0.3s">
                
                     <h1 class="display-1 text-primary mb-0">25</h1>
                    <p class="text-primary mb-4">Years of Excellence</p>

                     <h1 class="display-6 mb-4">
                        Trusted Rice Export Partner from India
                    </h1>

                <!-- ABOUT US CONTENT -->
                     <p class="mb-2">
                        <strong>SriChandra Gold</strong> is a trusted name in the global rice export industry, delivering premium quality 
                         <strong>Sona Masoori rice</strong> from India to international markets. We specialize in BPT, HMT, and JSR varieties, 
                        serving clients across the USA, Middle East, and Nepal.
                     </p>

                    <p class="mb-2">
                  With a strong focus on quality, hygiene, and timely delivery, we ensure our customers receive the best in every shipment.
                    </p>

            
                   <div class="my-2">
                     <a class="btn btn-primary py-3 px-4" href="">
                    Explore Products →
                    </a>
                   </div>
            </div>

            <!-- FEATURES -->
            <div class="col-lg-3 col-md-12 wow fadeInUp" data-wow-delay="0.5s">
                <div class="row g-5">

                    <!-- QUALITY -->
                    <div class="col-12 col-sm-6 col-lg-12">
                        <div class="border-start ps-4">
                            <i class="fa fa-seedling fa-3x text-primary mb-3"></i>
                            <h4 class="mb-3">Premium Quality</h4>
                            <span>
                                Carefully processed rice with superior texture, aroma, and taste, ensuring consistent quality in every batch.
                            </span>
                        </div>
                    </div>

                    <!-- EXPORT -->
                    <div class="col-12 col-sm-6 col-lg-12">
                        <div class="border-start ps-4">
                            <i class="fa fa-shipping-fast fa-3x text-primary mb-3"></i>
                            <h4 class="mb-3">Global Export</h4>
                            <span>
                                Reliable worldwide delivery with secure packaging and efficient logistics for bulk and wholesale buyers.
                            </span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
    <!-- About End -->


    <!-- Facts Start -->
    <div class="container-fluid facts my-5 py-5" data-parallax="scroll" data-image-src="{{asset('assets/images/field-rice.jpg')}}">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">534</h1>
                    <span class="fs-5 fw-semi-bold text-light">Annual Capacity</span>
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">34</h1>
                    <span class="fs-5 fw-semi-bold text-light">Markets Served</span>
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">25</h1>
                    <span class="fs-5 fw-semi-bold text-light">Years in Export</span>
                </div>
                <div class="col-sm-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <h1 class="display-4 text-white" data-toggle="counter-up">99</h1>
                    <span class="fs-5 fw-semi-bold text-light">Quality Score</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5 align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                
                <p class="fs-5 fw-bold text-primary">Why Choose Us</p>

                <h1 class="display-5 mb-4">
                    Your Reliable Partner for Quality Rice Export
                </h1>

                <p class="mb-4">
                    At SriChandra Gold, we focus on delivering premium Sona Masoori rice that meets global expectations. 
                    From sourcing to packaging and export, every step is handled with precision to ensure quality, consistency, 
                    and timely delivery for our international clients.
                </p>

                <!-- KEY POINTS -->
                <ul class="list-unstyled mb-4">
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Premium quality grains</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Strict quality control process</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> International export standards</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Reliable supply chain management</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Competitive pricing for bulk buyers</li>
                </ul>

                <a class="btn btn-primary py-3 px-4" href="">
                    Explore Products →
                </a>
            </div>

            <!-- RIGHT FEATURES -->
            <div class="col-lg-6">
                <div class="row g-4 align-items-center">

                    <!-- COLUMN 1 -->
                    <div class="col-md-6">
                        <div class="row g-4">

                            <!-- QUALITY -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-seedling fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">Premium Quality</h4>
                                    <span>Finely processed grains with superior taste, texture, and purity.</span>
                                </div>
                            </div>

                            <!-- QUALITY CONTROL -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-shield-alt fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">Strict Quality Control</h4>
                                    <span>Multiple quality checks to ensure consistency and export-grade standards.</span>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- COLUMN 2 -->
                    <div class="col-md-6">
                        <div class="row g-4">

                            <!-- EXPORT -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.7s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-globe fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">International Standards</h4>
                                    <span>Compliant with global export regulations and packaging norms.</span>
                                </div>
                            </div>

                            <!-- SUPPLY -->
                            <div class="col-12 wow fadeIn" data-wow-delay="0.9s">
                                <div class="text-center rounded py-5 px-4" style="box-shadow: 0 0 45px rgba(0,0,0,.08);">
                                    
                                    <div class="btn-square bg-light rounded-circle mx-auto mb-4" style="width:90px;height:90px;">
                                        <i class="fa fa-truck fa-3x text-primary"></i>
                                    </div>

                                    <h4 class="mb-2">Reliable Supply</h4>
                                    <span>Efficient logistics and timely delivery for bulk and wholesale orders.</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
    <!-- Features End -->


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <p class="fs-5 fw-bold text-primary">Our Services</p>
                <h1 class="display-5 mb-5">Services That We Offer For You</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/field-rice.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="{{asset('assets/img/icon/icon-3.png')}}" alt="Icon">
                            </div>
                            <h4 class="mb-3">Premium Quality Rice</h4>
                            <p class="mb-4">High-grade Sona Masoori rice processed with strict quality control to ensure purity, aroma, and consistency.</p>
                            <a class="btn btn-sm" href=""><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/export.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="{{asset('assets/img/icon/icon-6.png')}}" alt="Icon">
                            </div>
                            <h4 class="mb-3">Global Export</h4>
                            <p class="mb-4"> Reliable international shipping with export-ready packaging and compliance with global standards.</p>
                            <a class="btn btn-sm" href=""><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/sherryjm.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="{{asset('assets/img/icon/icon-5.png')}}" alt="Icon">
                            </div>
                            <h4 class="mb-3">Secure Packaging</h4>
                            <p class="mb-4">Hygienic and durable packaging that preserves freshness and protects rice during transport.</p>
                            <a class="btn btn-sm" href=""><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/images/gallery-shipping.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="{{asset('assets/img/icon/icon-4.png')}}" alt="Icon">
                            </div>
                            <h4 class="mb-3">Bulk Supply</h4>
                            <p class="mb-4"> Large-scale rice supply for wholesalers, retailers, and distributors at competitive prices.</p>
                            <a class="btn btn-sm" href=""><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/img/service-5.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="{{asset('assets/img/icon/icon-8.png')}}" alt="Icon">
                            </div>
                            <h4 class="mb-3">Advanced Processing</h4>
                            <p class="mb-4">Modern milling and processing techniques to maintain rice quality and nutritional value.</p>
                            <a class="btn btn-sm" href=""><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item rounded d-flex h-100">
                        <div class="service-img rounded">
                            <img class="img-fluid" src="{{asset('assets/img/service-6.jpg')}}" alt="">
                        </div>
                        <div class="service-text rounded p-5">
                            <div class="btn-square rounded-circle mx-auto mb-3">
                                <img class="img-fluid" src="{{asset('assets/img/icon/icon-2.png')}}" alt="Icon">
                            </div>
                            <h4 class="mb-3">Trusted Partnerships</h4>
                            <p class="mb-4"> Building long-term relationships with buyers through reliability, transparency, and quality service.</p>
                            <a class="btn btn-sm" href=""><i class="fa fa-plus text-primary me-2"></i>Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Quote Start -->
    <div class="container-fluid quote my-5 py-5" data-parallax="scroll" data-image-src="{{asset('assets/images/field.jpg')}}">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="bg-white rounded p-4 p-sm-5 wow fadeIn" data-wow-delay="0.5s">
                        <h1 class="display-5 text-center mb-5">Get A Free Quote</h1>
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control bg-light border-0" id="gname" placeholder="Gurdian Name">
                                    <label for="gname">Your Name</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control bg-light border-0" id="gmail" placeholder="Gurdian Email">
                                    <label for="gmail">Your Email</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control bg-light border-0" id="cname" placeholder="Child Name">
                                    <label for="cname">Your Mobile</label>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control bg-light border-0" id="cage" placeholder="Child Age">
                                    <label for="cage">Service Type</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control bg-light border-0" placeholder="Leave a message here" id="message" style="height: 100px"></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <div class="col-12 text-center">
                                <button class="btn btn-primary py-3 px-4" type="submit">Submit Now</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quote End -->

    <!-- exporter market -->
<div class="container-fluid py-5 ">
            <div class="container text-center">

                 <!-- HEADING -->
                 <p class="fs-5 fw-bold text-primary">Export Markets</p>

                 <h1 class="display-5 mb-4">
                    Delivering Quality Across Global Markets 🌍
                </h1>

                 <p class="mb-5 mx-auto" style="max-width: 700px;">
                     SriChandra Gold proudly supplies premium Sona Masoori rice to international markets with reliable logistics, 
                    export-grade packaging, and consistent quality trusted by global buyers.
                </p>

                <!-- COUNTRIES GRID -->
                <div class="row g-4 justify-content-center">

                     <!-- COUNTRY ITEM -->
                <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.1s">
                     <div class="border rounded-pill py-3 px-3 shadow-sm bg-light">
                    <span class="fw-bold">USA</span>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="border rounded-pill py-3 px-3 shadow-sm bg-light">
                         <span class="fw-bold">UAE</span>
                    </div>
                </div>

                    <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm bg-light">
                            <span class="fw-bold">Saudi Arabia</span>
                         </div>
                    </div>

                    <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm bg-light">
                             <span class="fw-bold">Nepal</span>
                        </div>
                    </div>

                    <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.5s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm bg-light">
                            <span class="fw-bold">Qatar</span>
                         </div>
                    </div>

                <div class="col-6 col-md-4 col-lg-2 wow fadeInUp" data-wow-delay="0.6s">
                        <div class="border rounded-pill py-3 px-3 shadow-sm bg-light">
                            <span class="fw-bold">Oman</span>
                        </div>
                    </div>

                </div>

             <!-- EXTRA TRUST LINE -->
              <p class="mt-5 text-muted">
                 Expanding our global footprint with trusted partners worldwide.
             </p>

            </div>
</div>
    <!-- exporter market -->

<!-- cta btn -->
<div class="container-fluid bg-primary mt-5 ">
    <div class="container">
        <div class="bg-primary text-white rounded p-5 text-center position-relative overflow-hidden">

            <!-- CONTENT -->
            <h1 class="display-5 text-white mb-3">
                Looking for a Reliable Rice Supplier?
            </h1>

            <p class="mb-4 fs-5">
                Partner with SriChandra Gold for premium Sona Masoori rice. 
                Get competitive pricing, consistent quality, and timely global delivery.
            </p>

            <!-- BUTTON -->
            <a href="#" class="btn btn-light text-primary fw-bold py-3 px-5 rounded-pill">
                Send Inquiry
            </a>

        </div>
    </div>
</div>
<!-- end cta btn -->



@endsection