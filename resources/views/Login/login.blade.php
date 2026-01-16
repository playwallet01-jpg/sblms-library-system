@extends('Layouts.auth')

@section('title', 'Login')

@section('content')

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .auth-cover-bg {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }

        #authCarousel,
        #authCarousel .carousel-inner,
        #authCarousel .carousel-item {
            height: 100%;
        }

        #authCarousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.8;
        }

        .login-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }

        .header-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px 15px 0 0;
            margin: -2rem -2rem 2rem -2rem;
            text-align: center;
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .logo-container img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .header-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            color: white;
        }

        .header-subtitle {
            font-size: 0.9rem;
            opacity: 0.9;
            margin: 0.5rem 0 0 0;
        }

        .btn-primary {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            border: none;
            padding: 0.75rem;
            font-weight: 600;
            transition: transform 0.2s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(30, 60, 114, 0.3);
        }

        .form-label {
            color: #2a5298;
            font-weight: 600;
        }

        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42, 82, 152, 0.25);
        }

        .link {
            color: #2a5298;
        }

        .link:hover {
            color: #1e3c72;
        }
    </style>

    <!-- Left Side Image Carousel -->
    <div class="d-none d-lg-flex col-lg-7 p-0">
        <div class="auth-cover-bg auth-cover-bg-color w-100">
            <div id="authCarousel" class="carousel slide carousel-fade w-100 h-100"
                 data-bs-ride="carousel" data-bs-interval="4000">
                
                <div class="carousel-inner h-100">
                   <div class="carousel-item active">
                        <img src="{{ asset('assets/bgpicture/wallpaper.jpg') }}" alt="Slide 1">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('assets/bgpicture/wallpaper2.jpg') }}" alt="Slide 2">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('assets/bgpicture/wallpaper3.jpg') }}" alt="Slide 3">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('assets/bgpicture/wallpaper4.jpg') }}" alt="Slide 4">
                    </div>

                </div>

                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#authCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#authCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                    <span class="visually-hidden">Next</span>
                </button>

                <!-- Indicators -->
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#authCarousel" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#authCarousel" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#authCarousel" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#authCarousel" data-bs-slide-to="3"></button>
                </div>

            </div>
        </div>
    </div>

    <!-- Login Form -->
    <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
        <div class="w-px-400 mx-auto login-container">
            <!-- Header with Logo -->
            <div class="header-section">
                <div class="logo-container">
                    <img src="{{ asset('assets/bgpicture/logo.jpg') }}" alt="SBLMS Logo">
                </div>
                <h4 class="header-title">Welcome to SBLMS</h4>
                <p class="header-subtitle">School-Based Library Management System</p>
            </div>

            <h5 class="mb-1 text-center" style="color: #2a5298;">Sign In to Your Account</h5>
            <p class="mb-4 text-center text-muted">Enter your credentials to continue</p>

            {{-- Success Notification --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="ti ti-checks me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Login errors --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="ti ti-alert-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('login.authenticate') }}" id="formAuthentication" class="mb-3">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Full Name or Student/Faculty ID</label>
                    <input type="text"
                           class="form-control @error('username') is-invalid @enderror"
                           id="username"
                           name="username"
                           placeholder="Enter your full name or ID number"
                           autofocus required />
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3 form-password-toggle">
                    <div class="d-flex justify-content-between">
                        <label class="form-label" for="password">Password</label>
                        <a href="#">
                            <small>Forgot Password?</small>
                        </a>
                    </div>
                    <div class="input-group input-group-merge">
                        <input type="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               name="password"
                               placeholder="••••••••••••"
                               required />
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember-me" name="remember" />
                        <label class="form-check-label" for="remember-me">Remember Me</label>
                    </div>
                </div>

                <button class="btn btn-primary d-grid w-100">Sign in</button>
            </form>

            <p class="text-center mt-3">
                <span>New on our platform?</span>
                <a href="{{ route('login.register') }}" class="link fw-semibold">
                    <span>Create an account</span>
                </a>
            </p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(function () {
        console.log('test');

        // const studentNoInput = document.getElementById('student_no');

        // if (studentNoInput) {
        //     studentNoInput.addEventListener('input', function(e) {
        //         // keep only numbers
        //         let value = e.target.value.replace(/\D/g, '');

        //         // enforce max length (2+4+3 = 9 digits total)
        //         value = value.substring(0, 9);

        //         let formatted = '';

        //         if (value.length > 0) {
        //             formatted += value.substring(0, 2); // first 2 digits
        //         }
        //         if (value.length > 2) {
        //             formatted += '-' + value.substring(2, Math.min(6, value.length)); // next up to 4 digits
        //         }
        //         if (value.length > 6) {
        //             formatted += '-' + value.substring(6, Math.min(9, value.length)); // last up to 3 digits
        //         }

        //         e.target.value = formatted;
        //     });
        // }
    });
</script>
@endpush
