@extends('layouts.app') 
@section('title', 'Functions')

@section('content')
<div class="main-content">
  <div class="page-content">
    <div class="container-fluid">

      @includeIf('common.alert')

      <div class="row g-3">
        {{-- Left: Create --}}
        <div class="col-lg-4">
          <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
              <h5 class="mb-0">Add Function</h5>
            </div>
            <div class="card-body">
              <form action="{{ route('admin.functions.store') }}" method="POST" autocomplete="off">
                @csrf

                <div class="mb-3">
                  <label class="form-label">Function Name <span class="text-danger">*</span></label>
                  <input type="text" name="functionName" value="{{ old('functionName') }}"
                         class="form-control @error('functionName') is-invalid @enderror"
                         placeholder="e.g., Cardiologist, Billing, HR, etc.">
                  @error('functionName')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>

                <div class="mb-3">
                  <label class="form-label">Status</label>
                  <select name="iStatus" class="form-select">
                    <option value="1" {{ old('iStatus', 1) == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('iStatus', 1) == 0 ? 'selected' : '' }}>Inactive</option>
                  </select>
                </div>

                 <div class="justify-content-between">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-light">Clear</button>
                </div>
              </form>
            </div>
          </div>
        </div>

        {{-- Right: List --}}
        <div class="col-lg-8">
          <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
              <h5 class="mb-0">Functions List</h5>
              <div class="d-flex gap-2">
                {{-- Bulk delete (optional) --}}
                <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i> Delete All
                </button>

              </div>
            </div>

            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover align-middle">
                  <thead class="table-light">
                    <tr>
                        <th width="5%"><input type="checkbox" id="selectAll"></th>  
                      <!-- <th style="width:80px;">#ID</th> -->
                      <th>Function Name</th>
                      <th style="width:130px;">Status</th>
                      <th style="width:170px;">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                  @forelse($functions as $fn)
                    <tr>
                    <td>
                        <input type="checkbox" name="ids[]" value="{{ $fn->functionId }}">
                    </td>
                      <!-- <td>{{ $fn->functionId }}</td> -->
                      <td class="text-break">{{ $fn->functionName }}</td>
                      <td>
                        <form action="{{ route('admin.functions.toggleStatus', $fn->functionId) }}" method="POST" class="d-inline">
                          @csrf
                          <button class="btn btn-sm {{ $fn->iStatus ? 'btn-success' : 'btn-warning' }}">
                            {{ $fn->iStatus ? 'Active' : 'Inactive' }}
                        </button>
                        </form>
                      </td>
                      <td>
                        <button
                          type="button"
                          class="btn btn-warning btn-sm me-1 btn-edit"
                          data-bs-toggle="modal"
                          data-bs-target="#editModal"
                          data-id="{{ $fn->functionId }}"
                          data-name="{{ $fn->functionName }}"
                          data-status="{{ $fn->iStatus }}"
                        >
                          <i class="fas fa-edit"></i> 
                        </button>

                        <form action="{{ route('admin.functions.destroy', $fn->functionId) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this function?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="5" class="text-center text-muted py-4">No records found.</td>
                    </tr>
                  @endforelse
                  </tbody>
                </table>
              </div>
              {{-- If using pagination: --}}
              {{-- <div class="mt-3">{{ $functions->links() }}</div> --}}
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editClientLabel" aria-hidden="true">
  <div class="modal-dialog">


    <form id="editForm" method="POST">
      @csrf @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Function</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Function Name <span class="text-danger">*</span></label>
            <input type="text" name="functionName" id="edit_functionName" class="form-control" required maxlength="100">
          </div>

          <div class="mb-2">
            <label class="form-label">Status</label>
            <select name="iStatus" id="edit_iStatus" class="form-select">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"> Update</button>
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
  // Check/Uncheck all
  document.getElementById('checkAll')?.addEventListener('change', function() {
    document.querySelectorAll('.row-check').forEach(cb => cb.checked = this.checked);
    collectBulkIds();
  });
  document.querySelectorAll('.row-check').forEach(cb => cb.addEventListener('change', collectBulkIds));
  function collectBulkIds() {
    const ids = Array.from(document.querySelectorAll('.row-check:checked')).map(cb => cb.value);
    document.getElementById('bulkIds')?.setAttribute('value', ids.join(','));
  }

  // Edit button → fill modal
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', function () {
      const id     = this.getAttribute('data-id');
      const name   = this.getAttribute('data-name');
      const status = this.getAttribute('data-status');

      document.getElementById('edit_functionName').value = name ?? '';
      document.getElementById('edit_iStatus').value = status ?? '1';

      // Set form action dynamically: admin.functions.update
      const form = document.getElementById('editForm');
      form.setAttribute('action', "{{ route('admin.functions.update', ':id') }}".replace(':id', id));
    });
  });

   $('#bulkDeleteBtn').on('click', function() {
    var ids = $('input[name="ids[]"]:checked').map(function(){
        return $(this).val();
    }).get();

    if (ids.length === 0) {
        alert("Please select at least one record to delete.");
        return;
    }

    if(confirm('Are you sure you want to delete selected records?')) {
        $.ajax({
            url: "{{ route('admin.functions.bulkDelete') }}",
            type: "POST",
            data: {
                _token: '{{ csrf_token() }}',
                ids: ids
            },
            success: function(response) {
                alert('Deleted successfully.');
                location.reload();
            },
            error: function(xhr) {
                alert('An error occurred.');
            }
        });
    }
});


    // Select all checkbox
    $('#selectAll').on('click', function() {
        $('input[name="ids[]"]').prop('checked', this.checked);
    })
</script>
@endsection
