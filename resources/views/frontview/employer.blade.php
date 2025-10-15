@extends('layouts.front')
@section('title', 'About Us')
@section('content')

    @include('common.alert')

    <div class="form-wrapper">
        <div class="card card-custom">
            <div class="p-4 p-md-3">

                <form id="enquiryForm" method="POST" action="{{ route('front.employer_apply') }}" autocomplete="off">
                    @csrf

                    <!--<h1 class="text-center mb-3">Inquiry Form</h1>-->
                    <div class="section-title">Inquiry Form</div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Full Name <span class="required">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                                required value="{{ old('name') }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control @error('company_name') is-invalid @enderror"
                                name="company_name" value="{{ old('company_name') }}">
                            @error('company_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Location</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                name="location" value="{{ old('location') }}">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email ID <span class="required">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                required value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mobile <span class="required">*</span></label>
                            <input type="tel" class="form-control @error('mobile') is-invalid @enderror"
                                oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                maxlength="10" minlength="10" name="mobile" placeholder="10 digit" required
                                value="{{ old('mobile') }}">
                            @error('mobile')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Remark</label>
                            <textarea class="form-control @error('remark') is-invalid @enderror" name="remark" rows="2"
                                placeholder="Optional remark">{{ old('name') }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input @error('isAgree') is-invalid @enderror" type="checkbox"
                                    name="isAgree" id="isAgree" required>
                                <label class="form-check-label" for="terms">
                                    I agree with <a href="#">Terms &amp; Conditions</a> and <a href="#">Privacy
                                        Policy</a>.
                                </label>
                                @error('isAgree')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="submit-row ">
                        <button type="reset" class="btn btn-dark">Reset</button>
                        <div class="utf-centered-button margin-top-10" style="text-align: left;margin-bottom: 20px;">

                            <button class="button utf-ripple-effect-dark utf-button-sliding-icon margin-top-20"
                                type="submit">
                                Submit
                                <i class="icon-feather-chevron-right"></i>
                            </button>

                        </div>
                    </div>
                </form>

                <div id="enquiryAlert" class="alert mt-3 d-none"></div>
            </div>
        </div>
    </div>

@endsection
