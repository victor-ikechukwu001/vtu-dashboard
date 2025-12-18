<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign Up - VtuXpress</title>
  <link rel="icon" href="{{ asset('assets/img/vtu_logo.png') }}" type="image/png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
    }

    .auth-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .auth-box {
      background: #ffffff;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.08);
      border-radius: 12px;
      overflow: hidden;
      max-width: 900px;
      width: 100%;
      display: flex;
      flex-wrap: wrap;
    }

    .auth-img {
      background: url('img/auth-bg.jpg') center/cover no-repeat;
      flex: 1;
      min-height: 400px;
    }

    .auth-form {
      flex: 1;
      padding: 3rem;
    }

    .form-control:focus {
      box-shadow: none;
      border-color: #043644;
    }

    .btn-primary {
      background-color: #043644;
      border-color: #043644;
    }

    .btn-primary:hover {
      background-color: #34659b;
      border-color: #34659b;
    }

    .toggle-link {
      text-decoration: none;
      font-size: 0.9rem;
      color: #043644;
    }
  </style>
</head>
<body>

  <div class="auth-wrapper">
   @yield('content')
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();

    // Toggle password
    // const togglePassword = document.getElementById("togglePassword");
    // const password = document.getElementById("password");

    // togglePassword.addEventListener("click", function () {
    //   const type = password.getAttribute("type") === "password" ? "text" : "password";
    //   password.setAttribute("type", type);
    //   this.classList.toggle("fa-eye-slash");
    // });

    
  // Toggle Password
  const togglePassword = document.getElementById("togglePassword");
  const password = document.getElementById("password");

  togglePassword.addEventListener("click", function () {
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
  });

  // Toggle Confirm Password
  const toggleConfirmPassword = document.getElementById("toggleConfirmPassword");
  const confirmPassword = document.getElementById("password-confirm");

  toggleConfirmPassword.addEventListener("click", function () {
    const type = confirmPassword.getAttribute("type") === "password" ? "text" : "password";
    confirmPassword.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
  });



    // Handle form
    // document.getElementById("registerForm").addEventListener("submit", function (e) {
    //   e.preventDefault();
    //   alert("Account created successfully!");
    //   this.reset();
    // });
  </script>
</body>
</html>
