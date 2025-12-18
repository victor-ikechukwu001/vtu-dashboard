@extends('layouts.register')

@section('content')

 <div class="auth-box" data-aos="fade-up">
      <!-- Left Image -->
      <div class="auth-img d-none d-md-block">
         <img src="{{ asset('assets/img/vtu_logo.png') }}" alt="Login Image" class="img-fluid" style="height: 100%; width: 100%; object-fit: cover;">
      </div>

      <!-- Right Form -->
      <div class="auth-form">
        <h3 class="mb-4 fw-bold text-center">Create Your VtuXpress Account</h3>
        <form  method="POST" action="{{ route('register') }}" id="registerForm">
              @csrf
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus />
            @error('name')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" />
             @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>
          <!-- <div class="mb-3 position-relative">
            <label class="form-label">Password</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password"/>
            <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted" id="togglePassword" style="cursor: pointer;"></i>
             @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
          </div>


          <div class="mb-3 position-relative">
            <label class="form-label">Confirm Password</label>
            <input  id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password"/>
            <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted" id="togglePassword" style="cursor: pointer;"></i>
          </div>
          <button type="submit" class="btn btn-primary w-100">Sign Up</button>
           {{ __('Register') }} -->

            <!-- Password Field -->
<div class="mb-3 position-relative">
  <label class="form-label">Password</label>
  <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" />
  <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted" id="togglePassword" style="cursor: pointer;"></i>
  @error('password')
    <span class="invalid-feedback" role="alert">
      <strong>{{ $message }}</strong>
    </span>
  @enderror
</div>

<!-- Confirm Password Field -->
<div class="mb-3 position-relative">
  <label class="form-label">Confirm Password</label>
  <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" />
  <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3 text-muted" id="toggleConfirmPassword" style="cursor: pointer;"></i>
</div>

<button type="submit" class="btn btn-primary w-100">Sign Up</button>
{{ __('Register') }}

        </form>

        <div class="text-center mt-3">
          Already have an account? <a href="{{ route('login') }}" class="toggle-link">Log In</a>
        </div>
      </div>
    </div>
@endsection
