@extends('component.main')
@section('content')

<!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">About Us</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">About</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->



<!-- hero section -->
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

<!-- mission -->
<div class="container-fluid  py-5 mt-5" style="background: linear-gradient(135deg, #f8f9fa, #eef2f7);">
    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5">
            <p class="fs-5 fw-bold text-primary">Our Foundation</p>
            <h1 class="display-5">Driven by Purpose & Vision</h1>
        </div>

        <div class="row g-4">

            <!-- MISSION -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-5 bg-white rounded-4 shadow-lg h-100 position-relative mission-card">

                    <!-- ICON -->
                    <div class="icon-box mb-4">
                        <i class="fa fa-bullseye fa-2x text-white"></i>
                    </div>

                    <h3 class="mb-3 text-primary">Our Mission</h3>

                    <p class="mb-0 text-muted">
                        To deliver premium-quality rice that meets international standards while 
                        building long-term relationships with global buyers through trust, 
                        consistency, and reliable service.
                    </p>

                </div>
            </div>

            <!-- VISION -->
            <div class="col-lg-6 col-md-12 wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-5 bg-white rounded-4 shadow-lg h-100 position-relative vision-card">

                    <!-- ICON -->
                    <div class="icon-box mb-4 ">
                        <i class="fa fa-eye fa-2x text-white"></i>
                    </div>

                    <h3 class="mb-3 text-primary">Our Vision</h3>

                    <p class="mb-0 text-muted">
                        To become a globally recognized rice export brand known for purity, 
                        superior quality, and dependable supply across international markets.
                    </p>

                </div>
            </div>

        </div>
    </div>
</div>


<!-- end mission -->

<!-- strength -->
<div class="container-xxl py-5 my-5">
    <div class="container text-center">

        <p class="fs-5 fw-bold text-primary">Our Strengths</p>

        <h1 class="display-5 mb-5">
            What Makes Us a Trusted Export Partner
        </h1>

        <div class="row g-4">

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-network-wired fa-3x text-primary mb-3"></i>
                    <h5>Strong Sourcing</h5>
                    <p>Reliable sourcing network ensuring consistent supply of quality rice.</p>
                </div>
            </div>

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-cogs fa-3x text-primary mb-3"></i>
                    <h5>Modern Processing</h5>
                    <p>Advanced milling and sorting techniques for superior grain quality.</p>
                </div>
            </div>

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-globe fa-3x text-primary mb-3"></i>
                    <h5>Export Expertise</h5>
                    <p>Strong experience in handling international shipments and compliance.</p>
                </div>
            </div>

            <div class="col-md-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="p-4 border rounded shadow-sm h-100">
                    <i class="fa fa-user-tie fa-3x text-primary mb-3"></i>
                    <h5>Customer Focus</h5>
                    <p>Dedicated to building long-term partnerships with global clients.</p>
                </div>
            </div>

        </div>

    </div>
</div>
<!-- end strength -->

<!-- infra -->
 <div class="container-fluid py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- TEXT -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                
                <p class="fs-5 fw-bold text-primary">Infrastructure</p>

                <h1 class="display-5 mb-4">
                    Advanced Processing & Quality Assurance
                </h1>

                <p class="mb-4">
                    We utilize modern milling, sorting, and packaging facilities to ensure 
                    every grain meets international export standards. Our infrastructure is 
                    designed to maintain hygiene, preserve freshness, and deliver consistent quality.
                </p>

                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Automated milling process</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Advanced sorting & grading</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Hygienic packaging systems</li>
                    <li class="mb-2"><i class="fa fa-check text-primary me-2"></i> Export-quality assurance checks</li>
                </ul>

            </div>

            <!-- IMAGE -->
            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                <img class="img-fluid rounded" src="{{asset('assets/images/infra.png')}}" alt="Rice Processing">
            </div>

        </div>
    </div>
</div>
<!-- infra -->



@endsection