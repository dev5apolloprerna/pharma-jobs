@extends('layouts.app')
@section('title', 'Job Seeker Details')
@section('content')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- Alert Messages --}}
            @include('common.alert')

            <div class="row">
                <div class="col-lg-12">
                    <div class="card">

                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title mb-0">Job Seeker Details</h5>
                            <a href="{{ route('admin.job-seekers.index') }}" class="btn btn-sm btn-primary">
                                <i class="fa fa-arrow-left me-1"></i> Back
                            </a>
                        </div>

                        <div class="card-body">

                            <h6 class="mb-3">Personal Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="20%">Name</th>
                                        <td>{{ $jobSeeker->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{{ $jobSeeker->email }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td>{{ $jobSeeker->phone }}</td>
                                    </tr>
                                    <tr>
                                        <th>Gender</th>
                                        <td>{{ $jobSeeker->gender }}</td>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth</th>
                                        <td>{{ $jobSeeker->date_of_birth ? date('d-m-Y', strtotime($jobSeeker->date_of_birth)) : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Qualification</th>
                                        <td>{{ $jobSeeker->qualification }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Experience</th>
                                        <td>{{ $jobSeeker->total_experience_years }} years</td>
                                    </tr>
                                </tbody>
                            </table>

                            <h6 class="mt-4 mb-2">Job Information</h6>
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="20%">Current Company</th>
                                        <td>{{ $jobSeeker->current_company }}</td>
                                    </tr>
                                    <tr>
                                        <th>Current Position</th>
                                        <td>{{ $jobSeeker->current_position }}</td>
                                    </tr>
                                    <tr>
                                        <th>Function</th>
                                        <td>{{ optional($jobSeeker->functions)->functionName ?? $jobSeeker->function }}</td>
                                    </tr>
                                    <tr>
                                        <th>Current CTC</th>
                                        <td>{{ $jobSeeker->current_ctc }}</td>
                                    </tr>
                                    <tr>
                                        <th>Expected CTC</th>
                                        <td>{{ $jobSeeker->expected_ctc }}</td>
                                    </tr>
                                    <tr>
                                        <th>Preferred Location</th>
                                        <td>{{ $jobSeeker->preferred_location }}</td>
                                    </tr>
                                    <tr>
                                        <th>Previous Employer</th>
                                        <td>{{ $jobSeeker->previous_employer }}</td>
                                    </tr>
                                    <tr>
                                        <th>Resume</th>
                                        <td>
                                            @if($jobSeeker->resume)
                                                <a class="btn btn-sm btn-outline-danger" target="_blank"
                                                   href="{{ asset('/resumes/'.$jobSeeker->resume) }}">
                                                    <i class="fa fa-file-pdf me-1"></i> View Resume
                                                </a>
                                            @else
                                                <span class="text-muted">No Resume Uploaded</span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div> {{-- card-body --}}
                    </div> {{-- card --}}
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
