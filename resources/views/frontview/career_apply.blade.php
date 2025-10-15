@extends('layouts.front')
@section('title', 'Job Form')
@section('content')

    @include('common.alert')

    <div class="form-wrapper">
        <div class="card card-custom">
            <div class="row g-0">

                <!-- Right: The Form -->
                <div class="col-lg-12">
                    <div class="p-4 p-md-5">

                        <form method="POST" action="{{ route('front.job_apply') }}" autocomplete="off"
                            enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="job_posting_id" value="{{ $job->job_id }}">

                            <!-- Personal Information -->
                            <div class="mb-4">
                                <div class="section-title">Personal Information</div>
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label">First name <span class="required">*</span></label>
                                        <input name="first_name" type="text"
                                            class="form-control @error('first_name') is-invalid @enderror" id="first_name"
                                            required autofocus>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Last name <span class="required">*</span></label>
                                        <input type="text" name="last_name"
                                            class="form-control @error('last_name') is-invalid @enderror" id="last_name"
                                            required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Date of Birth <span class="required">*</span></label>
                                        <input name="date_of_birth" type="date"
                                            class="form-control @error('date_of_birth') is-invalid @enderror"
                                            id="date_of_birth" required max="">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Email <span class="required">*</span></label>
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror" id="email"
                                            placeholder="Enter your email" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Phone <span class="required">*</span></label>
                                        <input type="tel" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror" id="phone"
                                            maxlength="10" minlength="10"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            placeholder="10 digit mobile" required>
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">State <span class="required">*</span></label>
                                        <select name="state" class="form-select @error('state') is-invalid @enderror"
                                            id="state" required>
                                            <option selected disabled value="">Select state</option>
                                            <option>Maharashtra</option>
                                            <option>Gujarat</option>
                                            <option>Delhi</option>
                                            <option>Karnataka</option>
                                            <option>Other</option>
                                        </select>
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">City <span class="required">*</span></label>
                                        <input type="text" name="city"
                                            class="form-control @error('state') is-invalid @enderror" id="city"
                                            required>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Education & Professional -->
                            <div class="mb-4">
                                <div class="section-title">Education & Professional Information</div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Education</label>
                                        <input type="text" name="education"
                                            class="form-control @error('education') is-invalid @enderror" id="education"
                                            placeholder="e.g. B.Tech — Computer Science">
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Experience (years)</label>
                                        <input type="text" name="experience_years"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            class="form-control @error('experience_years') is-invalid @enderror"
                                            id="experience" placeholder="e.g. 3.5">
                                        @error('experience_years')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Current CTC (₹) <span class="required">*</span></label>
                                        <input type="text" name="current_ctc"
                                            class="form-control numeric-only @error('current_ctc') is-invalid @enderror"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            id="currentCtc" required placeholder="digits only">
                                        @error('message')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Expected CTC (₹) <span class="required">*</span></label>
                                        <input type="text" name="expected_ctc"
                                            class="form-control numeric-only @error('expected_ctc') is-invalid @enderror"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            id="expectedCtc" required placeholder="digits only">
                                        @error('expected_ctc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Last company name</label>
                                        <input type="text" name="last_company_name"
                                            class="form-control @error('last_company_name') is-invalid @enderror"
                                            id="lastCompany" placeholder="Company name">
                                        @error('last_company_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Designation in last company</label>
                                        <input type="text" name="last_designation"
                                            class="form-control @error('last_designation') is-invalid @enderror"
                                            id="lastDesignation" placeholder="e.g. Senior Engineer">
                                        @error('last_designation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Function <span class="required">*</span></label>
                                        <select class="form-select @error('function') is-invalid @enderror"
                                            name="function" id="function" required>
                                            <option selected disabled value="">Select function</option>
                                            @foreach ($functions as $function)
                                                <option value="{{ $function->functionId }}">
                                                    {{ $function->functionName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('function')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Sector <span class="required">*</span></label>
                                        <select class="form-select @error('sector') is-invalid @enderror" name="sector"
                                            id="sector" required>
                                            <option selected disabled value="">Select sector</option>
                                            @foreach ($sectors as $sector)
                                                <option value="{{ $sector->iSectorId }}">
                                                    {{ $sector->strSectorName }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('sector')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">About me (Bio)</label>
                                        <textarea class="form-control @error('bio') is-invalid @enderror" name="bio" id="bio" rows="4"
                                            placeholder="A short bio — skills, interests, what you're looking for (50-200 words recommended)"></textarea>
                                        @error('bio')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Upload Resume <span class="required">*</span></label>
                                        <input class="form-control @error('resume') is-invalid @enderror" type="file"
                                            name="resume" id="resumeFile" accept=".pdf,.doc,.docx" required>
                                        <div class="form-text file-info" id="fileInfo">Accepted: PDF, DOC, DOCX —
                                            max 2MB.</div>
                                        @error('resume')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="submit-row">
                                    <button type="reset" class="btn btn-light">Reset</button>
                                    <div class="utf-centered-button margin-top-10"
                                        style="text-align: left;margin-bottom: 20px;">

                                        <button class="button utf-ripple-effect-dark utf-button-sliding-icon margin-top-20"
                                            type="submit">
                                            Submit
                                            <i class="icon-feather-chevron-right"></i>
                                        </button>

                                    </div>
                                </div>
                            </div>

                        </form>

                        <!-- Small demo alert -->
                        <div id="formAlert" class="alert mt-4 d-none" role="alert"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
