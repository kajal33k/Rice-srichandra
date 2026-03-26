@extends('component.main')
@section('content')

<!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center py-5">
            <h1 class="display-3 text-white mb-4 animated slideInDown">Certification</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Certification</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Certifications -->
   
<section class="py-5 bg-light">
  <div class="container">

    <!-- Title -->
    <div class="text-center mb-5">
      <h3 class="fw-bold display-6 text-dark">
        Quality & Certifications
      </h3>
      <p class="text-muted">
        Globally recognized standards ensuring premium export quality.
      </p>
    </div>

    <!-- Cards -->
    <div class="row g-4">

      <!-- ISO -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cert-card">
          <img src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg" class="img-fluid" alt="ISO">
          <div class="overlay"></div>
          <h5>ISO Certified</h5>
        </div>
      </div>

      <!-- FSSAI -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cert-card">
          <img src="https://images.pexels.com/photos/3182765/pexels-photo-3182765.jpeg" class="img-fluid" alt="FSSAI">
          <div class="overlay"></div>
          <h5>FSSAI Approved</h5>
        </div>
      </div>

      <!-- APEDA -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cert-card">
          <img src="https://images.pexels.com/photos/256658/pexels-photo-256658.jpeg" class="img-fluid" alt="APEDA">
          <div class="overlay"></div>
          <h5>APEDA Registered</h5>
        </div>
      </div>

      <!-- Export -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="cert-card">
          <img src="https://images.pexels.com/photos/373543/pexels-photo-373543.jpeg" class="img-fluid" alt="Export">
          <div class="overlay"></div>
          <h5>Export Compliance</h5>
        </div>
      </div>

    </div>

  </div>
</section>

<section class="py-5 bg-light">
    <div class="container">
   
    <div class="row g-4 mt-4">
        <!-- Quality Assurance -->
        <div class="col-12 col-md-6 col-lg-3">
            <div class="d-flex flex-column align-items-center justify-content-center text-center p-4 bg-white rounded shadow-sm qa-card h-100">
        
            <!-- Icon -->
                <span class="badge bg-primary text-white fs-5 mb-3">
                    ✓
                </span>

            <!-- Title -->
                <h6 class="fw-semibold mb-2">
                    ISO 22000
                </h6>

            <!-- Description -->
                <p class="text-muted mb-0">
                    International food safety management systems standard ensuring highest quality protocols.
                </p>

            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex flex-column align-items-center justify-content-center text-center p-4 bg-white rounded shadow-sm qa-card h-100">
            
            <!-- Icon -->
            <span class="badge bg-primary text-white fs-5 mb-3">
            ✓
            </span>

            <!-- Title -->
            <h6 class="fw-semibold mb-2">
            HACCP
            </h6>

            <!-- Description -->
            <p class="text-muted mb-0">
            Hazard Analysis Critical Control Points certification for systematic food safety management.
            </p>

        </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex flex-column align-items-center justify-content-center text-center p-4 bg-white rounded shadow-sm qa-card h-100">
            
            <!-- Icon -->
            <span class="badge bg-primary text-white fs-5 mb-3">
            ✓
            </span>

            <!-- Title -->
            <h6 class="fw-semibold mb-2">
            FSSAI
            </h6>

            <!-- Description -->
            <p class="text-muted mb-0">
            Food Safety and Standards Authority of India certification for domestic food safety compliance.
            </p>

        </div>
        </div>

        <div class="col-12 col-md-6 col-lg-3">
        <div class="d-flex flex-column align-items-center justify-content-center text-center p-4 bg-white rounded shadow-sm qa-card h-100">
            
            <!-- Icon -->
            <span class="badge bg-primary text-white fs-5 mb-3">
            ✓
            </span>

            <!-- Title -->
            <h6 class="fw-semibold mb-2">
            APEDA
            </h6>

            <!-- Description -->
            <p class="text-muted mb-0">
            Agricultural and Processed Food Products Export Development Authority registration for export.
            </p>

        </div>
        </div>


            <!-- Bottom CTA -->
        <div class="text-center mt-5">
        

        <a href="#contact" class="btn btn-primary mt-3 px-4 py-4 fw-semibold">
            Request Certifications
        </a>
        </div>
    </div>
  </div>
</section>







@endsection