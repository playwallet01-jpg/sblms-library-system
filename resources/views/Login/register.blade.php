@extends('Layouts.auth')

@section('title', 'Register')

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

        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            max-height: 90vh;
            overflow-y: auto;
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

        .education-level-section {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .form-check-input:checked {
            background-color: #2a5298;
            border-color: #2a5298;
        }

        .year-level-dropdown {
            display: none;
            margin-top: 0.5rem;
            padding-left: 1.5rem;
        }

        .year-level-dropdown.show {
            display: block;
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

        <!-- Register -->
        <div class="d-flex col-12 col-lg-5 align-items-center p-sm-5 p-4">
          <div class="w-px-400 mx-auto register-container">
            <!-- Header with Logo -->
            <div class="header-section">
                <div class="logo-container">
                    <img src="{{ asset('assets/bgpicture/logo.jpg') }}" alt="SBLMS Logo">
                </div>
                <h4 class="header-title">Join SBLMS</h4>
                <p class="header-subtitle">Your Library, Organized & Effortless</p>
            </div>

            <h5 class="mb-1 text-center" style="color: #2a5298;">Create Your Account</h5>
            <p class="mb-4 text-center text-muted">Fill in your details to get started</p>

            <form id="formAuthentication" class="mb-3" action="{{ route('login.store') }}" method="POST">
                @csrf

                {{-- Fullname --}}
                <div class="mb-3">
                    <label for="username" class="form-label">Full name</label>
                    <input
                        type="text"
                        class="form-control @error('username') is-invalid @enderror"
                        id="fullname"
                        name="fullname"
                        placeholder="Enter your Fullname"
                        value="{{ old('fullname') }}"
                        autofocus />
                    @error('fullname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Student no. --}}
                <div class="mb-3">
                    <label for="student_no" class="form-label">Student number</label>
                    <input
                        type="text"
                        class="form-control @error('student_no') is-invalid @enderror"
                        id="student_no"
                        name="student_no"
                        placeholder="Enter your Student no. eg: 22-0066-927"
                        value="{{ old('student_no') }}"
                        autofocus />
                    @error('student_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <input
                        type="text"
                        class="form-control @error('address') is-invalid @enderror"
                        id="address"
                        name="address"
                        placeholder="Enter your address"
                        value="{{ old('address') }}"
                        autofocus />
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Hidden inputs for form submission --}}
                <input type="hidden" name="education_level" id="hidden_education_level" value="">
                <input type="hidden" name="year_level" id="hidden_year_level" value="">

                {{-- Education Level & Year Level --}}
                <div class="mb-3 education-level-section">
                    <label class="form-label">Education Level & Year</label>
                    
                    {{-- Elementary --}}
                    <div class="form-check mb-2">
                        <input class="form-check-input education-checkbox" type="checkbox" id="elementary" value="Elementary">
                        <label class="form-check-label" for="elementary">
                            Elementary
                        </label>
                    </div>
                    <div id="elementary-dropdown" class="year-level-dropdown">
                        <select class="form-select" name="year_level_elementary" id="year_level_elementary">
                            <option value="">Select Grade</option>
                            <option value="Grade 1">Grade 1</option>
                            <option value="Grade 2">Grade 2</option>
                            <option value="Grade 3">Grade 3</option>
                            <option value="Grade 4">Grade 4</option>
                            <option value="Grade 5">Grade 5</option>
                            <option value="Grade 6">Grade 6</option>
                        </select>
                    </div>

                    {{-- Junior High --}}
                    <div class="form-check mb-2">
                        <input class="form-check-input education-checkbox" type="checkbox" id="junior_high" value="Junior High">
                        <label class="form-check-label" for="junior_high">
                            Junior High
                        </label>
                    </div>
                    <div id="junior_high-dropdown" class="year-level-dropdown">
                        <select class="form-select" name="year_level_junior_high" id="year_level_junior_high">
                            <option value="">Select Grade</option>
                            <option value="Grade 7">Grade 7</option>
                            <option value="Grade 8">Grade 8</option>
                            <option value="Grade 9">Grade 9</option>
                            <option value="Grade 10">Grade 10</option>
                        </select>
                    </div>

                    {{-- Senior High --}}
                    <div class="form-check mb-2">
                        <input class="form-check-input education-checkbox" type="checkbox" id="senior_high" value="Senior High">
                        <label class="form-check-label" for="senior_high">
                            Senior High
                        </label>
                    </div>
                    <div id="senior_high-dropdown" class="year-level-dropdown">
                        <select class="form-select" name="year_level_senior_high" id="year_level_senior_high">
                            <option value="">Select Grade</option>
                            <option value="Grade 11">Grade 11</option>
                            <option value="Grade 12">Grade 12</option>
                        </select>
                    </div>

                    {{-- College --}}
                    <div class="form-check mb-2">
                        <input class="form-check-input education-checkbox" type="checkbox" id="college" value="College">
                        <label class="form-check-label" for="college">
                            College
                        </label>
                    </div>
                    <div id="college-dropdown" class="year-level-dropdown">
                        <select class="form-select" name="year_level_college" id="year_level_college">
                            <option value="">Select Year</option>
                            <option value="1st Year">1st Year</option>
                            <option value="2nd Year">2nd Year</option>
                            <option value="3rd Year">3rd Year</option>
                            <option value="4th Year">4th Year</option>
                        </select>
                    </div>

                    @error('education_level')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                    @error('year_level')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="text"
                        class="form-control @error('email') is-invalid @enderror"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}" />
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary d-grid w-100">Sign up</button>
            </form>


            <p class="text-center">
              <span>Already have an account?</span>
              <a href="{{route('login.index')}}" class="link fw-semibold">
                <span>Sign in instead</span>
              </a>
            </p>

          </div>
        </div>
        <!-- /Register -->
@endsection

@push('scripts')
<script>
    $(function () {
        const studentNoInput = document.getElementById('student_no');

        if (studentNoInput) {
            studentNoInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.substring(0, 9);
                let formatted = '';

                if (value.length > 0) {
                    formatted += value.substring(0, 2);
                }
                if (value.length > 2) {
                    formatted += '-' + value.substring(2, Math.min(6, value.length));
                }
                if (value.length > 6) {
                    formatted += '-' + value.substring(6, Math.min(9, value.length));
                }

                e.target.value = formatted;
            });
        }

        // Get hidden input fields
        const hiddenEducationLevel = document.getElementById('hidden_education_level');
        const hiddenYearLevel = document.getElementById('hidden_year_level');

        // Education level checkbox handling
        const checkboxes = document.querySelectorAll('.education-checkbox');
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                // Uncheck all other checkboxes
                checkboxes.forEach(cb => {
                    if (cb !== this) {
                        cb.checked = false;
                        const dropdownId = cb.id + '-dropdown';
                        document.getElementById(dropdownId).classList.remove('show');
                    }
                });

                // Show/hide dropdown for current checkbox
                const dropdownId = this.id + '-dropdown';
                const dropdown = document.getElementById(dropdownId);
                
                if (this.checked) {
                    dropdown.classList.add('show');
                    // Update hidden education level field
                    hiddenEducationLevel.value = this.value;
                } else {
                    dropdown.classList.remove('show');
                    // Clear hidden fields
                    hiddenEducationLevel.value = '';
                    hiddenYearLevel.value = '';
                }
            });
        });

        // Update hidden year level field when dropdown changes
        document.getElementById('year_level_elementary').addEventListener('change', function() {
            hiddenYearLevel.value = this.value;
        });
        document.getElementById('year_level_junior_high').addEventListener('change', function() {
            hiddenYearLevel.value = this.value;
        });
        document.getElementById('year_level_senior_high').addEventListener('change', function() {
            hiddenYearLevel.value = this.value;
        });
        document.getElementById('year_level_college').addEventListener('change', function() {
            hiddenYearLevel.value = this.value;
        });

        // Form submission validation
        const form = document.getElementById('formAuthentication');
        form.addEventListener('submit', function(e) {
            const educationLevel = hiddenEducationLevel.value;
            const yearLevel = hiddenYearLevel.value;
            
            if (!educationLevel) {
                e.preventDefault();
                alert('Please select an education level');
                return false;
            }

            if (!yearLevel) {
                e.preventDefault();
                alert('Please select a year level for ' + educationLevel);
                return false;
            }
        });
    });
</script>
@endpush





