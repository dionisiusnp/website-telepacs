<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>TelePACS — Digital Radiology System</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

    <!-- Fonts & Icons -->
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link href="https://cdn.materialdesignicons.com/7.2.96/css/materialdesignicons.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
      body {
        font-family: "Poppins", sans-serif;
        background-color: #f9fbff;
        color: #333;
      }

      /* Navbar */
      .navbar {
        background-color: #ffffff;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
      }

      .navbar-brand {
        font-weight: 700;
        color: #0d6efd !important;
      }

      .nav-link {
        color: #444 !important;
        font-weight: 500;
      }

      .nav-link:hover {
        color: #0d6efd !important;
      }

      /* Hero Section */
      .hero {
        background: linear-gradient(135deg, #e8f2ff 0%, #ffffff 100%);
        padding: 100px 0;
        overflow: hidden;
      }

      .hero h1 {
        font-size: 3rem;
        font-weight: 700;
        color: #004aad;
      }

      .hero p {
        font-size: 1.1rem;
        color: #555;
        max-width: 600px;
      }

      .hero-img {
        max-width: 400px;
        animation: float 4s ease-in-out infinite;
      }

      @keyframes float {
        0% {
          transform: translateY(0px);
        }
        50% {
          transform: translateY(-10px);
        }
        100% {
          transform: translateY(0px);
        }
      }

      /* Features */
      .features {
        background: #ffffff;
        padding: 80px 0;
      }

      .feature-card {
        border: none;
        border-radius: 15px;
        padding: 30px;
        transition: 0.3s;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      }

      .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
      }

      .feature-icon {
        font-size: 3rem;
        color: #0d6efd;
        margin-bottom: 15px;
      }

      /* About */
      #about {
        background: linear-gradient(180deg, #f1f7ff 0%, #ffffff 100%);
        padding: 80px 0;
      }

      /* FAQ */
      #faq {
        background-color: #ffffff;
        padding: 80px 0;
      }

      .accordion-button {
        font-weight: 500;
        color: #004aad;
      }

      /* Footer */
      footer {
        background-color: #004aad;
        color: #ffffff;
        padding: 30px 0;
      }

      footer a {
        color: #cde0ff;
        text-decoration: none;
      }

      footer a:hover {
        color: #ffffff;
        text-decoration: underline;
      }

      /* Button */
      .btn-primary {
        background-color: #0d6efd;
        border: none;
        border-radius: 50px;
        padding: 10px 25px;
      }

      .btn-primary:hover {
        background-color: #004aad;
      }
    </style>
  </head>

  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
          <img src="{{ asset('assets/img/favicon/favicon.ico') }}" width="28" class="me-2" alt="TelePACS" />
          TelePACS
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="mdi mdi-menu"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
            <li class="nav-item ms-lg-3">
              <a href="{{ route('login') }}" class="btn btn-primary">Admin Panel</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero text-center text-lg-start">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-7">
            <h1>Empowering Digital Radiology with TelePACS</h1>
            <p class="mt-3 mb-4">
              A cloud-based system for managing radiology images (DICOM) securely and efficiently — helping hospitals
              and radiologists work smarter.
            </p>
            <a href="{{ route('login') }}" class="btn btn-primary">
              <i class="mdi mdi-login me-1"></i> Go to Admin Panel
            </a>
          </div>
          <div class="col-lg-5 text-center mt-5 mt-lg-0">
            <img
              src="https://cdn-icons-png.flaticon.com/512/2966/2966327.png"
              class="hero-img"
              alt="Medical Radiology Illustration"
            />
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="features" class="features">
      <div class="container text-center">
        <h2 class="fw-bold text-primary mb-5">TelePACS Key Features</h2>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="feature-card h-100">
              <i class="mdi mdi-cloud-upload feature-icon"></i>
              <h5 class="fw-semibold">DICOM Upload & Management</h5>
              <p class="text-muted small">
                Upload and manage DICOM files with detailed metadata and easy viewing for radiologists.
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-card h-100">
              <i class="mdi mdi-chart-line feature-icon"></i>
              <h5 class="fw-semibold">Smart Dashboard</h5>
              <p class="text-muted small">
                Track diagnostic performance, patient reports, and radiology statistics in one dashboard.
              </p>
            </div>
          </div>
          <div class="col-md-4">
            <div class="feature-card h-100">
              <i class="mdi mdi-lock-check feature-icon"></i>
              <h5 class="fw-semibold">Data Security & Privacy</h5>
              <p class="text-muted small">
                End-to-end encrypted data protection ensuring compliance with hospital standards.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About -->
    <section id="about">
      <div class="container text-center">
        <h2 class="fw-bold text-primary mb-4">About TelePACS</h2>
        <p class="text-muted mx-auto" style="max-width: 700px">
          TelePACS (Telemedicine Picture Archiving and Communication System) is a project from <b>PPSI 25.1</b> designed
          to help hospitals manage, view, and share medical imaging data securely — connecting doctors and radiologists
          through digital innovation.
        </p>
      </div>
    </section>

    <!-- FAQ -->
    <section id="faq">
      <div class="container">
        <h2 class="fw-bold text-primary text-center mb-5">Frequently Asked Questions</h2>
        <div class="accordion" id="faqAccordion">
          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
                What is TelePACS?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                TelePACS is a hospital system for digital storage and management of radiology (DICOM) images.
              </div>
            </div>
          </div>
          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                Who can access the system?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Only verified doctors, radiologists, and hospital administrators have access rights to the platform.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                Is TelePACS integrated with hospital databases?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Yes — TelePACS supports integration with Hospital Information Systems (HIS) for real-time patient data
                synchronization.
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center">
      <div class="container">
        <p class="mb-1 fw-semibold">© {{ date('Y') }} TelePACS | PPSI 25.1 Project</p>
        <p class="small mb-0">
          Need help? <a href="mailto:support@telepacs.com">support@telepacs.com</a>
        </p>
      </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
