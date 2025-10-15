@extends('layouts.app')
@section('title', 'Job Application Details')

@section('content')
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      @include('common.alert')

      <div class="card">
        <div class="card-header d-flex justify-content-between">
          <h5 class="mb-0">Job Application Details</h5>
          <a href="{{ route('admin.job_applications.index') }}" class="btn btn-sm btn-primary">
            <i class="fa fa-arrow-left me-1"></i> Back
          </a>
        </div>

        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center nowrap">
              <thead class="table-light">
                <tr>
                  <th>Name</th>
                  <th>Phone</th>
                  <th>Email</th>
                  <th>City</th>
                  <th>Function</th>
                  <th>Experience (yrs)</th>
                  <th>Last Company</th>
                  <th>Last Designation</th>
                  <th>Current CTC</th>
                  <th>Expected CTC</th>
                  <th>Education</th>
                  <th>Resume</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>{{ trim(($app->first_name ?? '').' '.($app->last_name ?? '')) ?: '-' }}</td>
                  <td>{{ $app->phone ?? '-' }}</td>
                  <td>{{ $app->email ?? '-' }}</td>
                  <td>{{ $app->city ?? '-' }}</td>
                  <td>{{ optional($app->functions)->functionName ?? ($app->getAttribute('function') ?? '-') }}</td>
                  <td>{{ number_format((float)($app->experience_years ?? 0), 2) }}</td>
                  <td>{{ $app->last_company_name ?? '-' }}</td>
                  <td>{{ $app->last_designation ?? '-' }}</td>
                  <td>{{ $app->current_ctc ?? '-' }}</td>
                  <td>{{ $app->expected_ctc ?? '-' }}</td>
                  <td>{{ $app->education ?? '-' }}</td>
                  <td>
                    @if($app->resume)
                      <a class="btn btn-sm btn-outline-danger" target="_blank"
                         href="{{ asset('/resumes/'.$app->resume) }}">
                        <i class="fa fa-file-pdf me-1"></i> View
                      </a>
                    @else
                      <span class="text-muted">No Resume</span>
                    @endif
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          {{-- Optional: Bio / Notes --}}
          @if(!empty($app->bio))
            <div class="mt-3">
              <h6>Bio / Notes</h6>
              <div class="p-3 border rounded">{{ $app->bio }}</div>
            </div>
          @endif
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
