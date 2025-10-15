@extends('layouts.front')
@section('title', 'Service Detail')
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
                            <li>Sector</li>
                            <li>{{ $sector->strSectorName }}</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12 utf-content-right-offset-aera">
                <div class="utf-single-page-section-aera">

                    <div class="job-description-image-aera">
                        <img src="{{ asset('sector/' . $sector->strPhoto) }}" class="img-fluid"
                            alt="{{ $sector->strSectorName }}" style="width:100%" />
                    </div>

                    <h1 class="mt-3 mt-md-0">{{ $sector->strSectorName }}</h1>
                    <span class="thought">“{{ $sector->strH1Tag }}”</span>
                    {!! $sector->strDescription !!}

                </div>
            </div>

            @if ($sector_details->count() > 0)
                @foreach ($sector_details as $sector_detail)
                    @if ($loop->iteration % 2 != 0)
                        <div class="row mb-4 ">
                            @if ($sector_detail->strPhoto)
                                <div class="col-md-5 mb-3 d-flex justify-content-center">
                                    <img src="{{ asset('sector_detail/' . $sector_detail->strPhoto) }}" alt=""
                                        style="height: 280px;max-width: 100%;">
                                </div>
                                <div class="col-md-7 mb-3">
                                    <div class="utf-boxed-list-headline-item">
                                        <h3>{{ $sector_detail->strTitle }}</h3>
                                    </div>
                                    {!! $sector_detail->strDescription !!}
                                </div>
                            @else
                                <div class="col-12 mb-3">
                                    <div class="utf-boxed-list-headline-item">
                                        <h3>{{ $sector_detail->strTitle }}</h3>
                                    </div>
                                    {!! $sector_detail->strDescription !!}
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="row mt-3 mb-4">
                            @if ($sector_detail->strPhoto)
                                <div class="col-md-7 mt-3 mt-md-0 order-2 order-md-1">
                                    <div class="utf-boxed-list-headline-item">
                                        <h3>{{ $sector_detail->strTitle }}</h3>
                                    </div>
                                    {!! $sector_detail->strDescription !!}
                                </div>
                                <div class="col-md-5 d-flex justify-content-center order-1 order-md-2">
                                    <img src="{{ asset('sector_detail/' . $sector_detail->strPhoto) }}" alt=""
                                        style="height: 280px;max-width: 100%;">
                                </div>
                            @else
                                <div class="col-12 mb-3">
                                    <div class="utf-boxed-list-headline-item">
                                        <h3>{{ $sector_detail->strTitle }}</h3>
                                    </div>
                                    {!! $sector_detail->strDescription !!}
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            @endif

        </div>
    </div>

@endsection
