@extends('layouts.front')
@section('title', 'About Us')
@section('content')

    <div class="form-wrapper">
        <div class="card card-custom">
            <div class="row g-0">
                <div class="col-lg-12">
                    <div class="p-4 p-md-5">
                        <form action="{{ route('front.jobseeker_apply') }}" id="jobSeekerForm" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <!-- Personal Information -->
                            <div class="mb-4">
                                <div class="section-title">Personal Information</div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Name <span class="required">*</span></label>
                                        <input type="text" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" placeholder="Full name" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Mail ID <span class="required">*</span></label>
                                        <input type="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" placeholder="Enter your email" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Date of Birth <span class="required">*</span></label>
                                        <input type="date" name="date_of_birth"
                                            class="form-control @error('date_of_birth') is-invalid @enderror"
                                            value="{{ old('date_of_birth') }}" required>
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Select Gender <span class="required">*</span></label>
                                        <select name="gender" class="form-select @error('gender') is-invalid @enderror"
                                            required>
                                            <option disabled value="">Select gender</option>
                                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male
                                            </option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female
                                            </option>
                                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other
                                            </option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">MO. No <span class="required">*</span></label>
                                        <input type="text" name="phone" maxlength="10" minlength="10"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" placeholder="10 digit mobile" required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Education & Professional -->
                            <div class="mb-4">
                                <div class="section-title">Education & Professional Information</div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Qualification <span class="required">*</span></label>
                                        <input type="text" name="qualification"
                                            class="form-control @error('qualification') is-invalid @enderror"
                                            value="{{ old('qualification') }}" placeholder="e.g. B.Pharm, M.Sc" required>
                                        @error('qualification')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Total Experience (years)</label>
                                        <input type="text" name="total_experience_years"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            class="form-control @error('total_experience_years') is-invalid @enderror"
                                            value="{{ old('total_experience_years') }}" placeholder="e.g. 3.5">
                                        @error('total_experience_years')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Current Location <span class="required">*</span></label>
                                        <input type="text" name="current_location"
                                            class="form-control @error('current_location') is-invalid @enderror"
                                            value="{{ old('current_location') }}" placeholder="City / State" required>
                                        @error('current_location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Looking for which pharma function <span
                                                class="required">*</span></label>
                                        <select class="form-control @error('function') is-invalid @enderror" name="function"
                                            id="function" required>
                                            <option value="">Select Function</option>
                                            @foreach ($functions as $function)
                                                <option value="{{ $function->functionId }}"
                                                    {{ old('function') == $function->functionId ? 'selected' : '' }}>
                                                    {{ $function->functionName }}</option>
                                            @endforeach
                                        </select>
                                        @error('function')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Current Company</label>
                                        <input type="text" name="current_company"
                                            class="form-control @error('current_company') is-invalid @enderror"
                                            value="{{ old('current_company') }}" placeholder="Company name">
                                        @error('current_company')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Current Position</label>
                                        <input type="text" name="current_position"
                                            class="form-control @error('current_position') is-invalid @enderror"
                                            value="{{ old('current_position') }}" placeholder="Designation">
                                        @error('current_position')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Current CTC (₹)</label>
                                        <input type="text" maxlength="10" name="current_ctc"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            class="form-control numeric-only @error('current_ctc') is-invalid @enderror"
                                            value="{{ old('current_ctc') }}" placeholder="digits only">
                                        @error('current_ctc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Expected CTC (₹)</label>
                                        <input type="text" maxlength="10" name="expected_ctc"
                                            oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"
                                            class="form-control numeric-only @error('expected_ctc') is-invalid @enderror"
                                            value="{{ old('expected_ctc') }}" placeholder="digits only">
                                        @error('expected_ctc')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Preferred Location</label>
                                        <input type="text" name="preferred_location"
                                            class="form-control @error('preferred_location') is-invalid @enderror"
                                            value="{{ old('preferred_location') }}" placeholder="City / State">
                                        @error('preferred_location')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Previous Employer</label>
                                        <input type="text" name="previous_employer"
                                            class="form-control @error('previous_employer') is-invalid @enderror"
                                            value="{{ old('previous_employer') }}" placeholder="Last company worked for">
                                        @error('previous_employer')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Upload Resume <span class="required">*</span></label>
                                        <input class="form-control @error('resume') is-invalid @enderror" type="file"
                                            name="resume" accept=".pdf,.doc,.docx" required>
                                        <div class="form-text file-info">Accepted: PDF, DOC, DOCX — max 2MB.</div>
                                        @error('resume')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <div class="submit-row">
                                    <button type="reset" class="btn btn-dark">Reset</button>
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

                        <div id="formAlert" class="alert mt-4 d-none" role="alert"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
