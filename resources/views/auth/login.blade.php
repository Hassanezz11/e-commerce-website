@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4" style="background: var(--warm-white);">
                <div class="card-header text-center rounded-top-4 fw-bold"
                     style="background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta)); color: #fff; font-size: 1.7rem;">
                    {{ __('Welcome Back') }}
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: var(--primary-orange-dark); font-weight: 600;">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror rounded-pill"
                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                   style="background: var(--off-white); border: 1px solid var(--primary-orange-light);">
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label" style="color: var(--primary-orange-dark); font-weight: 600;">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror rounded-pill"
                                   name="password" required autocomplete="current-password"
                                   style="background: var(--off-white); border: 1px solid var(--primary-orange-light);">
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-lg rounded-pill fw-bold"
                                    style="background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta)); color: #fff; border: none; box-shadow: 0 2px 8px rgba(230,126,80,0.12); transition: var(--transition-smooth);">
                                {{ __('Login') }}
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center rounded-bottom-4" style="border-radius: 0 0 1rem 1rem;">
                    <small>
                        Don't have an account?
                        <a href="{{ route('register') }}" class="fw-bold" style="color: var(--primary-orange); text-decoration: underline;">Register</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
