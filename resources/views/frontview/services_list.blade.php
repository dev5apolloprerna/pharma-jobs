@extends('layouts.front')
@section('title', 'Service List')
@section('content')

    <!-- Titlebar -->
    <div id="titlebar" class="gradient">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <!-- <h2>Contact Us</h2> -->
                    <nav id="breadcrumbs">
                        <ul>
                            <li><a href="{{ route('front.index') }}">Home</a></li>
                            <li>Services</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="utf-section-headline-item centered margin-top-20 margin-bottom-40">
                    <span>Our Services</span>
                    <h3>What We Offer</h3>
                    <div class="utf-headline-display-inner-item">Services</div>
                    <p class="utf-slogan-text">
                        We provide a range of solutions to empower our clients.
                    </p>
                </div>
            </div>
        </div>
        <div class="row">

            @foreach ($services as $service)
                <div class="col-md-4">
                    <div class="utf-service-card">
                        <a href="{{ route('front.service_detail', $service->strSlug) }}">
                            <div class="utf-service-image">
                                <img src="{{ asset('speciality/' . $service->strPhoto) }}"
                                    alt="{{ $service->strSpecialtyName }}">
                            </div>
                            <div class="utf-service-content">
                                <h4>{{ $service->strSpecialtyName }}</h4>
                                <p>
                                    {!! \Illuminate\Support\Str::words(strip_tags($service->strDescription), 10, '...') !!}
                                </p>
                                <a href="{{ route('front.service_detail', $service->strSlug) }}"
                                    class="button utf-ripple-effect-dark utf-button-sliding-icon small margin-top-10">
                                    Read More <i class="icon-feather-chevron-right"></i>
                                </a>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach


        </div>

        {{ $services->links() }}
    </div>

@endsection
