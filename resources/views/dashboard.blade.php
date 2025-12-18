@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
  <h2 class="mb-4">Welcome, {{ Auth::user()->name }} 👋</h2>
  
  <div class="row g-4">

    <!-- Wallet Card -->
<div class="col-md-3">
  <div class="card shadow-sm border-0" data-aos="fade-up">
    <div class="card-body text-center">
      <i class="fas fa-wallet fa-2x text-secondary mb-3"></i>
      <h5 class="card-title">Wallet</h5>
      <p class="card-text">
        Balance: ₦{{ number_format(Auth::user()->wallet->balance ?? 0, 2) }}
      </p>
      <a href="{{ route('wallet.index') }}" class="btn btn-sm btn-secondary">View Wallet</a>
    </div>
  </div>
</div>

    <!-- Airtime Card -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0" data-aos="fade-up">
        <div class="card-body text-center">
          <i class="fas fa-phone fa-2x text-primary mb-3"></i>
          <h5 class="card-title">Airtime</h5>
          <p class="card-text">Buy airtime for any network.</p>
          <a href="{{ route('airtimes.index') }}" class="btn btn-sm btn-primary">Recharge</a>
        </div>
      </div>
    </div>

    <!-- Data Card -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0" data-aos="fade-up" data-aos-delay="100">
        <div class="card-body text-center">
          <i class="fas fa-wifi fa-2x text-success mb-3"></i>
          <h5 class="card-title">Data</h5>
          <p class="card-text">Affordable data plans available.</p>
          <a href="{{ route('data.index') }}" class="btn btn-sm btn-success">Buy Data</a>
        </div>
      </div>
    </div>

    <!-- Electricity Card -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0" data-aos="fade-up" data-aos-delay="200">
        <div class="card-body text-center">
          <i class="fas fa-bolt fa-2x text-warning mb-3"></i>
          <h5 class="card-title">Electricity</h5>
          <p class="card-text">Pay NEPA bills with ease.</p>
          <a href="{{ route('electricities.index') }}" class="btn btn-sm btn-warning text-white">Pay Bill</a>
        </div>
      </div>
    </div>

    <!-- Cable TV Card -->
    <div class="col-md-3">
      <div class="card shadow-sm border-0" data-aos="fade-up" data-aos-delay="300">
        <div class="card-body text-center">
          <i class="fas fa-tv fa-2x text-info mb-3"></i>
          <h5 class="card-title">Cable TV</h5>
          <p class="card-text">Subscribe to DStv, GOtv, or Startimes.</p>
          <a href="{{ route('cables.index') }}" class="btn btn-sm btn-info text-white">Subscribe</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
