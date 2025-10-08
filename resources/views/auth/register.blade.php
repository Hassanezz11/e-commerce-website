@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4" style="background: var(--warm-white);">
                <div class="card-header text-center rounded-top-4 fw-bold"
                     style="background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta)); color: #fff; font-size: 1.7rem;">
                    {{ __('Create Your Account') }}
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label" style="color: var(--primary-orange-dark); font-weight: 600;">{{ __('Name') }}</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror rounded-pill"
                                   name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                   style="background: var(--off-white); border: 1px solid var(--primary-orange-light);">
                            @error('name')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: var(--primary-orange-dark); font-weight: 600;">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror rounded-pill"
                                   name="email" value="{{ old('email') }}" required autocomplete="email"
                                   style="background: var(--off-white); border: 1px solid var(--primary-orange-light);">
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="color: var(--primary-orange-dark); font-weight: 600;">{{ __('Password') }}</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror rounded-pill"
                                   name="password" required autocomplete="new-password"
                                   style="background: var(--off-white); border: 1px solid var(--primary-orange-light);">
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label" style="color: var(--primary-orange-dark); font-weight: 600;">{{ __('Confirm Password') }}</label>
                            <input id="password-confirm" type="password" class="form-control rounded-pill"
                                   name="password_confirmation" required autocomplete="new-password"
                                   style="background: var(--off-white); border: 1px solid var(--primary-orange-light);">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-lg rounded-pill fw-bold"
                                    style="background: linear-gradient(90deg, var(--primary-orange), var(--accent-terracotta)); color: #fff; border: none;">
                                {{ __('Register') }}
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer bg-light text-center rounded-bottom-4">
                    <small>
                        Already have an account?
                        <a href="{{ route('login') }}" class="fw-bold" style="color: var(--primary-orange); text-decoration: underline;">Login</a>
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
