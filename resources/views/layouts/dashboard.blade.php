<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VtuXpress Dashboard</title>
  <link rel="icon" href="{{ asset('assets/img/vtu_logo.png') }}" type="image/png">
  
  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />

  <style>
    body {
      margin: 0;
      background-color: #f8f9fa;
    }

    .navbar {
      background-color: #043644;
    }

    .navbar-brand,
    .navbar-text {
      color: #fff !important;
    }

    .sidebar {
      background: linear-gradient(180deg, #043644, #34659b);
      color: white;
      min-height: 100vh;
      padding-top: 1rem;
      width: 250px;
      position: fixed;
      top: 56px; /* height of navbar */
      left: 0;
      overflow-y: auto;
    }

    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    .content-wrapper {
      margin-left: 250px;
      padding: 2rem;
      padding-top: 80px;
    }

    @media (max-width: 768px) {
      .sidebar {
        position: fixed;
        width: 200px;
        left: -200px;
        transition: 0.3s;
        z-index: 1050;
      }

      .sidebar.active {
        left: 0;
      }

      .content-wrapper {
        margin-left: 0;
        padding-top: 100px;
      }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container-fluid">
      <button class="btn btn-outline-light d-md-none me-3" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
      </button>
      <a class="navbar-brand fw-bold" href="#">VtuXpress</a>
      <span class="navbar-text ms-auto">
        Welcome, {{ Auth::user()->name }}
      </span>
    </div>
  </nav>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <a href="{{ route('dashboard') }}"><i class="fas fa-home me-2"></i> Dashboard</a>
    <a href="{{ route('wallet.index') }}"><i class="fas fa-wallet me-2"></i> Wallet</a>
    <a href="{{ route('airtimes.index') }}"><i class="fas fa-phone me-2"></i> Airtime</a>
    <a href="{{ route('data.index') }}"><i class="fas fa-wifi me-2"></i> Data</a>
    <a href="{{ route('electricities.index') }}"><i class="fas fa-bolt me-2"></i> Electricity</a>
    <a href="{{ route('cables.index') }}"><i class="fas fa-tv me-2"></i> Cable TV</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
      <i class="fas fa-sign-out-alt me-2"></i> Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
  </div>

  <!-- Main Content -->
  <div class="content-wrapper">
    @yield('content')
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init();

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('active');
    }
  </script>

</body>
</html>
