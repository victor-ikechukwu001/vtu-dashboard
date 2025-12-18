<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact Us - VtuXpress</title>
  <link rel="icon" href="{{ asset('assets/img/vtu_logo.png') }}" type="image/png">

   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/contact.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
</head>
<body>

    <!-- <div id="loader-wrapper">
  <div class="loader">
    <div class="ring"></div>
    <span class="text">VtuXpress</span>
  </div>
</div> -->

    <nav class="navbar navbar-expand-lg fixed-top">
                  <div class="container">
                         <a class="navbar-brand" href="#">VtuXpress</a>
                             <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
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
    <h1 class="display-4 fw-bold">Get in Touch with VtuXpress</h1>
    <p class="lead">Your trusted platform for fast, reliable airtime, data & utility payments</p>
  </div>
</header>


  <!-- Contact Section -->
  <section class="contact-section py-5">
    <div class="container">
      <h2 class="text-center mb-4" data-aos="fade-down">Get in Touch</h2>
      <p class="text-center mb-5 lead" data-aos="fade-down" data-aos-delay="100">We're here to help you with all your VTU needs.</p>

      <div class="row g-5">
        <!-- Contact Info -->
        <div class="col-md-6" data-aos="fade-right">
          <div class="contact-info mb-4">
            <h5><i class="fas fa-map-marker-alt me-2 text-primary"></i> Address</h5>
            <p>123 VTU Street, Lagos, Nigeria</p>
          </div>
          <div class="contact-info mb-4">
            <h5><i class="fas fa-envelope me-2 text-primary"></i> Email</h5>
            <p>support@vtuxpress.com</p>
          </div>
          <div class="contact-info mb-4">
            <h5><i class="fas fa-phone me-2 text-primary"></i> Phone</h5>
            <p>+234 800 123 4567</p>
          </div>
        </div>

        <!-- Contact Form -->
        <div class="col-md-6" data-aos="fade-left" data-aos-delay="200">
          <form id="contactForm">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="name" required />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" class="form-control" id="email" required />
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Your Message</label>
              <textarea class="form-control" id="message" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Message</button>
          </form>
        </div>
      </div>

      <!-- Optional: Google Map -->
      <div class="mt-5" data-aos="zoom-in">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.9818821621993!2d3.379205075316282!3d7.1454027928724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x10399361a8c86bf1%3A0x453f2449899d31f2!2sNigeria!5e0!3m2!1sen!2sng!4v1694282297657!5m2!1sen!2sng"
          width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
        </iframe>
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


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="../asssets/js/index.js"></script>
  <script>
    AOS.init();
    
    // Simple form submission
    document.getElementById("contactForm").addEventListener("submit", function (e) {
      e.preventDefault();
      alert("Your message has been submitted successfully!");
      this.reset();
    });
  </script>
   <script>
  document.getElementById("copyright-year").textContent = new Date().getFullYear();
</script>
</body>
</html>
