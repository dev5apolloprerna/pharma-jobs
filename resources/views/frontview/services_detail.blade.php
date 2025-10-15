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
                            <li><a href="{{ route('front.service_list') }}">Services</a></li>
                            <li>{{ $service->strSpecialtyName }}</li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <h1 class="mt-3 mt-md-0">{{ $service->strSpecialtyName }}</h1>
                <span class="thought">“{{ $service->strH1Tag }}”</span>
                {!! $service->strDescription !!}

            </div>

            @if ($subservices->count() > 0)
                @foreach ($subservices as $subservice)
                    @if ($loop->iteration % 2 != 0)
                        <div class="row mb-4" id="{{ $subservice->strSlug }}">
                            <div class="col-md-5 mb-3 d-flex justify-content-center">
                                <img src="{{ asset('speciality_detail/' . $subservice->strPhoto) }}" alt=""
                                    style="height: 250px; max-width: 100%;">
                            </div>
                            <div class="col-md-7 mb-3">
                                <div class="utf-boxed-list-headline-item">
                                    <h3>{{ $subservice->strTitle }}</h3>
                                </div>
                                {!! $subservice->strDescription !!}
                            </div>
                        </div>
                    @else
                        <div class="row mt-3 mb-4" id="{{ $subservice->strSlug }}">
                            <div class="col-md-7 mt-3 mt-md-0 order-2 order-md-1">
                                <div class="utf-boxed-list-headline-item">
                                    <h3>{{ $subservice->strTitle }}</h3>
                                </div>
                                {!! $subservice->strDescription !!}
                            </div>
                            <div class="col-md-5 d-flex justify-content-center order-1 order-md-2">
                                <img src="{{ asset('speciality_detail/' . $subservice->strPhoto) }}" alt=""
                                    style="height: 250px; max-width: 100%;">
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif


        </div>
    </div>
    <!-- Container / End -->

@endsection
