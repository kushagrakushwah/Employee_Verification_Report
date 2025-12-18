@extends('Frontend.master')
@section('content')
<div class="content">
    <div class="hero-section  py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ed 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="bg-white rounded shadow-lg p-5">
                        <h2 class="gradient-text text-center text-4xl mb-4 font-extrabold bg-gradient-to-r from-blue-600 to-green-500">
                            📄 Terms & Policies
                        </h2>

                        <div class="text-gray-700">
                            <!-- Terms Section -->
                            <section class="mb-5">
                                <h3 class="fw-bold text-decoration-none">
                                    <span class="me-2">📝</span>
                                    <span class="text-gradient">Terms and Conditions</span>
                                </h3>
                                <ul class="list-unstyled ps-3">
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>We certify that all information provided is accurate and belongs to your organization.</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>We agree to use the platform only for lawful verification of employee complaint records.</li>
                                    <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>We may not reproduce, distribute, or misuse any information retrieved from this portal.</li>
                                    <li><i class="fas fa-check-circle text-success me-2"></i>We reserve the right to terminate access for violation of these terms.</li>
                                </ul>
                            </section>

                            <!-- Privacy Policy -->
                            <section class="mb-5">
                                <h3 class="fw-bold text-decoration-none">
                                    <span class="me-2">🔐</span>
                                    <span class="text-gradient">Privacy Policy</span>
                                </h3>
                                <ul class="list-unstyled ps-3">
                                    <li class="mb-2"><i class="fas fa-lock text-secondary me-2"></i>Minimal info (employee basic details & company details) is collected solely for verification purposes.</li>
                                    <li class="mb-2"><i class="fas fa-user-secret text-secondary me-2"></i>No data is sold or shared with third parties.</li>
                                    <li class="mb-2"><i class="fas fa-shield-alt text-secondary me-2"></i>All stored data is encrypted and secure.</li>
                                    <li><i class="fas fa-network-wired text-secondary me-2"></i>Standard security protocols are followed.</li>
                                </ul>
                            </section>

                            <!-- Refund Policy -->
                            <section class="mb-5">
                                <h3 class="fw-bold text-decoration-none">
                                    <span class="me-2">💸</span>
                                    <span class="text-gradient">Return & Refund Policy</span>
                                </h3>
                                <p>
                                    <strong class="text-danger">No Refunds:</strong> Due to the nature of digital reports and verification services,
                                    once payment is completed, we do not offer refunds under any circumstances.
                                    Please double-check your input before submitting.
                                </p>
                            </section>

                            <!-- Contact -->
                            <section>
                                <h3 class="h5 text-blue-700 font-bold mb-3">📧 Contact</h3>
                                <p>
                                    Have questions? Reach us at
                                    <a href="mailto:atmthub@gmail.com" class="text-gradient fw-bold text-decoration-none">
                                        atmthub@gmail.com
                                    </a>
                                </p>
                            </section>
                        </div>

                        <!--<div class="text-center mt-4">-->
                        <!--    <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2">-->
                        <!--        ← Back to Home-->
                        <!--    </a>-->
                        <!--</div>-->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .gradient-text {
        background: linear-gradient(45deg, #09009f, #00ff95 80%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .text-gradient {
        background: linear-gradient(to right, #0d6efd, #20c997);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-primary {
        background-color: #0d6efd;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0b5ed7;
    }
</style>
@endsection









{{-- @extends('Frontend.master')
@section('content')
<div class="space-medium bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="section-title">
                    <h2>HR Consultation Services</h2>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- service-block -->
            @foreach ($services as $item)
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="service-block">
                    <div class="service-img"><a href="#"><img src="{{ url('/uploads//' . $item->service_image) }}"
                                alt="" class="h-[127px]"></a>
                    </div>
                    <div class="service-content">
                        <h3 class="service-title"><a href="#" class="title">{{ $item->service_name }}</a>
                        </h3>
                        <p>{{ $item->description }}</p>
                        <a href="{{ route('services.details',$item->id) }}">More Details</a>
                    </div>
                </div>
            </div>
            @endforeach
            <!-- /.service-block -->
        </div>
    </div>
</div>
@endsection --}}
