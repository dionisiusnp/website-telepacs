<!DOCTYPE html>

<html
  lang="en"
  class="light-style layout-navbar-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{asset('assets/')}}"
  data-template="front-pages-no-customizer">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>TelePACS</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('assets/img/favicon/favicon.ico')}}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="{{asset('assets/vendor/fonts/materialdesignicons.css')}}" />

    <!-- Menu waves for no-customizer fix -->
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/node-waves/node-waves.css')}}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('assets/vendor/css/rtl/core.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/css/rtl/theme-default.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/css/demo.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/front-page.css')}}" />
    <!-- Vendors CSS -->

    <link rel="stylesheet" href="{{asset('assets/vendor/libs/nouislider/nouislider.css')}}" />
    <link rel="stylesheet" href="{{asset('assets/vendor/libs/swiper/swiper.css')}}" />

    <!-- Page CSS -->

    <link rel="stylesheet" href="{{asset('assets/vendor/css/pages/front-page-landing.css')}}" />

    <!-- Helpers -->
    <script src="{{asset('assets/vendor/js/helpers.js')}}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{asset('assets/js/front-config.js')}}"></script>
  </head>

  <body>
    <script src="{{asset('assets/vendor/js/dropdown-hover.js')}}"></script>
    <script src="{{asset('assets/vendor/js/mega-dropdown.js')}}"></script>

    <!-- Navbar: Start -->
    <nav class="layout-navbar container shadow-none py-0">
      <div class="navbar navbar-expand-lg landing-navbar border-top-0 px-3 px-md-4">
        <!-- Menu logo wrapper: Start -->
        <div class="navbar-brand app-brand demo d-flex py-0 py-lg-2 me-4">
          <!-- Mobile menu toggle: Start-->
          <button
            class="navbar-toggler border-0 px-0 me-2"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="tf-icons mdi mdi-menu mdi-24px align-middle"></i>
          </button>
          <!-- Mobile menu toggle: End-->
          <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
              <span style="color: #9055fd">
                <svg width="30" height="24" viewBox="0 0 250 196" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M12.3002 1.25469L56.655 28.6432C59.0349 30.1128 60.4839 32.711 60.4839 35.5089V160.63C60.4839 163.468 58.9941 166.097 56.5603 167.553L12.2055 194.107C8.3836 196.395 3.43136 195.15 1.14435 191.327C0.395485 190.075 0 188.643 0 187.184V8.12039C0 3.66447 3.61061 0.0522461 8.06452 0.0522461C9.56056 0.0522461 11.0271 0.468577 12.3002 1.25469Z"
                    fill="currentColor" />
                  <path
                    opacity="0.077704"
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M0 65.2656L60.4839 99.9629V133.979L0 65.2656Z"
                    fill="black" />
                  <path
                    opacity="0.077704"
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M0 65.2656L60.4839 99.0795V119.859L0 65.2656Z"
                    fill="black" />
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M237.71 1.22393L193.355 28.5207C190.97 29.9889 189.516 32.5905 189.516 35.3927V160.631C189.516 163.469 191.006 166.098 193.44 167.555L237.794 194.108C241.616 196.396 246.569 195.151 248.856 191.328C249.605 190.076 250 188.644 250 187.185V8.09597C250 3.64006 246.389 0.027832 241.935 0.027832C240.444 0.027832 238.981 0.441882 237.71 1.22393Z"
                    fill="currentColor" />
                  <path
                    opacity="0.077704"
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M250 65.2656L189.516 99.8897V135.006L250 65.2656Z"
                    fill="black" />
                  <path
                    opacity="0.077704"
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M250 65.2656L189.516 99.0497V120.886L250 65.2656Z"
                    fill="black" />
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M12.2787 1.18923L125 70.3075V136.87L0 65.2465V8.06814C0 3.61223 3.61061 0 8.06452 0C9.552 0 11.0105 0.411583 12.2787 1.18923Z"
                    fill="currentColor" />
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M12.2787 1.18923L125 70.3075V136.87L0 65.2465V8.06814C0 3.61223 3.61061 0 8.06452 0C9.552 0 11.0105 0.411583 12.2787 1.18923Z"
                    fill="white"
                    fill-opacity="0.15" />
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M237.721 1.18923L125 70.3075V136.87L250 65.2465V8.06814C250 3.61223 246.389 0 241.935 0C240.448 0 238.99 0.411583 237.721 1.18923Z"
                    fill="currentColor" />
                  <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M237.721 1.18923L125 70.3075V136.87L250 65.2465V8.06814C250 3.61223 246.389 0 241.935 0C240.448 0 238.99 0.411583 237.721 1.18923Z"
                    fill="white"
                    fill-opacity="0.3" />
                </svg>
              </span>
            </span>
            <span class="app-brand-text demo menu-text fw-bold ms-2 ps-1">TelePACS</span>
          </a>
        </div>
        <!-- Menu logo wrapper: End -->
        <!-- Menu wrapper: Start -->
        <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
          <button
            class="navbar-toggler border-0 text-heading position-absolute end-0 top-0 scaleX-n1-rtl"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="tf-icons mdi mdi-close"></i>
          </button>
          <ul class="navbar-nav me-auto p-3 p-lg-0">
            <li class="nav-item">
              <a class="nav-link fw-medium" aria-current="page" href="{{ url('/') }}#home">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium" href="{{ url('/') }}#service">Service</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium text-nowrap" href="{{ url('/') }}#community">Telepacs</a>
            </li>
            <li class="nav-item">
              <a class="nav-link fw-medium text-nowrap" href="{{ url('/') }}#faq">FAQ</a>
            </li>
          </ul>
        </div>
        <div class="landing-menu-overlay d-lg-none"></div>
        <!-- Menu wrapper: End -->
        <!-- Toolbar: Start -->
        <ul class="navbar-nav flex-row align-items-center ms-auto">
          <!-- navbar button: Start -->
          <li>
            <a href="https://wa.me/6285708251737" class="btn btn-primary" 
              ><span class="tf-icons mdi mdi-whatsapp me-md-1"></span
              ><span class="d-none d-md-block">Contact Admin</span></a
            >
          </li>
          <!-- navbar button: End -->
        </ul>
        <!-- Toolbar: End -->
      </div>
    </nav>
    <!-- Navbar: End -->

    <!-- Sections:Start -->

    <div data-bs-spy="scroll" class="scrollspy-example">
      <!-- Hero: Start -->
      <section id="home" class="section-py landing-hero">
        <div class="container">
          <div class="hero-text-box text-center">
            <h1 class="text-primary hero-title"> Welcome To TelePACS</h1>
            <h2 class="h6 mb-4 pb-1 lh-lg">
              A digital platform for managing and displaying radiology results quickly, securely, and efficiently.
              Now doctors and patients can access medical data anytime, anywhere.
            </h2>
            <a href="#!" class="btn btn-primary">Go to Admin Panel</a>
          </div>
          <div class="position-relative hero-animation-img">
            <a href="#!" >
              <div class="hero-dashboard-img text-center">
                <img
                  src="{{asset('assets/img/front-pages/landing-page/radiologi.png')}}"
                  alt="hero dashboard"
                  class="animation-img"
                  data-speed="2"
                  data-app-light-img="front-pages/landing-page/hero-dashboard-light.png"
                  data-app-dark-img="front-pages/landing-page/hero-dashboard-dark.png" />
              </div>
              <div class="position-absolute hero-elements-img">
                <img
                  src="{{asset('assets/img/front-pages/landing-page/hero-elements-light.png')}}"
                  alt="hero elements"
                  class="animation-img"
                  data-speed="4"
                  data-app-light-img="front-pages/landing-page/hero-elements-light.png"
                  data-app-dark-img="front-pages/landing-page/hero-elements-dark.png" />
              </div>
            </a>
          </div>
        </div>
      </section>
      <!-- Hero: End -->

      <!-- Useful features: Start -->
      <section id="service" class="section-py landing-features">
        <div class="container">
          <h6 class="text-center fw-semibold d-flex justify-content-center align-items-center mb-4">
            <img
              src="{{asset('assets/img/front-pages/icons/section-tilte-icon.png')}}"
              alt="section title icon"
              class="me-2" />
            <span class="text-uppercase">Our Services / Features</span>
          </h6>
          <h3 class="text-center mb-2"><span class="fw-bold">All-in-One Radiology Platform</span> for Smarter Healthcare</h3>
          <p class="text-center fw-medium mb-3 mb-md-5 pb-3">
            More than just a medical image storage system — TelePACS.
          </p>
          <div class="features-icon-wrapper row gx-0 gy-4 g-sm-5">
            <div class="col-lg-4 col-sm-6 text-center features-icon-box">
              <div class="features-icon mb-3">
                <img src="{{asset('assets/img/front-pages/icons/laptop-charging.png')}}" alt="laptop charging" />
              </div>
              <h5 class="mb-2">Intelligent Image Managementn</h5>
              <p class="features-icon-description">
                TelePACS supports various DICOM formats with an efficient compression system, ensuring that every data is stored in the best quality without filling up storage space.
            </div>
            <div class="col-lg-4 col-sm-6 text-center features-icon-box">
              <div class="features-icon mb-3">
                <img src="{{asset('assets/img/front-pages/icons/transition-up.png')}}" alt="transition up" />
              </div>
              <h5 class="mb-2">Seamless Integration</h5>
              <p class="features-icon-description">
               The process of collecting and distributing test results is automated — saving time, without manual errors, and ready to be accessed whenever needed.
              </p>
            </div>
            <div class="col-lg-4 col-sm-6 text-center features-icon-box">
              <div class="features-icon mb-3">
                <img src="{{asset('assets/img/front-pages/icons/edit.png')}}" alt="edit" />
              </div>
              <h5 class="mb-2">Data Security & Compliance</h5>
              <p class="features-icon-description">
                Each patient's data is protected with encryption and role-based access control.
              </p>
            </div>
          </div>
        </div>
      </section>
      <!-- Useful features: End -->

      <!-- Real customers reviews: Start -->
      {{-- <section id="tools" class="section-py bg-body landing-reviews pb-0">
        <div class="container">
          <h6 class="text-center fw-semibold d-flex justify-content-center align-items-center mb-4">
            <img
              src="{{asset('assets/img/front-pages/icons/section-tilte-icon.png')}}"
              alt="section title icon"
              class="me-2" />
            <span class="text-uppercase">Our Tech Tools</span>
          </h6>
          <h3 class="text-center mb-2"><span class="fw-bold">Our Essential Tools</span> for Development</h3>
          <p class="text-center fw-medium mb-3 mb-md-5">Explore the trusted tools we use to build, test, and deliver high-quality solutions.</p>
        </div>
        <div class="swiper-reviews-carousel overflow-hidden mb-5 pt-4">
          <div class="swiper" id="swiper-reviews">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-4.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Google Console</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-1.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>Materio is awesome, and I particularly enjoy knowing that if I get stuck on something.</p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">AWS Cloud</h6>
                      <p class="mb-0">Founder of Levis</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-3.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      This template is superior in so many ways. The code, the design, the regular updates, the
                      support.. It’s the whole package. Excellent Work.
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Niagahoster</h6>
                      <p class="mb-0">CTO of Airbnb</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-2.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      All the requirements for developers have been taken into consideration, so I’m able to build any
                      interface I want.
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Ngrok</h6>
                      <p class="mb-0">Founder of Continental</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-5.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Postman</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-4.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star-outline mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">DBeaver</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-1.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>Materio is awesome, and I particularly enjoy knowing that if I get stuck on something.</p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Dart Flutter</h6>
                      <p class="mb-0">Founder of Levis</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-3.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      This template is superior in so many ways. The code, the design, the regular updates, the
                      support.. It’s the whole package. Excellent Work.
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Java Springboot</h6>
                      <p class="mb-0">CTO of Airbnb</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-2.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      All the requirements for developers have been taken into consideration, so I’m able to build any
                      interface I want.
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star-outline mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">PHP Laravel</h6>
                      <p class="mb-0">Founder of Continental</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center h-100">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-5.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Python</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-4.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Xmind</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-1.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>Materio is awesome, and I particularly enjoy knowing that if I get stuck on something.</p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Whimsical</h6>
                      <p class="mb-0">Founder of Levis</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-3.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      This template is superior in so many ways. The code, the design, the regular updates, the
                      support.. It’s the whole package. Excellent Work.
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Github</h6>
                      <p class="mb-0">CTO of Airbnb</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-2.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      All the requirements for developers have been taken into consideration, so I’m able to build any
                      interface I want.
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Discord</h6>
                      <p class="mb-0">Founder of Continental</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-5.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Twilio</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="card h-100">
                  <div class="card-body text-body d-flex flex-column justify-content-between text-center">
                    <div class="mb-3">
                      <img
                        src="{{asset('assets/img/front-pages/branding/logo-5.png')}}"
                        alt="client logo"
                        class="client-logo img-fluid" />
                    </div>
                    <p>
                      “I've never used a theme as versatile and flexible as Vuexy. It's my go to for building dashboard
                      sites on almost any project.”
                    </p>
                    <div class="text-warning mb-3">
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                      <i class="tf-icons mdi mdi-star mdi-24px"></i>
                    </div>
                    <div>
                      <h6 class="mb-1">Xendit</h6>
                      <p class="mb-0">Founder of Hubspot</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div> --}}
        {{-- <hr class="m-0" /> --}}
        {{-- <div class="container">
          <div class="swiper-logo-carousel py-4 my-lg-2">
            <div class="swiper" id="swiper-clients-logos">
              <div class="swiper-wrapper"> --}}
                {{-- <div class="swiper-slide">
                  <img
                    src="{{asset('assets/img/front-pages/branding/logo-1-light.png')}}"
                    alt="client logo"
                    class="client-logo"
                    data-app-light-img="front-pages/branding/logo-1-light.png"
                    data-app-dark-img="front-pages/branding/logo-1-dark.png" />
                </div>
                <div class="swiper-slide">
                  <img
                    src="{{asset('assets/img/front-pages/branding/logo-2-light.png')}}"
                    alt="client logo"
                    class="client-logo"
                    data-app-light-img="front-pages/branding/logo-2-light.png"
                    data-app-dark-img="front-pages/branding/logo-2-dark.png" />
                </div>
                <div class="swiper-slide">
                  <img
                    src="{{asset('assets/img/front-pages/branding/logo-3-light.png')}}"
                    alt="client logo"
                    class="client-logo"
                    data-app-light-img="front-pages/branding/logo-3-light.png"
                    data-app-dark-img="front-pages/branding/logo-3-dark.png" />
                </div>
                <div class="swiper-slide">
                  <img
                    src="{{asset('assets/img/front-pages/branding/logo-4-light.png')}}"
                    alt="client logo"
                    class="client-logo"
                    data-app-light-img="front-pages/branding/logo-4-light.png"
                    data-app-dark-img="front-pages/branding/logo-4-dark.png" />
                </div>
                <div class="swiper-slide">
                  <img
                    src="{{asset('assets/img/front-pages/branding/logo-5-light.png')}}"
                    alt="client logo"
                    class="client-logo"
                    data-app-light-img="front-pages/branding/logo-5-light.png"
                    data-app-dark-img="front-pages/branding/logo-5-dark.png" />
                </div> --}}
              {{-- </div>
            </div>
          </div>
        </div>
      </section> --}}
      <!-- Real customers reviews: End -->

      <!-- CTA: Start -->
<section id="community" class="section-py border border-2 landing-cta p-lg-0 pb-0">
  <div class="container">
    <div class="row align-items-center gy-5 gy-lg-0">
      <div class="col-lg-6 text-center text-lg-start">
        <h6 class="h2 text-primary fw-bold mb-1">Connect and Collaborate Smarter</h6>
        <p class="fw-medium mb-4">
          With TelePACS, medical personnel can share knowledge, discuss radiology results, 
          and improve competency through seamless digital collaboration.
        </p>
        <a 
          href="https://wa.me/6285708251737" 
          class="btn btn-primary d-inline-flex align-items-center"
          target="_blank"
        >
          <i class="mdi mdi-whatsapp me-2 text-white"></i>
          <span class="text-white">Contact Admin via WhatsApp</span>
        </a>
      </div>
      <div class="col-lg-6 pt-lg-5 text-center">
        <img
          src="{{ asset('assets/img/front-pages/landing-page/cta-dashboard3.png') }}"
          alt="cta dashboard"
          class="img-fluid"
        />
      </div>
    </div>
  </div>
</section>
<!-- CTA: End -->

      <!-- FAQ: Start -->
<section id="faq" class="section-py bg-body landing-faq">
  <div class="container bg-icon-right">
    <h6 class="text-center fw-semibold d-flex justify-content-center align-items-center mb-4">
      <img
        src="{{asset('assets/img/front-pages/icons/section-tilte-icon.png')}}"
        alt="section title icon"
        class="me-2" />
      <span class="text-uppercase">FAQ</span>
    </h6>
    <h3 class="text-center mb-2">Frequently Asked<span class="fw-bold"> Questions</span></h3>
    <p class="text-center fw-medium mb-3 mb-md-5 pb-3">
      Find quick answers about TelePACS — the smart, secure, and efficient digital radiology platform.
    </p>

    <div class="row gy-5">
      <div class="col-lg-5">
        <div class="text-center">
          <img
            src="{{asset('assets/img/front-pages/landing-page/sitting-girl-with-laptop2.png')}}"
            alt="faq telepacs illustration"
            class="faq-image" />
        </div>
      </div>

      <div class="col-lg-7">
        <div class="accordion" id="accordionFront">
          <!-- FAQ 1 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="head-One">
              <button
                type="button"
                class="accordion-button"
                data-bs-toggle="collapse"
                data-bs-target="#accordionOne"
                aria-expanded="true"
                aria-controls="accordionOne">
                What is TelePACS?
              </button>
            </h2>
            <div id="accordionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFront">
              <div class="accordion-body">
                TelePACS (Telemedicine Picture Archiving and Communication System) is a cloud-based radiology system
                that allows hospitals and doctors to store, access, and share DICOM images securely.
                The system replaces physical CDs with a faster and safer digital platform accessible anytime, anywhere.
              </div>
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="head-Two">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionTwo"
                aria-expanded="false"
                aria-controls="accordionTwo">
                Who can access TelePACS?
              </button>
            </h2>
            <div
              id="accordionTwo"
              class="accordion-collapse collapse"
              aria-labelledby="headingTwo"
              data-bs-parent="#accordionFront">
              <div class="accordion-body">
                Access is restricted to authorized users such as radiologists, doctors, and hospital administrators.
                Each user has a secure login with role-based access control to ensure data privacy and patient confidentiality.
              </div>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="head-Three">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionThree"
                aria-expanded="false"
                aria-controls="accordionThree">
                How does TelePACS handle patient data securely?
              </button>
            </h2>
            <div
              id="accordionThree"
              class="accordion-collapse collapse"
              aria-labelledby="headingThree"
              data-bs-parent="#accordionFront">
              <div class="accordion-body">
                All patient data is encrypted during transmission and storage.
                Access to sensitive medical records follows hospital-level security standards and is logged for audit tracking.
                Additionally, system backups ensure data integrity and disaster recovery readiness.
              </div>
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="head-Four">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionFour"
                aria-expanded="false"
                aria-controls="accordionFour">
                Can TelePACS be integrated with hospital systems?
              </button>
            </h2>
            <div
              id="accordionFour"
              class="accordion-collapse collapse"
              aria-labelledby="headingFour"
              data-bs-parent="#accordionFront">
              <div class="accordion-body">
                Yes, TelePACS supports integration with Hospital Information Systems (HIS) and Electronic Medical Records (EMR)
                using standardized APIs. This allows automatic synchronization of patient data and seamless workflow across departments.
              </div>
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="accordion-item">
            <h2 class="accordion-header" id="head-Five">
              <button
                type="button"
                class="accordion-button collapsed"
                data-bs-toggle="collapse"
                data-bs-target="#accordionFive"
                aria-expanded="false"
                aria-controls="accordionFive">
                How can I contact the TelePACS support team?
              </button>
            </h2>
            <div
              id="accordionFive"
              class="accordion-collapse collapse"
              aria-labelledby="headingFive"
              data-bs-parent="#accordionFront">
              <div class="accordion-body">
                You can contact our TelePACS support team directly via WhatsApp at 
                <a href="https://wa.me/6285708251737" target="_blank" class="text-primary fw-semibold">+62 857-0825-1737</a>
                or email us at <a href="mailto:support@telepacs.com" class="text-primary fw-semibold">support@telepacs.com</a>.
                Our team is ready to assist hospitals, radiologists, and patients for technical or operational support.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- FAQ: End -->


    <!-- / Sections:End -->

    <!-- Footer: Start -->
    <footer class="landing-footer">
      <div class="footer-top">
        <div class="container">
          <div class="row gx-0 gy-4 g-md-5">
            <div class="col-lg-5">
              <a href="{{ url('/') }}" class="app-brand-link mb-4">
                <span class="app-brand-logo demo me-2">
                  <span style="color: #9055fd">
                    <svg width="30" height="24" viewBox="0 0 250 196" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M12.3002 1.25469L56.655 28.6432C59.0349 30.1128 60.4839 32.711 60.4839 35.5089V160.63C60.4839 163.468 58.9941 166.097 56.5603 167.553L12.2055 194.107C8.3836 196.395 3.43136 195.15 1.14435 191.327C0.395485 190.075 0 188.643 0 187.184V8.12039C0 3.66447 3.61061 0.0522461 8.06452 0.0522461C9.56056 0.0522461 11.0271 0.468577 12.3002 1.25469Z"
                        fill="currentColor" />
                      <path
                        opacity="0.077704"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M0 65.2656L60.4839 99.9629V133.979L0 65.2656Z"
                        fill="black" />
                      <path
                        opacity="0.077704"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M0 65.2656L60.4839 99.0795V119.859L0 65.2656Z"
                        fill="black" />
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M237.71 1.22393L193.355 28.5207C190.97 29.9889 189.516 32.5905 189.516 35.3927V160.631C189.516 163.469 191.006 166.098 193.44 167.555L237.794 194.108C241.616 196.396 246.569 195.151 248.856 191.328C249.605 190.076 250 188.644 250 187.185V8.09597C250 3.64006 246.389 0.027832 241.935 0.027832C240.444 0.027832 238.981 0.441882 237.71 1.22393Z"
                        fill="currentColor" />
                      <path
                        opacity="0.077704"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M250 65.2656L189.516 99.8897V135.006L250 65.2656Z"
                        fill="black" />
                      <path
                        opacity="0.077704"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M250 65.2656L189.516 99.0497V120.886L250 65.2656Z"
                        fill="black" />
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M12.2787 1.18923L125 70.3075V136.87L0 65.2465V8.06814C0 3.61223 3.61061 0 8.06452 0C9.552 0 11.0105 0.411583 12.2787 1.18923Z"
                        fill="currentColor" />
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M12.2787 1.18923L125 70.3075V136.87L0 65.2465V8.06814C0 3.61223 3.61061 0 8.06452 0C9.552 0 11.0105 0.411583 12.2787 1.18923Z"
                        fill="white"
                        fill-opacity="0.15" />
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M237.721 1.18923L125 70.3075V136.87L250 65.2465V8.06814C250 3.61223 246.389 0 241.935 0C240.448 0 238.99 0.411583 237.721 1.18923Z"
                        fill="currentColor" />
                      <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M237.721 1.18923L125 70.3075V136.87L250 65.2465V8.06814C250 3.61223 246.389 0 241.935 0C240.448 0 238.99 0.411583 237.721 1.18923Z"
                        fill="white"
                        fill-opacity="0.3" />
                    </svg>
                  </span>
                </span>
                <span class="app-brand-text demo footer-link fw-bold">TelePACS</span>
              </a>
              <p class="footer-text footer-logo-description mb-4">
                TelePACS is a cloud-based digital radiology platform developed in the PPSI 25.1 course to support modern healthcare innovation.
              </p>
              {{-- <form>
                <div class="d-flex mt-2 gap-3">
                  <div class="form-floating form-floating-outline w-px-250">
                    <input type="text" class="form-control bg-transparent" id="newsletter-1" placeholder="Your email" />
                    <label for="newsletter-1">Subscribe to newsletter</label>
                  </div>
                  <button type="submit" class="btn btn-primary">Subscribe</button>
                </div>
              </form> --}}
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <h6 class="footer-title mb-4">Digital Radiology System</h6>
              <ul class="list-unstyled mb-0">
                <li class="mb-3">
                  <a href="#!"  class="footer-link">Cloud Storage Integration</a>
                </li>
                {{-- <li>
                  <a href="#!"  class="footer-link">Secure Access for Hospitals</a>
                </li> --}}
              </ul>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <h6 class="footer-title mb-4">Important Link</h6>
              <ul class="list-unstyled mb-0">
               <li class="mb-3">
                <a href="{{ route('login') }}" class="footer-link">Admin Panel</a>
                {{-- <span class="badge rounded-pill bg-primary ms-2">New</span> --}}
              </li>
              </ul>
            </div>
            <div class="col-lg-3 col-md-4">
              <h6 class="footer-title mb-4">Contact</h6>
              <p class="footer-text mb-1">
               Need support? Contact us:
               </p>
              <p class="footer-text mb-0">
              <i class="mdi mdi-whatsapp text-primary me-1"></i>
              <a href="https://wa.me/6285708251737" target="_blank" class="footer-link">+62 857-0825-1737</a>
            </p>
            <p class="footer-text mb-0">
              <i class="mdi mdi-email-outline text-primary me-1"></i>
              <a href="mailto:support@telepacs.com" class="footer-link">support@telepacs.com</a>
            </p>
          </div>
          </div>
        </div>
      </div>
      <div class="footer-bottom py-3">
        <div
          class="container d-flex flex-wrap justify-content-between flex-md-row flex-column text-center text-md-start">
          <div class="mb-2 mb-md-0">
            <span class="footer-text">
              ©
              <script>
                document.write(new Date().getFullYear());
              </script>
              Developer. All rights reserved.
            </span>
          </div>
          <div>
            {{-- <a href="https://github.com/themeselection" class="footer-link me-2" 
              ><i class="mdi mdi-github"></i
            ></a>
            <a href="https://www.facebook.com/ThemeSelections/" class="footer-link me-2" 
              ><i class="mdi mdi-facebook"></i
            ></a>
            <a href="https://twitter.com/Theme_Selection" class="footer-link me-2" 
              ><i class="mdi mdi-twitter"></i
            ></a>
            <a href="https://www.instagram.com/themeselection/" class="footer-link" 
              ><i class="mdi mdi-instagram"></i
            ></a> --}}
          </div>
        </div>
      </div>
    </footer>
    <!-- Footer: End -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{asset('assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/node-waves/node-waves.js')}}"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{asset('assets/vendor/libs/nouislider/nouislider.js')}}"></script>
    <script src="{{asset('assets/vendor/libs/swiper/swiper.js')}}"></script>

    <!-- Main JS -->
    <script src="{{asset('assets/js/front-main.js')}}"></script>

    <!-- Page JS -->
    <script src="{{asset('assets/js/front-page-landing.js')}}"></script>
  </body>
</html>
