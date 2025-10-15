@extends('layouts.app')

@section('title', 'Job Postings')

@section('content')
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      @include('common.alert')

      <meta name="csrf-token" content="{{ csrf_token() }}">

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Job Postings</h5>
          <div>
            <a href="{{ route('admin.jobs.form') }}" class="btn btn-sm btn-primary">
              <i class="fa fa-plus"></i> Add Job
            </a>
          </div>
        </div>

        <div class="card-body">
          {{-- Search --}}
          <form method="GET" action="{{ route('admin.jobs.index') }}" class="row g-2 mb-3">
            <div class="col-md-4">
              <input type="text" name="search" id="search" value="{{ request('search') }}"
                     class="form-control form-control-sm"
                     placeholder="Search title / location / salary">
            </div>
            <div class="col-md-3">
              <select name="sector_id" id="sector_id" class="form-control form-select-sm">
                <option value="">All Sectors</option>
                @foreach($sectors as $s)
                  <option value="{{ $s->iSectorId }}" {{ request('sector_id') == $s->iSectorId ? 'selected' : '' }}>
                    {{ $s->strSectorName }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <button class="btn btn-primary" type="submit">Search</button>
              <a href="{{ route('admin.jobs.index') }}" class="btn btn-secondary">Reset</a>
            </div>
          </form>

          {{-- Bulk delete button (AJAX) --}}
          <div class="d-flex mb-2 gap-2">
            <button type="button" id="bulk-delete-btn" class="btn btn-sm btn-danger" disabled
                    data-url="{{ route('admin.jobs.bulkDestroy') }}">
              <i class="fa fa-trash"></i> Bulk Delete
            </button>
          </div>

          <table class="table table-bordered align-middle" id="jobs-table">
            <thead>
              <tr>
                <th width="30"><input type="checkbox" id="select-all" /></th>
                <th>Title</th>
                <th>Location</th>
                <th>Sector</th>
                <th>Function</th>
                <th>Salary Range</th>
                <th>Status</th>
                <th width="140">Action</th>
              </tr>
            </thead>
            <tbody>
            @forelse($jobs as $job)
              <tr data-row-id="{{ $job->job_id }}">
                <td>
                  <input type="checkbox" name="selected_ids[]" value="{{ $job->job_id }}" class="row-checkbox" />
                </td>
                <td>{{ $job->job_title }}</td>
                <td>{{ $job->location }}</td>
                <td>{{ optional($job->sector)->strSectorName ?? $job->sector_id }}</td>
                <td>{{ optional($job->function)->functionName ?? $job->function_id }}</td>
                <td>{{ $job->salary_range }}</td>
                <td>
                  @if($job->iStatus)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-danger">Inactive</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.jobs.form.edit', $job->job_id) }}" class="btn btn-sm btn-warning">
                    <i class="fa fa-edit"></i>
                  </a>

                  {{-- keep single delete as a normal form or convert to AJAX later if you want --}}
                  <form action="{{ route('admin.jobs.destroy', $job->job_id) }}" method="POST" style="display:inline-block">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are You sure you want to Delete this job?')">
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center">No jobs found.</td></tr>
            @endforelse
            </tbody>
          </table>

          {{ $jobs->links() }}
        </div>
      </div>

    </div>
  </div>
</div>

{{-- JS --}}
<script>
  // enable/disable button based on selections
  function toggleBulkButton() {
    const anyChecked = document.querySelectorAll('.row-checkbox:checked').length > 0;
    document.getElementById('bulk-delete-btn').disabled = !anyChecked;
  }

  const selectAll = document.getElementById('select-all');
  const checkboxes = document.querySelectorAll('.row-checkbox');

  if (selectAll) {
    selectAll.addEventListener('change', (e) => {
      checkboxes.forEach(cb => {
        cb.checked = e.target.checked;
      });
      toggleBulkButton();
    });
  }

  checkboxes.forEach(cb => cb.addEventListener('change', toggleBulkButton));

  // Bulk delete via AJAX (no form)
  document.getElementById('bulk-delete-btn').addEventListener('click', function () {
    const ids = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
    if (!ids.length) return;

    if (!confirm('Delete selected jobs?')) return;

    const url = this.dataset.url;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    $.ajax({
      url: url,
      type: 'POST',
      data: { ids: ids },
      headers: { 'X-CSRF-TOKEN': token },
      success: function (resp) {
        if (resp.success) {
          // remove rows from DOM
          (resp.deleted_ids || ids).forEach(id => {
            const tr = document.querySelector(`tr[data-row-id="${id}"]`);
            if (tr) tr.remove();
          });
          // reset controls
          if (selectAll) selectAll.checked = false;
          toggleBulkButton();
          // show a simple success toast/alert (replace with your own alert system)
          alert(resp.message || 'Selected jobs deleted.');
        } else {
          alert(resp.message || 'Failed to delete.');
        }
      },
      error: function (xhr) {
        let msg = 'Server error. Please try again.';
        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
        alert(msg);
      }
    });
  });

  // your original helper (currently unused)
  function myFunction() {
    $('#search').val();
    $('#sector_id').val();
  }
</script>
@endsection
