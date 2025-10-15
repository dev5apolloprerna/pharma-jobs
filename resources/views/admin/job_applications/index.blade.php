@extends('layouts.app')

@section('title', 'Job Applications')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      @include('common.alert')

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          
          <h5 class="mb-0">Job Applications</h5>
            </div>
          {{-- Filters --}}
          <div class="card-body">
          <form method="GET" action="{{ route('admin.job_applications.index') }}" class="g-2">
              <div class="row">
            <div class="col-md-3">
              <input type="text" name="name" value="{{ request('name') }}" class="form-control form-control-sm" placeholder="Full Name">
            </div>
            <div class="col-md-2">
              <input type="text" name="phone" value="{{ request('phone') }}" class="form-control form-control-sm" placeholder="Phone">
            </div>
            <div class="col-md-2">
              <input type="text" name="email" value="{{ request('email') }}" class="form-control form-control-sm" placeholder="Email">
            </div>
            <div class="col-md-2">
              <input type="text" name="city" value="{{ request('city') }}" class="form-control form-control-sm" placeholder="City">
            </div>
            <div class="col-md-2">
              <input type="text" name="function" value="{{ request('function') }}" class="form-control form-control-sm" placeholder="Function">
            </div> </div>
            <div class="col-md-2 g-2 pt-2">
                <button class="btn btn-primary" type="submit">Search</button>
                <a href="{{ route('admin.job_applications.index') }}" class="btn btn-primary">Reset</a>
            </div>
            
          </form>
        </div>

        <div class="card-body">

          {{-- Bulk Delete button BEFORE table --}}
          <div class="d-flex justify-content-between align-items-center mb-2">
            <button id="btnBulkDelete" class="btn btn-sm btn-danger">
              Bulk Delete
            </button>
            <div>{{ $jobApps->links() }}</div>
          </div>

          <div class="table-responsive">
            <table class="table table-sm table-striped align-middle">
              <thead>
                <tr>
                  <th style="width:28px;">
                    <input type="checkbox" id="selectAll">
                  </th>
                  <!-- <th>ID</th> -->
                  <th>Name</th>
                  <th>Phone</th>
                  <th>Email</th>
                  <th>City</th>
                  <th>Function</th>
                  <th>Experience (yrs)</th>
                  <th>Created</th>
                  <th class="text-end">Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($jobApps as $app)
                  <tr>
                    <td><input type="checkbox" class="row-check" value="{{ $app->id }}"></td>
                    <!-- <td>{{ $app->id }}</td> -->
                    <td>{{ trim(($app->first_name ?? '').' '.($app->last_name ?? '')) ?: '-' }}</td>
                    <td>{{ $app->phone ?? '-' }}</td>
                    <td>{{ $app->email ?? '-' }}</td>
                    <td>{{ $app->city ?? '-' }}</td>
                    <td>{{ $app->getAttribute('function') ?? '-' }}</td>
                    <td>{{ number_format((float)($app->experience_years ?? 0), 2) }}</td>
                    <td>{{ \Carbon\Carbon::parse($app->created_at)->format('d M Y') }}</td>
                    <td class="text-end">
                      <button class="btn btn-sm btn-danger"
                              onclick="singleDelete({{ $app->id }})"
                              title="Delete">
                        <i class="fa fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="10" class="text-center text-muted">No applications found.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-2">
            <div></div>
            <div>{{ $jobApps->links() }}</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
  const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  // Select All
  document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAll');
    const checks = () => Array.from(document.querySelectorAll('.row-check'));

    if (selectAll) {
      selectAll.addEventListener('change', function () {
        checks().forEach(c => c.checked = this.checked);
      });
    }

    // Bulk delete
    document.getElementById('btnBulkDelete')?.addEventListener('click', async function () {
      const ids = checks().filter(c => c.checked).map(c => c.value);
      if (ids.length === 0) {
        alert('Select at least one record.');
        return;
      }
      if (!confirm(`Delete ${ids.length} selected application(s)?`)) return;

      try {
        const res = await fetch(`{{ route('admin.job_applications.bulk_delete') }}`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json'
          },
          body: JSON.stringify({ ids })
        });
        const data = await res.json();
        if (!res.ok || !data.status) throw new Error(data.message || 'Failed');
        location.reload();
      } catch (e) {
        console.error(e);
        alert('Bulk delete failed. Please try again.');
      }
    });
  });

  // Single delete (no form)
  async function singleDelete(id) {
    if (!confirm('Delete this application?')) return;
    try {
      const res = await fetch(`{{ url('admin/job-applications') }}/${id}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': CSRF,
          'Accept': 'application/json'
        }
      });
      const data = await res.json();
      if (!res.ok || !data.status) throw new Error(data.message || 'Failed');
      location.reload();
    } catch (e) {
      console.error(e);
      alert('Delete failed. Please try again.');
    }
  }
</script>
@endsection
