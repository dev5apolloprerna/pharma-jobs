@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        {{--  <div class="auth-one-bg-position auth-one-bg" id="auth-particles" style="height: 600px">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink"
                    viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>  --}}

        <div class="page-content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col">

                        <div class="h-100">
                            <div class="row mb-3 pb-1">
                                <div class="col-12">
                                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                                        <div class="flex-grow-1">
                                            {{--  <h4 class="fs-16 mb-1">Admin Login</h4>  --}}
                                        </div>

                                    </div><!-- end card header -->
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->

                            <div class="row">


                                <div class="col-md-3">
                                    <a href="{{ route('admin.clients.index') }}" class="text-white">
                                        <div class="card text-white bg-success mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Client</h5>
                                                <p class="card-text fs-4">{{ $clients ?? '0' }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">
                                                View All
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('our_team.index') }}" class="text-white">
                                        <div class="card text-white bg-success mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Our Team</h5>
                                                <p class="card-text fs-4">{{ $teams ?? '0' }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">
                                                View All
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.functions.index') }}" class="text-white">
                                        <div class="card text-white bg-primary mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Functions</h5>
                                                <p class="card-text fs-4">{{ $function ?? '0' }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">

                                                View All
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.specialtymaster.index') }}" class="text-white">
                                        <div class="card text-white bg-primary info mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Service</h5>
                                                <p class="card-text fs-4">{{ $specialtyCount ?? '0' }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">
                                                View All
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.sectormaster.index') }}" class="text-white">
                                        <div class="card text-white bg-info mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Sector</h5>
                                                <p class="card-text fs-4">{{ $SectorCount }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">
                                                View All
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.blogs.index') }}" class="text-white">
                                        <div class="card text-white bg-info mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Blogs</h5>
                                                <p class="card-text fs-4">{{ $blogCount ?? '0' }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">
                                                View All
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.job_applications.index') }}" class="text-white">
                                        <div class="card text-white bg-secondary mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Applied Jobs</h5>
                                                <p class="card-text fs-4">{{ $JobApplication }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">

                                                View All

                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.jobs.index') }}" class="text-white">

                                        <div class="card text-white bg-secondary mb-3">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Career</h5>
                                                <p class="card-text fs-4">{{ $JobPosting }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">

                                                View All

                                            </div>
                                        </div>
                                    </a>

                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.job-seekers.index') }}" class="text-white">

                                        <div class="card text-white bg-secondary mb-3"
                                            style="background-color: #004d8d !important;">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Job Seekers</h5>
                                                <p class="card-text fs-4">{{ $JobSeeker }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">

                                                View All

                                            </div>
                                        </div>
                                    </a>

                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.inquiries.index') }}" class="text-white">
                                        <div class="card text-white bg-secondary mb-3"
                                            style="background-color: #004d8d !important;">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Inquiry</h5>
                                                <p class="card-text fs-4">{{ $Inquiry }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">

                                                View All

                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <div class="col-md-3">
                                    <a href="{{ route('admin.employee_inquiry.index') }}" class="text-white">
                                        <div class="card text-white bg-secondary mb-3"
                                            style="background-color: #8d8d8d !important;">
                                            <div class="card-body">
                                                <h5 class="card-title text-white">Employee Inquiry</h5>
                                                <p class="card-text fs-4">{{ $EmployeeInquiry }}</p>
                                            </div>
                                            <div class="card-footer bg-transparent border-top-0">

                                                View All

                                            </div>
                                        </div>
                                    </a>
                                </div>


                            </div>

                        </div>
                    </div>

                </div>

            </div>
            <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>
                            document.write(new Date().getFullYear())
                        </script> © {{ config('app.name') }}
                    </div>

                </div>
            </div>
        </footer>
    </div>
    <!-- end main content-->


@endsection
