@extends('layouts.front')
@section('title', 'Home')
@section('content')

    <!-- Intro Banner  -->
    <div class="intro-banner">
        <img src="{{ asset('assets/Front/images/banner.jpg') }}" alt="Banner" class="" style="width:100%">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="utf-banner-headline-text-part">

                    </div>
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

                        <div class="utf-centered-button margin-top-10" style="text-align: left;margin-bottom: 20px;">
                            <a href="{{ route('front.about') }}"
                                class="button utf-ripple-effect-dark utf-button-sliding-icon margin-top-20">View More <i
                                    class="icon-feather-chevron-right"></i></a>
                        </div>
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


    <!-- Start Section Callout -->
    <div class="jbm-section-callout">
        <div class="container-fluid" style="padding: 0;">
            <div class="row">
                <div class="col-xl-12 col-md-12 col-xs-12 callout-bg-2 callout-section-right pos-relative">
                    <div class="callout-bg"></div>
                    <div class="jbm-callout-in jbm-callout-in-padding pull-left">
                        <div class="jbm-section-title margin-bottom-80 margin-bottom-30 margin-top-30 margin-top-80">
                            <h2>Find Your Dream Job Today</h2>
                            <span class="section-tit-line"></span>
                            <p style="text-align: center;">Explore thousands of job opportunities across industries.
                                Sign up, upload your resume, and connect with employers who are hiring now.</p>
                            <a href="{{ route('front.jobseeker') }}"
                                class="button utf-ripple-effect-dark utf-button-sliding-icon margin-top-10">Get In
                                Touch<i class="icon-feather-chevrons-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Section Callout -->


    <!-- Our Services Section -->
    <div class="section gray padding-top-60 padding-top-30 padding-bottom-30 padding-bottom-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="utf-section-headline-item centered margin-top-0 margin-bottom-40">
                        <span>Our Services</span>
                        <h3>What We Offer</h3>
                        <div class="utf-headline-display-inner-item">Services</div>
                        <p class="utf-slogan-text">
                            We provide a range of solutions to empower our clients.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Carousel Container -->
            <div class="utf-services-carousel">

                @foreach ($specialities as $specialty)
                    <div class="utf-service-card">
                        <div class="utf-service-image">
                            <img src="{{ asset('speciality/' . $specialty->strPhoto) }}"
                                alt="{{ $specialty->strSpecialtyName }}">
                        </div>
                        <div class="utf-service-content">
                            <h4>{{ $specialty->strSpecialtyName }}</h4>
                            <p>
                                {!! \Illuminate\Support\Str::words(strip_tags($specialty->strDescription), 20, '...') !!}

                            </p>
                            <a href="{{ route('front.service_detail', $specialty->strSlug) }}"
                                class="button utf-ripple-effect-dark utf-button-sliding-icon small margin-top-10">
                                Read More <i class="icon-feather-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
    <!-- Our Services Section / End -->

    <!-- Jobs Category Boxes -->
    <div class="section margin-top-60 margin-top-30 margin-bottom-30 margin-bottom-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="utf-section-headline-item centered margin-top-0 margin-bottom-40">
                        <span>Jobs Sector</span>
                        <h3>Top Trending Sector</h3>
                        <div class="utf-headline-display-inner-item">Jobs Sectors</div>
                        <p class="utf-slogan-text">Lorem Ipsum is simply dummy text printing and type setting industry
                            Lorem Ipsum
                            been industry standard dummy text ever since when unknown printer took a galley.</p>
                    </div>
                    <div class="utf-categories-container-block">

                        @foreach ($sectors as $sector)
                            <a href="{{ route('front.sector_detail', $sector->strSlug) }}" class="utf-category-box">
                                <div class="utf-category-box-icon-item">
                                    <i>
                                        @if($sector->strIcon)
                                            <img title="{{ $sector->strSectorName }}"
                                                src="{{ asset('sector/icons/' . $sector->strIcon) }}"
                                                style="width: 50px;height: 50px;" alt="{{ $sector->strSectorName }}" />
                                        @else
                                            <img title="{{ $sector->strSectorName }}"
                                                src="{{ asset('assets/images/noimage.png') }}"
                                                style="width: 50px;height: 50px;" alt="{{ $sector->strSectorName }}" />
                                        @endif
                                            
                                    </i>
                                </div>
                                <div class="utf-category-box-content">
                                    <h3>{{ $sector->strSectorName }}</h3>
                                </div>
                            </a>
                        @endforeach


                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Jobs Category Boxes / End -->


    <!-- blog & articles -->
    <div class="section gray padding-top-60 padding-top-30 padding-bottom-30 padding-bottom-60">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="utf-section-headline-item centered margin-top-0 margin-bottom-40">
                        <span>Blogs</span>
                        <h3>Blog & Articles</h3>
                        <div class="utf-headline-display-inner-item">Blog</div>
                    </div>

                    <!-- Slick Carousel Container -->
                    <div class="utf-blog-carousel-block">

                        @foreach ($blogs as $blog)
                            <div class="utf-blog-carousel-item" style="margin-right: 10px;">
                                <a href="{{ route('front.blog_detail', $blog->strSlug) }}" class="blog-post">
                                    <div class="utf-blog-post-thumbnail">
                                        <div class="utf-blog-post-thumbnail-inner">
                                            <img src="{{ asset('blogs/' . $blog->strBlogImage) }}"
                                                alt="{{ $blog->strBlogTitle }}">
                                        </div>
                                    </div>
                                    <div class="utf-blog-post-content">
                                        <h3>
                                            {{ \Illuminate\Support\Str::words(strip_tags($blog->strBlogTitle), 4, '...') }}
                                        </h3>
                                        <span class="blog-post-date">{{ date('d M, Y', strtoTime($blog->strDate)) }}</span>
                                        <p>{{ \Illuminate\Support\Str::words(strip_tags($blog->strBlogDescription), 4, '...') }}
                                        </p>
                                    </div>
                                </a>
                            </div>
                        @endforeach


                    </div>
                </div>
                <div class="utf-centered-button margin-top-10">
                    <a href="{{ route('front.blog') }}"
                        class="button utf-ripple-effect-dark utf-button-sliding-icon margin-top-20">View All
                        Blogs <i class="icon-feather-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- blog & articles End -->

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
                        <img src="{{ asset('clients/' . $client->strImage) }}" alt="Client 1">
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

    <script>
        if ($('.utf-intro-banner-search-form-block')[0]) {
            setTimeout(function() {
                $(".pac-container").prependTo(".utf-intro-search-field-item.with-autocomplete");
            }, 300);
        }
    </script>
    <script>
        var typed = new Typed('.typed-words', {
            strings: ["Pharmacist.", " Clinical Research Associate (CRA).", " Medical Writer.", " Biostatistician.",
                "Pharmacologist.", "Drug Safety Associate."
            ],
            typeSpeed: 80,
            backSpeed: 80,
            backDelay: 4000,
            startDelay: 1000,
            loop: true,
            showCursor: true
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.utf-services-carousel').slick({
                slidesToShow: 3, // show 3 services at once
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 2000,
                dots: false,
                arrows: false,
                responsive: [{
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

@endsection
