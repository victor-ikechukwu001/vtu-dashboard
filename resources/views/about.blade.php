<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us | VtuXpress</title>
  <link rel="icon" href="{{ asset('assets/img/vtu_logo.png') }}" type="image/png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
  <link rel="stylesheet" href="{{ asset('assets/css/about.css') }}">

</head>
<body>

    <div id="loader-wrapper">
  <div class="loader">
    <div class="ring"></div>
    <span class="text">VtuXpress</span>
  </div>
</div>

<nav class="navbar navbar-expand-lg fixed-top">
                  <div class="container">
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

<!-- Header -->
<header class="about-header text-white d-flex align-items-center justify-content-center">
  <div class="text-center" data-aos="fade-down">
    <h1 class="display-4 fw-bold">About VtuXpress</h1>
    <p class="lead">Your trusted platform for fast, reliable airtime, data & utility payments</p>
  </div>
</header>

<!-- About Content -->
<section class="about-section py-5">
  

  <div class="container my-5">
  <div class="row align-items-stretch">
    
    <!-- Image Column -->
    <div class="col-md-6 d-flex justify-content-center align-items-center" data-aos="fade-right">
      <img src="{{ asset('assets/img/tesi1 (1).jpg') }}" 
           alt="VtuXpress Logo" 
           class="img-fluid h-100 w-100 object-fit-cover rounded" 
           style="max-height: 100%; object-fit: cover;">
    </div>

    <!-- Text Column -->
    <div class="col-md-6  p-4 d-flex flex-column justify-content-center" data-aos="fade-left">
      <h2 class="mb-3">Who We Are</h2>
      <p>
        VtuXpress is a Nigerian-based digital solution provider offering seamless recharge and utility bill payment services.
        We aim to make daily financial transactions easier, faster, and more secure for individuals and businesses.
      </p>
      <ul class="list-unstyled">
        <li><i class="fas fa-check-circle text-primary me-2"></i> Instant Airtime & Data Recharge</li>
        <li><i class="fas fa-check-circle text-primary me-2"></i> Affordable TV Subscriptions</li>
        <li><i class="fas fa-check-circle text-primary me-2"></i> Pay Electricity Bills Anytime</li>
      </ul>
    </div>

  </div>
</div>

</section>

<!-- Mission & Vision -->
<section class="mission-vision py-5 bg-light">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6" data-aos="zoom-in">
        <div class="p-4 bg-white shadow rounded h-100">
          <h3 class="text-primary">Our Mission</h3>
          <p>To provide Nigerians with the most efficient and convenient platform for handling digital payments, anytime, anywhere.</p>
        </div>
      </div>
      <div class="col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="p-4 bg-white shadow rounded h-100">
          <h3 class="text-primary">Our Vision</h3>
          <p>To be the leading VTU and bill payment provider in Africa by delivering quality service and user satisfaction.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team -->
<section class="team py-5">
  <div class="container text-center">
    <h2 class="mb-4" data-aos="fade-down">Meet Our Team</h2>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4" data-aos="fade-up">
        <div class="card border-0 shadow text-center">
          <img src="{{ asset('assets/img/handsome-man-spending-time-outdoors-using-modern-smartphone.jpg') }}" class="card-img-top" alt="Team Member">
          <div class="card-body">
            <h5 class="card-title">Victor Ikechukwu</h5>
            <p class="card-text text-muted">Founder & Lead Developer</p>
          </div>
        </div>
      </div>
      <!-- Add more team members as needed -->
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
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="../assets/js/index.js"></script>
<script>
  AOS.init();
</script>
 <script>
  document.getElementById("copyright-year").textContent = new Date().getFullYear();
</script>
</body>
</html>
