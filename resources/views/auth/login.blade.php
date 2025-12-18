@extends('layouts.login')

@section('content')
<div class="auth-box" data-aos="fade-up">
      <!-- Left Image -->
      <div class="auth-img d-none d-md-block">
         <img src="{{ asset('assets/img/vtu_logo.png') }}" alt="Login Image" class="img-fluid" style="height: 100%; width: 100%; object-fit: cover;">
      </div>

      <!-- Right Form -->
      <div class="auth-form">
        <h3 class="mb-4 fw-bold text-center">Log In to VtuXpress</h3>

        <form  method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus />
        @error('email')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
          </div>

          <div class="mb-3 position-relative">
            <label class="form-label">Password</label>
            <input  id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" />
            <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted" id="togglePassword" style="cursor: pointer;"></i>
             @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>

          <div class="text-end mb-3">
            <a href="#" class="toggle-link">Forgot Password?</a>
          </div>
          <button type="submit" class="btn btn-primary w-100">Log In</button>
        </form>

        <div class="text-center mt-3">
          Don't have an account? <a href="{{ route('register') }}" class="toggle-link">Sign Up</a>
        </div>
      </div>
    </div>
@endsection
