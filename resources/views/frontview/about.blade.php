@extends('layouts.front')
@section('title', 'About Us')
@section('content')

    <!-- Titlebar -->
    <div id="titlebar" class="gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('front.index') }}">Home</a></li>
                            <li>About Us</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>


    <!-- About Section -->
    <div class="about-section">
        <div class="text-content white-font">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7 col-md-12 col-sm-12 order-2 order-lg-1">
                        <h2>About Talentverve Pharma HR Consulting</h2>
                        <p><b>Talentverve Pharma HR Consulting</b> is a premium recruitment and HR advisory firm
                            specializing
                            in<b> mid
                                to senior-level talent acquisition </b> for the pharmaceutical and life sciences industry.
                        </p>
                        <p>With deep domain expertise and a research-driven approach, we go beyond resumes to deliver
                            leadership-ready professionals who drive business growth and operational excellence. From
                            Regional Sales
                            Managers (RSMs) to CXOs, we enable companies to build agile, future-ready teams through precise
                            hiring,
                            strategic talent intelligence, and end-to-end workforce solutions.</p>
                        <p>Our services span <b> executive search, RPO models, role-based insights, salary benchmarking, and
                                talent validation, </b> tailored to the regulatory and strategic nuances of pharma HR.</p>
                        <p class="">At Talentverve, we don’t just recruit — we empower organizations with talent that
                            transforms.
                        </p>

                    </div>
                    <div class="col-lg-5 col-md-6 col-sm-12 about-bg order-1 order-lg-2">
                        <div class="download-img">
                            <img src="{{ asset('assets/Front/images/callout-2.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section / End -->
    
    
     <!-- Our Director Section -->
    <div class="section gray padding-top-60 padding-top-30 padding-bottom-30 padding-bottom-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="utf-section-headline-item centered margin-top-0 margin-bottom-40">
                        <span>Our Director</span>
                        <h3>Meet Our Director</h3>
                        <p class="utf-slogan-text">
                            We are guided by a visionary leader who drives our mission and inspires our team.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">
                <!-- Director Image -->
                <div class="col-lg-5 col-md-12">
                    <div class="director-image">
                        <img src="{{ asset('assets/Front/images/callout-2.jpg') }}" alt="Our Director"
                            class="img-fluid rounded shadow">
                    </div>
                </div>

                <!-- Director Content -->
                <div class="col-lg-7 col-md-12">
                    <div class="director-content">
                        <h2 class="director-name">Dr. Johnathan Parker</h2>
                        <p class="director-description">
                            Dr. Parker is a seasoned healthcare executive with over 20 years of experience
                            in clinical research and pharmaceutical innovation. Under his leadership,
                            our organization has achieved groundbreaking milestones and continues to
                            deliver exceptional solutions to our clients worldwide. His commitment to
                            excellence and innovation defines the culture of our company.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Director Section / End -->


    <!-- Icon Boxes -->
    <div class="section gray padding-top-65 padding-bottom-50">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="utf-section-headline-item centered margin-top-0 margin-bottom-40">
                        <span>Business Support Service</span>
                        <h3>How It Works?</h3>
                        <div class="utf-headline-display-inner-item">Business Support Service</div>
                        <p class="utf-slogan-text">Lorem Ipsum is simply dummy text printing and type setting industry Lorem
                            Ipsum
                            been industry standard dummy text ever since when unknown printer took a galley.</p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="icon-box with-line">
                        <div class="utf-icon-box-circle">
                            <div class="utf-icon-box-circle-inner"> <i class="icon-line-awesome-user-secret"></i></div>
                        </div>
                        <h3>User Register</h3>
                        <p>Lorem Ipsum is simply dummy text the printing and type setting industry Lorem Ipsum has been
                            industry.
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="icon-box with-line">
                        <div class="utf-icon-box-circle">
                            <div class="utf-icon-box-circle-inner"> <i class="icon-line-awesome-user-plus"></i></div>
                        </div>
                        <h3>Create Account</h3>
                        <p>Lorem Ipsum is simply dummy text the printing and type setting industry Lorem Ipsum has been
                            industry.
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="icon-box">
                        <div class="utf-icon-box-circle">
                            <div class="utf-icon-box-circle-inner"> <i class="icon-line-awesome-edit"></i></div>
                        </div>
                        <h3>Search Jobs</h3>
                        <p>Lorem Ipsum is simply dummy text the printing and type setting industry Lorem Ipsum has been
                            industry.
                        </p>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 col-sm-12">
                    <div class="icon-box">
                        <div class="utf-icon-box-circle">
                            <div class="utf-icon-box-circle-inner"> <i class="icon-line-awesome-save"></i></div>
                        </div>
                        <h3>Save & Apply</h3>
                        <p>Lorem Ipsum is simply dummy text the printing and type setting industry Lorem Ipsum has been
                            industry.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Icon Boxes / End -->

    <!-- Our Clients Section -->
    <div class="section gray padding-top-60 padding-top-30 padding-bottom-30 padding-bottom-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="utf-section-headline-item centered margin-top-0 margin-bottom-40">
                        <span>Our Clients</span>
                        <h3>Trusted By Leading Brands</h3>
                        <div class="utf-headline-display-inner-item">Clients</div>
                        <p class="utf-slogan-text">
                            We are proud to collaborate with amazing clients across the industry.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Carousel Container -->
            <div class="utf-clients-carousel">

                @foreach ($clients as $client)
                    <div class="utf-client-logo" style="display: flex; justify-content: center;">
                        <img src="{{ asset('clients/' . $client->strImage) }}" alt="">
                    </div>
                @endforeach

            </div>
            <!-- /Carousel Container -->

        </div>
    </div>
    <!-- Our Clients Section / End -->

@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.utf-clients-carousel').slick({
                slidesToShow: 5, // show 5 logos at once on large screen
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                dots: false,
                arrows: false,
                responsive: [{
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 4
                        }
                    },
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 3
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 480,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        });
    </script>
@endsection
