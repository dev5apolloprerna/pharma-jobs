@extends('layouts.app')

@section('title', 'Job Seekers')

@section('content')
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">
      @include('common.alert')

      {{-- CSRF for AJAX --}}
      <meta name="csrf-token" content="{{ csrf_token() }}">

      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Job Seeker</h5>
        </div>

        <div class="card-body">
          {{-- Filters --}}
          <form method="GET" action="{{ route('admin.job-seekers.index') }}" class="mb-3">
            <div class="row">
              <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, email, phone">
              </div>
              <div class="col-md-2">
                <button class="btn btn-primary">Search</button>
              </div>
            </div>
          </form>

          {{-- Bulk delete button (AJAX) --}}
          <button id="bulkDeleteBtn"
                  class="btn btn-danger mb-2"
                  data-url="{{ route('admin.job-seekers.bulk-delete') }}"
                  disabled>
            Bulk Delete
          </button>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Function</th>
                <th>Resume</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($jobSeekers as $seeker)
              <tr data-row-id="{{ $seeker->id }}">
                <td><input type="checkbox" class="row-check" value="{{ $seeker->id }}"></td>
                <td>{{ $seeker->name }}</td>
                <td>{{ $seeker->email }}</td>
                <td>{{ $seeker->phone }}</td>
                <td>{{ optional($seeker->functions)->functionName ?? $seeker->function }}</td>
                <td>
                  @if($seeker->resume)
                    <a href="{{ asset('uploads/resumes/'.$seeker->resume) }}" target="_blank">View Resume</a>
                  @else
                    No Resume
                  @endif
                </td>
                <td>
                  <a href="{{ route('admin.job-seekers.show', $seeker->id) }}" class="btn btn-sm btn-info">
                    <i class="fa fa-eye"></i>
                  </a>
                  <form action="{{ route('admin.job-seekers.destroy', $seeker->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this job seeker?')">
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>

          {{ $jobSeekers->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

{{-- JS --}}
<script>
  const $selectAll = document.getElementById('selectAll');
  const $btn = document.getElementById('bulkDeleteBtn');

  function toggleBtn() {
    const anyChecked = document.querySelectorAll('.row-check:checked').length > 0;
    $btn.disabled = !anyChecked;
  }

  document.addEventListener('change', (e) => {
    if (e.target.id === 'selectAll') {
      document.querySelectorAll('.row-check').forEach(cb => cb.checked = e.target.checked);
      toggleBtn();
    }
    if (e.target.classList.contains('row-check')) {
      toggleBtn();
      if (!e.target.checked && $selectAll.checked) $selectAll.checked = false;
    }
  });

  $btn.addEventListener('click', function () {
    const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(cb => cb.value);
    if (!ids.length) return;
    if (!confirm('Delete selected job seekers?')) return;

    const url = this.dataset.url;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    $.ajax({
      url: url,
      type: 'POST',
      headers: { 'X-CSRF-TOKEN': token },
      data: { ids: ids },
      success: function (resp) {
        if (resp.success) {
          (resp.deleted_ids || ids).forEach(id => {
            const tr = document.querySelector(`tr[data-row-id="${id}"]`);
            if (tr) tr.remove();
          });
          $selectAll.checked = false;
          toggleBtn();
          alert(resp.message || 'Deleted successfully.');
        } else {
          alert(resp.message || 'Failed to delete.');
        }
      },
      error: function (xhr) {
        const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Server error.';
        alert(msg);
      }
    });
  });
</script>
@endsection
