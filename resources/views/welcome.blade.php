<!DOCTYPE html>
<html lang="en" data-aos-easing="ease">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>VtuXpress</title>
<link rel="icon" href="{{ asset('assets/img/vtu_logo.png') }}" type="image/png">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/style.css" />
</head>
<body>

    <!-- Loader -->
<div id="loader-wrapper">
  <div class="loader">
    <div class="ring"></div>
    <span class="text">VtuXpress</span>
  </div>
</div>


  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <!-- <a class="navbar-brand" href="#">VtuXpress</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu"> -->

      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
    <img src="{{ asset('assets/img/vtu_logo.png') }}" alt="VtuXpress Logo" width="30" height="30">
    <span>VtuXpress</span>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">

    
</a>


         <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav ms-auto">
               <li class="nav-item"><a class="nav-link active" href="{{route('welcome')}}">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
              <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Account</a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ route('login') }}">Log In</a></li>
              <li><a class="dropdown-item" href="{{ route('register') }}">Sign Up</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Slider -->
<header class="hero-slider" id="hero">
  <div id="vtuCarousel" class="carousel slide" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#vtuCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
      <button type="button" data-bs-target="#vtuCarousel" data-bs-slide-to="1"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">
      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img src="../assets/img/group-young-african-friends-with-facemasks-using-their-phones-park.jpg" class="d-block w-100" alt="Airtime and Data Recharge">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-start h-100 px-4">
          <h1 class="display-4 fw-bold text-shadow" data-aos="fade-up" data-aos-delay="100">Instant Airtime & Data</h1>
          <p class="lead text-shadow" data-aos="fade-up" data-aos-delay="300">Recharge all networks quickly & securely with ease.</p>
          <a class="btn btn-danger mt-3 px-4 py-2 fw-semibold" href="#" data-aos="fade-up" data-aos-delay="500">Start Now</a>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <img src="../assets/img/group-young-african-friends-with-facemasks-using-their-phones-park.jpg" class="d-block w-100" alt="Bill Payments">
        <div class="carousel-caption d-flex flex-column justify-content-center align-items-start h-100 px-4">
          <h1 class="display-4 fw-bold text-shadow" data-aos="fade-up" data-aos-delay="100">TV & Electricity Bills</h1>
          <p class="lead text-shadow" data-aos="fade-up" data-aos-delay="300">Pay your bills seamlessly from anywhere.</p>
          <a class="btn btn-danger mt-3 px-4 py-2 fw-semibold" href="#" data-aos="fade-up" data-aos-delay="500">Get Started</a>
        </div>
      </div>
    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#vtuCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#vtuCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>
</header>




  <!-- Landing Section -->
 <section id="welcome" class="landing py-5 "style="background-color: #4dccf3dc;">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold text-white" data-aos="fade-down">Welcome to VtuXpress</h2>
    <p class="lead text-center mb-5 text-white" data-aos="fade-down" data-aos-delay="200">
      Airtime, Data, TV & Electricity — Fast and Easy!
    </p>

    <div class="row g-4">
      <!-- Airtime -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
        <div class="service-card shadow-sm text-center p-4 bg-white rounded-4 h-100">
          <div class="icon-circle bg-primary text-white mb-3">
            <i class="bi bi-phone fs-1"></i>
          </div>
          <h5 class="fw-semibold text-dark">Airtime</h5>
          <p class="text-muted">Recharge instantly.</p>
        </div>
      </div>

      <!-- Data -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
        <div class="service-card shadow-sm text-center p-4 bg-white rounded-4 h-100">
          <div class="icon-circle bg-success text-white mb-3">
            <i class="bi bi-wifi fs-1"></i>
          </div>
          <h5 class="fw-semibold text-dark">Data</h5>
          <p class="text-muted">Affordable packages.</p>
        </div>
      </div>

      <!-- TV Subscription -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
        <div class="service-card shadow-sm text-center p-4 bg-white rounded-4 h-100">
          <div class="icon-circle bg-warning text-white mb-3">
            <i class="bi bi-tv fs-1"></i>
          </div>
          <h5 class="fw-semibold text-dark">TV SUB</h5>
          <p class="text-muted">DStv, GOTV, Startimes.</p>
        </div>
      </div>

      <!-- Electricity -->
      <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
        <div class="service-card shadow-sm text-center p-4 bg-white rounded-4 h-100">
          <div class="icon-circle bg-danger text-white mb-3">
            <i class="bi bi-lightbulb fs-1"></i>
          </div>
          <h5 class="fw-semibold text-dark">Electricity</h5>
          <p class="text-muted">Pay NEPA bills.</p>
        </div>
      </div>
    </div>
  </div>
</section>


  <section class="offers py-5" style="background-color: #4dccf3dc;">
  <div class="container">
    <h3 class="text-center fw-bold text-white mb-5" data-aos="fade-down">Special Offers</h3>
    
    <div class="row g-4">
      <!-- Offer 1 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card border-0 shadow-sm h-100">
          <img src="../assets/img/download (1).jpeg" class="card-img-top rounded-top" alt="First recharge bonus">
          <div class="card-body text-center">
            <h5 class="card-title text-dark">First Recharge Bonus</h5>
            <p class="card-text text-muted">Get rewarded on your first recharge.</p>
          </div>
        </div>
      </div>

      <!-- Offer 2 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card border-0 shadow-sm h-100">
          <img src="../assets/img/download (2).jpeg" class="card-img-top rounded-top" alt="Discount on data bundles">
          <div class="card-body text-center">
            <h5 class="card-title text-dark">Data Bundle Discount</h5>
            <p class="card-text text-muted">Enjoy reduced prices on select data packages.</p>
          </div>
        </div>
      </div>

      <!-- Offer 3 -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card border-0 shadow-sm h-100">
          <img src="../assets/img/download (3).jpeg" class="card-img-top rounded-top" alt="Zero fee weekend">
          <div class="card-body text-center">
            <h5 class="card-title text-dark">Zero Fee Weekend</h5>
            <p class="card-text text-muted">Pay no extra charges on weekend transactions.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="testimonials py-5" style="background-color: #4dccf3dc;">
  <div class="container">
    <h3 class="text-center mb-5 text-white fw-bold" data-aos="fade-down">What Clients Are Saying</h3>

    <!-- Testimonial Wrapper -->
    <div class="scroll-container" id="testimonialScroll">
      <div class="scroll-content">
        <!-- CARD 1 -->
        <div class="card testimonial-card">
          <div class="card-body text-center">
            <img src="../assets/img/tesi1 (4).jpg" alt="Ada" class="rounded-circle mb-3" width="60" height="60">
            <p class="fst-italic">"VtuXpress is so fast and reliable!"</p>
            <h6 class="fw-bold mb-0">Ada</h6>
            <small class="text-muted">Lagos</small>
          </div>
        </div>
        <!-- CARD 2 -->
        <div class="card testimonial-card">
          <div class="card-body text-center">
            <img src="../assets/img/tesi1 (3).jpg" alt="Emeka" class="rounded-circle mb-3" width="60" height="60">
            <p class="fst-italic">"Never had any issue paying bills."</p>
            <h6 class="fw-bold mb-0">Emeka</h6>
            <small class="text-muted">Abuja</small>
          </div>
        </div>
        <!-- CARD 3 -->
        <div class="card testimonial-card">
          <div class="card-body text-center">
            <img src="../assets/img/tesi1 (2).jpg" alt="Tolu" class="rounded-circle mb-3" width="60" height="60">
            <p class="fst-italic">"Very easy to use, I love the speed."</p>
            <h6 class="fw-bold mb-0">Tolu</h6>
            <small class="text-muted">PH</small>
          </div>
        </div>

        <!-- Repeat cards to create seamless loop -->
        <div class="card testimonial-card">
          <div class="card-body text-center">
            <img src="../assets/img/tesi1 (1).jpg" alt="Repeat" class="rounded-circle mb-3" width="60" height="60">
            <p class="fst-italic">"VtuXpress just works. Period."</p>
            <h6 class="fw-bold mb-0">Joy</h6>
            <small class="text-muted">Kano</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Footer -->
<footer class="text-light py-5" style="background-image: linear-gradient(90deg, #043644, #34659b);">
  <div class="container">
    <div class="row align-items-start">

      <!-- Logo and Socials -->
      <div class="col-12 col-md-4 mb-4 text-center text-md-start" data-aos="fade-up">
        <!-- Logo and Brand -->
        <div class="footer-brand d-flex align-items-center gap-2 mb-3">
          <a href="{{ route('welcome') }}" class="d-flex align-items-center text-white text-decoration-none">
            <img src="{{ asset('assets/img/vtu_logo.png') }}" alt="VtuXpress" width="30" height="30">

            <span class="ms-2 fs-5">VtuXpress</span>
          </a>
        </div>

        <!-- Social Icons -->
        <ul class="list-inline mt-3">
          <li class="list-inline-item">
            <a href="#" class="text-light fs-5 me-2"><i class="fab fa-facebook-f"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="#" class="text-light fs-5 me-2"><i class="fab fa-twitter"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="#" class="text-light fs-5 me-2"><i class="fab fa-google-plus-g"></i></a>
          </li>
          <li class="list-inline-item">
            <a href="#" class="text-light fs-5"><i class="fab fa-linkedin-in"></i></a>
          </li>
        </ul>

        <!-- Copyright -->
        <p class="small text-white mt-3 mb-0">
          VtuXpress &copy; <span id="copyright-year"></span>.
          Design by <a href="#" class="text-light">kiba-dev</a>
        </p>
      </div>

      <!-- Newsletter -->
      <div class="col-12 col-md-4 mb-4 text-center text-md-start" data-aos="fade-up" data-aos-delay="200">
        <h6 class="text-uppercase text-white mb-3">Newsletter</h6>
        <p class="small text-white">Stay updated with our latest offers. Enter your email to subscribe.</p>
        <form class="d-flex flex-column flex-sm-row justify-content-center justify-content-md-start">
          <input type="email" class="form-control me-sm-2 mb-2 mb-sm-0" placeholder="Your email" required>
          <button class="btn btn-primary" type="submit">Subscribe</button>
        </form>
      </div>

      <!-- Quick Links -->
      <div class="col-12 col-md-4 mb-4 text-center text-md-start" data-aos="fade-left" data-aos-delay="400">
        <h6 class="text-uppercase text-white mb-3">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a href="index.html" class="text-white text-decoration-none">Home</a></li>
          <li><a href="about.html" class="text-white text-decoration-none">About</a></li>
          <li><a href="services.html" class="text-white text-decoration-none">Services</a></li>
          <li><a href="contact.html" class="text-white text-decoration-none">Contact</a></li>
        </ul>
      </div>

    </div>
  </div>
</footer>




  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>
  <script src="../assets/js/index.js"></script>
  <script>
    AOS.init({ duration: 800, once: true });
    new Swiper('.swiper-container', {
      loop: true, autoplay: { delay: 5000 },
      navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
      pagination: { el: '.swiper-pagination', clickable: true },
      effect: 'fade',
    });
    document.addEventListener('DOMContentLoaded', () => {
      const el = document.querySelector('.owl-carousel');
      if (el) {
        $(el).owlCarousel({
          items: 3, loop: true, margin: 20,
          autoplay: true, autoplayTimeout: 4000,
          responsive:{ 0:{items:1},576:{items:2},992:{items:3} }
        });
      }
    });
  </script>

  <script>
  document.getElementById("copyright-year").textContent = new Date().getFullYear();
</script>

</body>
</html>
