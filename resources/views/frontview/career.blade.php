@extends('layouts.front')
@section('title', 'Career')
@section('content')

    <style>
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Remove the Bootstrap default caret for dropdown-toggle inside bootstrap-select */
.bootstrap-select .dropdown-toggle::after {
  display: none !important; /* or content:none */
  
  .dropdown-menu open{
      max-height:220px !important;
      overflow-y:auto !important;
  }
}


</style>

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

    <!-- Search Jobs Start -->
    <div class="inner_search_block_section padding-top-0 padding-bottom-40">
        <div class="container">
            <div class="col-md-12 pt-4 pt-md-0">
                <form method="GET" action="{{ route('front.career') }}">
                    <div class="utf-intro-banner-search-form-block">
                        <div class="utf-intro-search-field-item">
                            <i class="icon-feather-search"></i>
                            <input id="intro-keywords" type="text" placeholder="Search Jobs Keywords..."
                                value="{{ request('keyword') }}">
                        </div>
                        <div class="utf-intro-search-field-item">
                            <select name="sector_id" class="selectpicker default" title="Select Sector">
                                @foreach ($sectors as $sector)
                                    <option value="{{ $sector->iSectorId }}"
                                        {{ request('sector_id') == $sector->iSectorId ? 'selected' : '' }}>
                                        {{ $sector->strSectorName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="utf-intro-search-field-item">
                            <select name="function_id" class="selectpicker default" title="Select Function">
                                @foreach ($functions as $function)
                                    <option value="{{ $function->functionId }}"
                                        {{ request('function_id') == $function->functionId ? 'selected' : '' }}>
                                        {{ $function->functionName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="utf-intro-search-button">
                            <button type="submit" class="button ripple-effect">
                                <i class="icon-material-outline-search"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Search Jobs End -->

    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="utf-inner-search-section-title">
                    <h4><i class="icon-material-outline-search"></i> Search Jobs Listing Results</h4>
                </div>
                {{--  <div class="utf-notify-box-aera margin-top-15">
                    <div class="utf-switch-container-item">
                        <span>Showing 1–10 of 50 Jobs Results :</span>
                    </div>
                    <div class="sort-by">
                        <span>Sort By:</span>
                        <select class="selectpicker hide-tick">
                            <option>A to Z</option>
                            <option>Newest</option>
                            <option>Oldest</option>
                            <option>Random</option>
                        </select>
                    </div>
                </div>  --}}

                <div class="utf-listings-container-part compact-list-layout margin-top-35">

                    @foreach ($careers as $career)
                        <a href="{{ route('front.career_apply', $career->strSlug) }}" class="utf-job-listing">
                            <div class="utf-job-listing-details">

                                <div class="utf-job-listing-description">
                                    <span class="dashboard-status-button utf-job-status-item green">Job id:
                                        REQ-1006240</span>
                                    <h3 class="utf-job-listing-title">{{ $career->job_title }}</h3>
                                    <div class="utf-job-listing-footer">
                                        <ul>
                                            <li>
                                                <i class="icon-feather-briefcase"></i> {{ $career->strSectorName }}
                                            </li>
                                            <li>
                                                <i class="icon-material-outline-location-on"></i> {{ $career->location }}
                                            </li>
                                            <li><i class="icon-feather-briefcase"></i> {{ $career->functionName }} </li>
                                        </ul>
                                        <p>
                                            {!! $career->job_description !!}
                                        </p>
                                        <div class="d-flex justify-content-end">
                                            <button class="btn btn-primary  mt-2">Apply now </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach

                </div>

                <!-- Pagination -->
                <div class="clearfix"></div>
                <div class="row">
                    <div class="col-md-12">
                        {{ $careers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
