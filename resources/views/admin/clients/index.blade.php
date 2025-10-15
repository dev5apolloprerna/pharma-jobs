@extends('layouts.app')
@section('title','Manage Clients')
@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @include('common.alert')

            <div class="row">
                <!-- Left: Add Form -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Add New Client</h5>
                        </div>
                        <div class="card-body">
                            <form id="clientForm" method="POST" action="{{ route('admin.clients.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Client Image <span class="text-danger">*</span></label>
                                    <input type="file" name="strImage" class="form-control">
                                    @error('strImage') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="iStatus" class="form-control">
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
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

                <!-- Right: Listing -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title mb-0">Client List</h5>
                            <button type="button" id="bulkDeleteBtn" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Delete All
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%"><input type="checkbox" id="selectAll"></th>
                                            <th>Image</th>
                                            <th width="10%">Status</th>
                                            <th width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($clients as $client)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="ids[]" value="{{ $client->id }}">
                                                </td>
                                                <td><img src="{{ asset('/clients/'.$client->strImage) }}" width="80" class="img-thumbnail"></td>
                                                <td><form action="{{ route('admin.clients.toggleStatus',$client->id) }}" method="POST" class="d-inline">
                                                        @csrf @method('PATCH')
                                                        <button class="btn btn-sm {{ $client->iStatus ? 'btn-success' : 'btn-warning' }}">
                                                            {{ $client->iStatus ? 'Active' : 'Inactive' }}
                                                        </button>
                                                    </form>

                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning editBtn"
                                                        data-id="{{ $client->id }}"
                                                        data-status="{{ $client->iStatus }}"
                                                        data-image="{{ asset('/pharma_jobs/clients/'.$client->strImage) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form action="{{ route('admin.clients.destroy',$client->id) }}" method="POST" style="display:inline-block;">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this client?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center">No records found</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            {{ $clients->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editClientModal" tabindex="-1" aria-labelledby="editClientLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editClientForm" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editClientLabel">Edit Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="edit_client_id">
                <div class="mb-3">
                    <label class="form-label">Current Image</label><br>
                    <img id="edit_client_preview" src="" class="img-thumbnail mb-2" width="100">
                    <input type="file" name="strImage" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="iStatus" id="edit_iStatus" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>

            </div>
        </div>
    </form>
  </div>
</div>

<script>
    // Open modal & populate for editing
    document.querySelectorAll('.editBtn').forEach(btn => {
        
        btn.addEventListener('click', function () {
            document.getElementById('edit_client_id').value = this.dataset.id;
            document.getElementById('edit_iStatus').value = this.dataset.status;
            document.getElementById('edit_client_preview').src = this.dataset.image.replace('/pharma_jobs/', '/');
            document.getElementById('editClientForm').action = '../admin/clients/' + this.dataset.id;
            new bootstrap.Modal(document.getElementById('editClientModal')).show();
        });
    });
    document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('input[name="ids[]"]').forEach(chk => {
        chk.checked = this.checked;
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
            url: "{{ route('admin.clients.bulkDelete') }}",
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
    });

</script>
@endsection
