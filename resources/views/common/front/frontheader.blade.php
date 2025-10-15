<!-- Preloader Start -->
{{--  <div class="preloader">
    <div class="utf-preloader">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>  --}}
<!-- Preloader End -->

<!-- Top Banner Section -->
<div id="top-banner">
    <div class="container">
        <div
            class="row justify-content-center text-center
         justify-content-lg-between text-lg-start align-items-center">
            <div class="col-12 col-lg-6  top-banner-left mb-2 mb-lg-0 text-center text-lg-start">
                <span><i class="icon-feather-phone"></i> +91 98982 83435</span>
            </div>
            <div
                class="col-12 col-lg-6 top-banner-right d-flex
           justify-content-center justify-content-lg-end gap-2">
                <a href="{{ route('front.employer') }}" class="log-in-button"><span>For Employer</span></a>
                <a href="{{ route('front.jobseeker') }}" class="log-in-button"><span>For Jobseekers</span></a>
            </div>
        </div>
    </div>
</div>

<!-- Header Container -->
<header id="utf-header-container-block">
    <div id="header" style="text-align: center;">
        <div class="container">
            <div class="utf-left-side">
                <div id="logo">
                    <a href="{{ route('front.index') }}">
                        <img src="{{ asset('assets/Front/images/logo-new.png') }}" alt="">
                    </a>
                </div>
                <nav id="navigation">
                    <ul id="responsive">

                        <li>
                            <a href="{{ route('front.index') }}" class="current">Home</a>
                        </li>

                        <li>
                            <a href="{{ route('front.about') }}">About Us</a>
                        </li>

                        <li>
                            <a href="{{ route('front.service_list') }}">Services</a>
                            <ul class="dropdown-nav">

                                @php
                                    $sevices = App\Models\SpecialtyMaster::orderBy('strSpecialtyName', 'asc')
                                        ->where([
                                            'iStatus' => 1,
                                            'isDelete' => 0,
                                        ])
                                        ->get();
                                    $sectors = App\Models\SectorMaster::orderBy('strSectorName', 'asc')
                                        ->where([
                                            'iStatus' => 1,
                                            'isDelete' => 0,
                                        ])
                                        ->get();
                                @endphp

                                @foreach ($sevices as $sevice)
                                    @php
                                        $sub_sevices = App\Models\SubSpecialityDetail::orderBy('strTitle', 'asc')
                                            ->where([
                                                'iStatus' => 1,
                                                'isDelete' => 0,
                                                'iSpecialtyId' => $sevice->iSpecialtyId,
                                            ])
                                            ->get();
                                    @endphp

                                    <li>
                                        <a href="{{ route('front.service_detail', $sevice->strSlug) }}">
                                            <i class="icon-feather-chevron-right"></i>
                                            {{ $sevice->strSpecialtyName }}
                                        </a>
                                        <ul class="dropdown-nav">
                                            @foreach ($sub_sevices as $sub_sevice)
                                                <li>
                                                    <a
                                                        href="{{ route('front.service_detail', $sevice->strSlug) }}#{{ $sub_sevice->strSlug }}">
                                                        <i class="icon-feather-chevron-right"></i>
                                                        {{ $sub_sevice->strTitle }}
                                                    </a>
                                                </li>
                                            @endforeach

                                        </ul>
                                    </li>
                                @endforeach

                            </ul>
                        </li>

                        <li>
                            <a href="#">Sectors</a>
                            <ul class="dropdown-nav">

                                @foreach ($sectors as $sector)
                                    <li>
                                        <a href="{{ route('front.sector_detail', $sector->strSlug) }}">
                                            <i class="icon-feather-chevron-right"></i>
                                            {{ $sector->strSectorName }}
                                        </a>
                                    </li>
                                @endforeach

                            </ul>
                        </li>

                        <li>
                            <a href="{{ route('front.career') }}">Career/Job</a>
                        </li>

                        <li>
                            <a href="{{ route('front.blog') }}">Blog</a>
                        </li>

                        <li>
                            <a href="{{ route('front.contact') }}">Contact</a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="utf-right-side">

                <span class="mmenu-trigger">
                    <button class="hamburger utf-hamburger-collapse-item" type="button"> <span
                            class="utf-hamburger-box-item">
                            <span class="utf-hamburger-inner-item"></span> </span> </button>
                </span>
            </div>
        </div>
    </div>
</header>
<div class="clearfix"></div>
<!-- Header Container / End -->
